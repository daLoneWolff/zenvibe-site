<?php
use App\Http\Admin;
use App\Http\MediaLibrary;
Route::get('/media/{name}',[MediaLibrary::class,'serve'])->where('name','[a-f0-9-]{36}\.(jpg|png|webp|gif)');
use App\Http\Chatbot;
use App\Http\Collections;
use App\Models\Page;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/careers/applications',[App\Http\Recruitment::class,'submit'])->middleware('throttle:5,1');
Route::get('/admin/login',fn()=>auth()->check()?redirect('/admin'):view('admin.login'))->name('login');
Route::post('/admin/login',[Admin::class,'login'])->middleware('throttle:5,1');
Route::middleware(['auth','auth.session',App\Http\Access::class])->prefix('admin')->group(function(){
 Route::match(['get','post','delete'],'users/{id?}',[App\Http\Accounts::class,'manage'])->whereNumber('id');
 Route::get('applications/{id}/view',[App\Http\Recruitment::class,'preview'])->whereNumber('id');
 Route::get('applications',[App\Http\Recruitment::class,'index']);
 Route::get('applications/{id}/cv',[App\Http\Recruitment::class,'download'])->whereNumber('id');
 Route::patch('applications/{id}',[App\Http\Recruitment::class,'update'])->whereNumber('id');
 Route::match(['get','post','delete'],'studio/{kind}/{id?}',[App\Http\StudioAdmin::class,'manage'])->whereNumber('id');
 Route::get('traffic',[App\Http\Traffic::class,'report']);
 Route::get('google',[App\Http\GoogleReports::class,'index']);
 Route::match(['get','post'],'editor/{page}',[App\Http\Editor::class,'edit']);
 Route::prefix('collections/{module}')->controller(Collections::class)->group(function(){
  Route::get('/', 'index');
  Route::get('/new','form');
  Route::get('/{entry}','form')->whereNumber('entry');
  Route::post('/','save');
  Route::put('/{entry}','save');
  Route::delete('/{entry}','destroy');
 });
 Route::prefix('media')->controller(MediaLibrary::class)->group(function(){
  Route::get('/','index');
  Route::get('/choices',fn()=>\App\Models\Media::orderBy('original')->latest('id')->get(['id','title','path','alt','caption','description']));
  Route::post('/','upload')->middleware('throttle:30,1');
  Route::get('/{media}','edit');
  Route::put('/{media}','update');
  Route::post('/{media}/placement','assign');
  Route::delete('/{media}','destroy');
 });
 Route::post('logout',[Admin::class,'logout']);
 Route::get('/',[Admin::class,'home']);
 Route::match(['get','post'],'pages/new',[App\Http\Publishing::class,'page']);
 Route::match(['delete','patch'],'pages/{page}/state',[App\Http\Publishing::class,'state']);
 Route::match(['get','post'],'homepage',[App\Http\Publishing::class,'layout']);
 Route::get('pages',[Admin::class,'pages']);
 Route::get('pages/{page}',[Admin::class,'edit']);
 Route::put('pages/{page}',[Admin::class,'save']);
 Route::get('form-mail',function(){
  $items=\Illuminate\Support\Facades\DB::table('vz_mail')->when(request()->boolean('failed'),fn($q)=>$q->where('state','failed'))->latest('id')->paginate(30)->withQueryString();
  return view('admin.form-mail',compact('items'));
 });
 Route::post('form-mail/{id}/retry',function(int $id){
  \App\Delivery::send($id);
  return back();
 })->whereNumber('id')->middleware('throttle:10,1');
 Route::get('inbox',[Admin::class,'inbox']);
 Route::get('inbox/{enquiry}',[Admin::class,'read']);
 Route::put('inbox/{enquiry}',[Admin::class,'update']);
 Route::get('colors',[Admin::class,'colors']);
 Route::put('colors',[Admin::class,'theme']);
 Route::get('chatbot',[App\Http\BotDesk::class,'index']);
 Route::post('chatbot/settings',[App\Http\BotDesk::class,'save']);
 Route::get('chatbot/history/{thread}',[App\Http\BotDesk::class,'index'])->whereNumber('thread');
 Route::delete('chatbot/history/{thread}',[App\Http\BotDesk::class,'remove'])->whereNumber('thread');
 Route::match(['get','post','delete'],'{kind}/{id?}',[App\Http\Topics::class,'manage'])->whereIn('kind',['faqs','tags'])->whereNumber('id');

 Route::post('chatbot/index',[App\Http\Training::class,'run'])->middleware('throttle:180,1');
 Route::get('chatbot/documents',function(Request $r){
  if($r->expectsJson())return app(Chatbot::class)->listDocuments();
  return app()->call([app(App\Http\BotDesk::class),'index'],['thread'=>$r->integer('thread')?:null]);
 });
 Route::post('chatbot/documents',[Chatbot::class,'uploadDocument']);
 Route::delete('chatbot/documents/{id}',[Chatbot::class,'deleteDocument'])->whereNumber('id');
 Route::post('chatbot/reindex',[Chatbot::class,'reindexCms']);
});
Route::post('/api/chat',[Chatbot::class,'chat'])->middleware('throttle:20,1');
Route::post('/enquiries',function(Request $request){
 $path=(string)$request->input('source');
 $contact=$path==='contact-us';
 abort_unless($contact||$path==='request-demo'||in_array($path,['our-solutions/construction-management','our-solutions/billing','our-solutions/ai']),404);
 $back='/'.$path.'/#'.($contact?'enquiry':'request');
 $data=validator($request->all(),['person'=>'required|string|max:120','email'=>'required|email:filter|max:200','phone'=>'nullable|string|max:40','message'=>($contact?'required':'nullable').'|string|max:4000','topic'=>'nullable|string|max:100']);
 if($data->fails())return redirect($back)->with('receipt',$data->errors()->first().' Please submit the form again.');
 $info=$data->validated();
 $topic=($contact||$path==='request-demo')?($info['topic']??'General'):basename($path);
 $kind=$contact?'Contact':'Demo';
 \Illuminate\Support\Facades\DB::transaction(function()use($info,$topic,$kind){
  $record=Enquiry::create(['name'=>$info['person'],'email'=>$info['email'],'phone'=>$info['phone']??null,'topic'=>$topic,'message'=>$info['message']??null,'kind'=>$kind]);
  \App\Delivery::record('enquiry',$record->id);
 });
 return redirect($back)->with('receipt','Thank you. Your request has been received.');
})->middleware('throttle:8,1');
Route::get('/sitemap.xml',function(){
 $xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
 foreach(Page::published()->get() as $page)if(!str_contains($page->seo['robots'],'noindex'))
  $xml.='<url><loc>'.e($page->seo['canonical']).'</loc></url>';
 return response($xml.'</urlset>')->header('Content-Type','application/xml');
});
Route::get('/{path?}',function($path=''){
 if(trim($path,'/')==='contact-us'&&in_array(request('topic'),['demo','billing','construction-management','ai'],true)){
  $id=Page::wherePath('our-solutions/'.request('topic'))->value('id');
  $product=$id?App\Models\Entry::where('page_id',$id)->value('id'):null;
  return redirect('/request-demo/'.($product?'?product='.$product:'?topic='.request('topic')));
 }
 $page=Page::published()->where('path',trim($path,'/'))->firstOrFail();
 $response=App\Site::render($page);
 App\Http\Traffic::record(request(),$page);
 return $response;
})->where('path','.*');
