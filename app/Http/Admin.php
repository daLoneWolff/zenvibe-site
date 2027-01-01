<?php
namespace App\Http;
use App\Models\{Page,Enquiry};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth,DB};
use Illuminate\Validation\Rule;
class Admin {
 const PALETTE=['blue'=>'#155afa','accent'=>'#1155d5','ink'=>'#091832','paper'=>'#ffffff','soft'=>'#f5f8fe'];
 public function login(Request $r){
  $credentials=$r->validate(['email'=>'required|email','password'=>'required|string|max:100']);
  if(!Auth::attempt($credentials+['active'=>1]))return back()->withErrors(['email'=>'Check your email and password.']);
  $r->session()->regenerate();
  return redirect('/admin');
 }
 public function logout(Request $r){
  Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();
  return redirect('/admin/login');
 }
 public function home(){
  $stats=Page::selectRaw('section, count(*) as total')->groupBy('section')->pluck('total','section');
  $latest=Enquiry::latest('id')->limit(6)->get();
  $week=collect(range(6,0))->map(fn($i)=>today()->subDays($i));
  $counts=Enquiry::where('created_at','>=',$week->first())->selectRaw('date(created_at) as day, count(*) as total')->groupBy('day')->pluck('total','day');
  return view('admin.home',compact('stats','latest','week','counts')+['totals'=>\App\Models\Entry::selectRaw('module,count(*) as n')->groupBy('module')->pluck('n','module'),'images'=>\App\Models\Media::count(),'total'=>Enquiry::count(),'new'=>Enquiry::where('status','New')->count(),'demos'=>Enquiry::where('kind','Demo')->count()]);
 }
 public function pages(Request $r){
  $q=Page::orderBy('section')->orderBy('id');
  if($r->filled('section'))$q->where('section',$r->string('section')->toString());
  if($r->filled('q')){
   $like=addcslashes(mb_substr($r->string('q')->toString(),0,100),'\\%_');
   $q->where('label','like','%'.$like.'%');
  }
  return view('admin.pages',['pages'=>$q->paginate(20)->withQueryString()]);
 }
 public function edit(Page $page){return view('admin.edit',compact('page'));}
 public function save(Request $r,Page $page){
  $rules=['revision'=>'required|integer','rich_body'=>'nullable|string|max:120000','content'=>'sometimes|array','content.*'=>'nullable|string|max:6000','seo'=>'required|array'];
  foreach($page->seo as $k=>$v)$rules['seo.'.$k]=match($k){
   'canonical','image'=>'required|url:http,https|max:2048',
   'robots'=>['required',Rule::in(['index,follow','noindex,follow','index,nofollow','noindex,nofollow'])],
   'title','description'=>'required|string|max:600',
   default=>'nullable|string|max:500'
  };
  $r->validate($rules);
  $content=$page->content;$seo=$page->seo;
  foreach($content as $k=>$v)if(array_key_exists($k,$r->input('content',[])))$content[$k]=(string)$r->content[$k];
  foreach($seo as $k=>$v)$seo[$k]=(string)($r->seo[$k]??'');
  $saved=Page::whereKey($page->id)->where('revision',$r->revision)->update(['rich_body'=>$r->has('rich_body')?\App\Rich::clean($r->input('rich_body')):$page->rich_body,'seo'=>json_encode($seo,JSON_THROW_ON_ERROR),'content'=>json_encode($content,JSON_THROW_ON_ERROR),'revision'=>DB::raw('revision+1')]);
  if(!$saved)return back()->withErrors(['revision'=>'This page changed in another session. Reload before editing.']);
  return back()->with('ok','Page updated.');
 }
 public function inbox(Request $r){
  $q=Enquiry::latest('id');
  foreach(['kind','status'] as $k)if($r->filled($k))$q->where($k,$r->string($k)->toString());
  if($r->filled('q')){
   $like=addcslashes(mb_substr($r->string('q')->toString(),0,100),'\\%_');
   $q->where(fn($b)=>$b->where('email','like','%'.$like.'%')->orWhere('name','like','%'.$like.'%'));
  }
  return view('admin.inbox',['items'=>$q->paginate(20)->withQueryString()]);
 }
 public function read(Enquiry $enquiry){return view('admin.read',['item'=>$enquiry]);}
 public function update(Request $r, Enquiry $enquiry){
  $enquiry->update($r->validate(['status'=>['required',Rule::in(Enquiry::STATES)],'notes'=>'nullable|string|max:5000']));
  return back()->with('ok','Request updated.');
 }
 public function colors(){return view('admin.colors',['colors'=>array_replace(self::PALETTE,DB::table('settings')->pluck('value','name')->all())]);}
 public function theme(Request $r){
  $values=$r->has('reset')?[]:$r->validate(array_fill_keys(array_keys(self::PALETTE),'required|regex:/^#[0-9a-fA-F]{6}$/'));
  DB::transaction(function() use($values){
   DB::table('settings')->whereIn('name',array_keys(self::PALETTE))->delete();
   foreach($values as $key=>$value)DB::table('settings')->insert(['name'=>$key,'value'=>$value]);
  });
  return back()->with('ok','Theme settings saved.');
 }
}
