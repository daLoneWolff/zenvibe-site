<?php
namespace App\Http;
use App\Models\{Media,Page};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,File};
use Illuminate\Support\Str;

class MediaLibrary {
 public function index(){
  return view('admin.media',['items'=>Media::orderBy('original')->latest('id')->get(),
   'links'=>DB::table('image_placements')->get()->groupBy('source_id')]);
 }
 public function upload(Request $r){
  $r->validate(['files'=>'required|array|min:1|max:10','files.*'=>'required|file|max:5120|mimes:jpg,jpeg,png,webp,gif|dimensions:max_width=8000,max_height=8000']);
  $created=[];
  try{
   DB::transaction(function()use($r,&$created){
    File::ensureDirectoryExists(Media::directory());
    foreach($r->file('files') as $file){
     $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'][$file->getMimeType()]??null;
     abort_unless($ext,422);
     $name=Str::uuid().'.'.$ext;
     $title=mb_substr(pathinfo($file->getClientOriginalName(),PATHINFO_FILENAME),0,160);
     $result=$file->move(Media::directory(),$name);
     $created[]=$result->getPathname();
     Media::create(['path'=>'/media/'.$name,'title'=>$title?:'Image','bytes'=>$result->getSize()]);
    }
   });
  }catch(\Throwable $e){File::delete($created);throw $e;}
  if($r->expectsJson())return response()->json(['uploaded'=>array_map(fn($path)=>'/media/'.basename($path),$created)],201);
  return back()->with('ok',count($created).' images added to the library.');
 }
 public function serve(string $name){
  $item=Media::where('path','/media/'.$name)->where('original',false)->firstOrFail();
  abort_unless(is_file($item->location()),404);
  return response()->file($item->location(),['X-Content-Type-Options'=>'nosniff','Cache-Control'=>'public, max-age=86400']);
 }
 public function edit(Media $media){
  return view('admin.media-edit',['media'=>$media,'pages'=>Page::orderBy('label')->get(),
   'items'=>Media::orderBy('original')->latest('id')->get()->keyBy('id'),
   'links'=>DB::table('image_placements')->where('source_id',$media->id)->get()]);
 }
 public function update(Request $r,Media $media){
  $media->update($r->validate(['title'=>'required|string|max:180','alt'=>'nullable|string|max:250','description'=>'nullable|string|max:4000','caption'=>'nullable|string|max:1000']));
  if($r->expectsJson())return response()->json($media->fresh());
  return back()->with('ok','Image details updated.');
 }
 public function assign(Request $r,Media $media){
  abort_unless($media->original,404);
  $data=$r->validate(['scope'=>'required|string|max:64','target'=>'nullable|integer|exists:media,id']);
  $scope=$data['scope'];
  abort_unless($scope==='all'||(ctype_digit($scope)&&Page::whereKey($scope)->exists()),422);
  $where=['source_id'=>$media->id,'scope'=>$scope];
  if(empty($data['target']))DB::table('image_placements')->where($where)->delete();
  else DB::table('image_placements')->upsert([$where+['media_id'=>$data['target']]],['source_id','scope'],['media_id']);
  return back()->with('ok','Placement updated.');
 }
 public function destroy(Media $media){
  abort_if($media->original,403);
  if($media->inUse())return back()->withErrors(['image'=>'Remove existing placements, entry or SEO references first.']);
  $media->delete();File::delete($media->location());
  return redirect('/admin/media')->with('ok','Image deleted.');
 }
}
