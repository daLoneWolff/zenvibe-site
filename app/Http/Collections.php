<?php
namespace App\Http;
use App\Models\{Entry,Page};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class Collections {
 public function index(Request $r,string $module){
  abort_unless(isset(Entry::ROOT[$module]),404);
  $q=Entry::where('module',$module)->with('page')->latest('id');
  if($r->filled('q')){
   $like=addcslashes(mb_substr($r->string('q')->toString(),0,100),'\\%_');
   $q->where('title','like','%'.$like.'%');
  }
  return view('admin.collections',['items'=>$q->paginate(20)->withQueryString(),'module'=>$module,'root'=>Entry::ROOT[$module]]);
 }
 public function form(string $module,?Entry $entry=null){
  abort_unless(isset(Entry::ROOT[$module])&&(!$entry||$module===$entry->module),404);
  return view('admin.entry',['module'=>$module,'entry'=>$entry??new Entry,'detail'=>!in_array($module,['Clients','Reviews'])]);
 }
 private function locked(Entry $entry,Request $r){
  $item=Entry::lockForUpdate()->findOrFail($entry->id);
  if($item->version!=$r->input('version')||($item->page_id&&$item->page->revision!=$r->input('revision')))
   throw ValidationException::withMessages(['version'=>'This record changed. Reload it before saving.']);
  return $item;
 }
 public function save(Request $r,string $module,?Entry $entry=null){
  abort_unless(isset(Entry::ROOT[$module])&&(!$entry||$module===$entry->module),404);
  $detail=!in_array($module,['Clients','Reviews']);
  $rules=['title'=>'required|string|max:180','summary'=>'required|string|max:1500','image'=>['nullable','string','max:2048',function($k,$v,$fail){
    $safeLocal=!str_contains($v,'..')&&preg_match('~^/assets/[A-Za-z0-9_./-]+$~D',$v);
    $safeRemote=filter_var($v,FILTER_VALIDATE_URL)&&preg_match('~^https?://~i',$v);
    if(!$safeLocal&&!$safeRemote&&!\App\Models\Media::where('path',$v)->exists())$fail('Use an HTTP(S) image URL or /assets/ path.');
  }]];
  if($module==='Services')$rules['category']=['required',Rule::in(Entry::CATEGORIES)];
  elseif(in_array($module,['Projects','Blog','Reviews']))$rules['category']='required|string|max:90';
  if($detail&&!$entry)$rules['slug']=['required','max:120','regex:/^[a-z0-9]+(-[a-z0-9]+)*$/D'];
  if($detail&&$entry?->slot===null)$rules['body']='nullable|string|max:6000';
  if($module==='Reviews')$rules['rating']='nullable|numeric|between:1,5|decimal:0,1';
  if($module==='Blog'){
   $rules['tag_names']=['nullable','string','max:2400',function($key,$value,$fail){
    $tags=explode(',',$value);
    if(count($tags)>30)$fail('Use up to 30 tags per article.');
    foreach($tags as $tag)if(mb_strlen(trim($tag))>80||preg_match('/[\r\n]/',$tag))$fail('Each tag must fit on one line and be at most 80 characters.');
   }];
  }
  $rules['publication']=['sometimes',Rule::in($module==='Projects'?['Live','Under construction','Expired','Draft']:['Published','Draft'])];
  $rules['rich_body']='nullable|string|max:120000';
  if($module==='Projects'){
    $rules+=['launch_on'=>'nullable|date_format:Y-m-d','expires_on'=>'nullable|date_format:Y-m-d','build_date'=>'nullable|date_format:Y-m-d',
    'client'=>'nullable|string|max:190','project_url'=>'nullable|url:http,https|max:1024','project_logo'=>'nullable|string|exists:media,path','technology'=>'nullable|string|max:512'];
    if($r->filled('launch_on'))$rules['expires_on'].='|after:launch_on';
  }
  $data=$r->validate($rules);
  DB::transaction(function()use($r,$data,$module,$entry,$detail){
   $item=$entry?$this->locked($entry,$r):new Entry(['module'=>$module]);
   $item->fill(array_intersect_key($data,array_flip(['title','summary','category','image','rating'])));
   $item->publication=$data['publication']??$item->publication??($module==='Projects'?'Live':'Published');
   if($module==='Projects'){
    $item->launch_on=$data['launch_on']??null;$item->expires_on=$data['expires_on']??null;
    $item->details=array_intersect_key($data,array_flip(['client','project_logo','project_url','build_date','technology']));
   }
   $item->sample=!$detail&&$r->boolean('sample');
   if($detail){
    $p=$item->page;
    if(!$p){
     $path=Entry::ROOT[$module].'/'.$data['slug'];
     if(Page::where('path',$path)->exists()||is_file(base_path('frontend/dist/'.$path.'/index.html')))
      throw ValidationException::withMessages(['slug'=>'This URL is already in use or reserved by an original template.']);
     $p=new Page(['section'=>$module,'path'=>$path,'seo'=>['title'=>$item->title.' | Vibezen Technology','description'=>mb_substr($item->summary,0,160),'canonical'=>url('/'.$path).'/','robots'=>'index,follow','image'=>$item->image?url($item->image):url('/assets/v.webp'),'keywords'=>'','focus'=>'','og_title'=>'','og_description'=>'']]);
    }else{
     $seo=$p->seo;
     if($item->isDirty('title'))$seo['title']=str_replace($item->getOriginal('title'),$item->title,$seo['title']);
     if($seo['description']===mb_substr($item->getOriginal('summary'),0,160))$seo['description']=mb_substr($item->summary,0,160);
     $p->seo=$seo;$p->revision++;
    }
    if($item->slot===null)$p->content=[$data['body']??($p->content[0]??'')];
    if($r->has('rich_body'))$p->rich_body=\App\Rich::clean($data['rich_body']??'');
    $p->label=$item->title;$p->save();$item->page_id=$p->id;
   }
   if($entry)$item->version++;
   $item->save();
   if($module==='Blog'&&$r->has('tag_names')){
    $keep=$p->topics()->whereKind('faqs')->pluck('topics.id')->all();
    $names=collect(explode(',',(string)($data['tag_names']??'')))->map(fn($v)=>trim($v))->reject(fn($v)=>$v==='')->unique(fn($v)=>mb_strtolower($v));
    foreach($names as $name){
     $tag=\App\Models\Topic::firstOrCreate(['kind'=>'tags','name'=>$name],['published'=>true,'position'=>1+\App\Models\Topic::whereKind('tags')->max('position')]);
     $keep[]=$tag->id;
    }
    $p->topics()->sync($keep);
   }
  });
  return redirect('/admin/collections/'.$module)->with('ok','Changes saved.');
 }
 public function destroy(Request $r,string $module,Entry $entry){
  abort_unless($entry->module===$module,404);
  DB::transaction(function()use($r,$entry){
   $row=$this->locked($entry,$r);
   if($row->page_id)$row->page->delete();else $row->delete();
  });
  return redirect('/admin/collections/'.$module)->with('ok','Record deleted.');
 }
}
