<?php
namespace App\Http;

use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Recruitment {
    public const STATES=['New','Reviewing','Shortlisted','Hired','Closed'];

    public function submit(Request $request){
        $data=$request->validate([
            'position'=>['required','integer','min:1'],
            'fullname'=>'required|string|max:100',
            'email'=>'required|email:filter|max:180',
            'phone'=>['required','string','max:25','regex:/^\+?[0-9 ()-]+$/'],
            'portfolio'=>'nullable|url:http,https|max:500',
            'note'=>'nullable|string|max:1200',
            'resume'=>'required|file|extensions:pdf|mimetypes:application/pdf|max:5120'
        ]);
        $count=strlen(preg_replace('/\D/','',$data['phone']));
        abort_unless($count>=7&&$count<=15,422,'Check your phone number.');
        $job=Studio::whereKind('jobs')->findOrFail($data['position']);
        abort_if(!empty($job->data['apply_url']),404);
        $file=$data['resume'];
        abort_unless(file_get_contents($file->getRealPath(),false,null,0,5)==='%PDF-',422,'Select a PDF.');
        unset($data['resume']);
        $data['job_id']=$job->id;
        $data['position']=$job->data['name'];
        $data['document']=(string)Str::uuid();
        $dir=storage_path('app/private/job-cvs');
        File::ensureDirectoryExists($dir,0700,true);
        $stored=$file->move($dir,$data['document'].'.pdf');
        try{
            DB::transaction(function()use($data){
                $id=DB::table('job_applications')->insertGetId($data+['created_at'=>now(),'updated_at'=>now()]);
                \App\Delivery::record('application',$id);
            });
        }catch(\Throwable $e){
            File::delete($stored->getPathname());
            throw $e;
        }
        return response()->json(['saved'=>true],201);
    }

    public function index(){
        $items=DB::table('job_applications')->latest('id')->paginate(20);
        return view('admin.applications',['items'=>$items,'states'=>self::STATES]);
    }
    public function preview(int $id){
        $row=DB::table('job_applications')->find($id);
        abort_unless($row&&Str::isUuid($row->document),404);
        $path=storage_path('app/private/job-cvs/'.$row->document.'.pdf');
        abort_unless(is_file($path),404);
        return response()->file($path,[
          'Content-Type'=>'application/pdf','Content-Disposition'=>'inline; filename="CV-'.$id.'.pdf"',
          'Cache-Control'=>'private, no-store','X-Content-Type-Options'=>'nosniff',
          'Content-Security-Policy'=>"default-src 'none'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'",
          'Cross-Origin-Resource-Policy'=>'same-origin','Referrer-Policy'=>'no-referrer'
        ]);
    }
    public function download(int $id){
        $row=DB::table('job_applications')->find($id);
        abort_unless($row&&Str::isUuid($row->document),404);
        $path=storage_path('app/private/job-cvs/'.$row->document.'.pdf');
        abort_unless(is_file($path),404);
        return response()->download($path,'CV-'.$row->id.'.pdf',['Content-Type'=>'application/octet-stream','Cache-Control'=>'private, no-store']);
    }
    public function update(Request $request,int $id){
        $state=$request->validate(['status'=>['required',Rule::in(self::STATES)]]);
        DB::table('job_applications')->where('id',$id)->update($state+['updated_at'=>now()]);
        return back()->with('ok','Application status updated.');
    }
}
