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

Route::get('/admin/login',fn()=>auth()->check()?redirect('/admin'):view('admin.login'))->name('login');
Route::post('/admin/login',[Admin::class,'login'])->middleware('throttle:5,1');
Route::middleware(['auth','auth.session'])->prefix('admin')->group(function(){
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
  Route::get('/choices',fn()=>\App\Models\Media::orderBy('original')->latest('id')->get(['id','title','path']));
  Route::post('/','upload')->middleware('throttle:30,1');
  Route::get('/{media}','edit');
  Route::put('/{media}','update');
  Route::post('/{media}/placement','assign');
  Route::delete('/{media}','destroy');
 });
 Route::post('logout',[Admin::class,'logout']);
 Route::get('/',[Admin::class,'home']);
 Route::get('pages',[Admin::class,'pages']);
 Route::get('pages/{page}',[Admin::class,'edit']);
 Route::put('pages/{page}',[Admin::class,'save']);
 Route::get('inbox',[Admin::class,'inbox']);
 Route::get('inbox/{enquiry}',[Admin::class,'read']);
 Route::put('inbox/{enquiry}',[Admin::class,'update']);
 Route::get('colors',[Admin::class,'colors']);
 Route::put('colors',[Admin::class,'theme']);
 Route::get('chatbot/documents',[Chatbot::class,'listDocuments']);
 Route::post('chatbot/documents',[Chatbot::class,'uploadDocument']);
 Route::delete('chatbot/documents/{id}',[Chatbot::class,'deleteDocument'])->whereNumber('id');
 Route::post('chatbot/reindex',[Chatbot::class,'reindexCms']);
});
Route::post('/api/chat',[Chatbot::class,'chat'])->middleware('throttle:20,1');
Route::post('/enquiries',function(Request $request){
 $path=(string)$request->input('source');
 $contact=$path==='contact-us';
 abort_unless($contact||in_array($path,['our-solutions/construction-management','our-solutions/billing','our-solutions/ai']),404);
 $back='/'.$path.'/#'.($contact?'enquiry':'request');
 $data=validator($request->all(),['person'=>'required|string|max:120','email'=>'required|email|max:200','phone'=>'nullable|string|max:40','message'=>($contact?'required':'nullable').'|string|max:4000','topic'=>'nullable|string|max:100']);
 if($data->fails())return redirect($back)->with('receipt',$data->errors()->first().' Please submit the form again.');
 $info=$data->validated();
 $topic=$contact?($info['topic']??'General'):basename($path);
 $kind=in_array($topic,['demo','construction-management','billing','ai'])?'Demo':'Contact';
 Enquiry::create(['name'=>$info['person'],'email'=>$info['email'],'phone'=>$info['phone']??null,'topic'=>$topic,'message'=>$info['message']??null,'kind'=>$kind]);
 return redirect($back)->with('receipt','Thank you. Your request has been received.');
})->middleware('throttle:8,1');
Route::get('/sitemap.xml',function(){
 $xml='<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
 foreach(Page::all() as $page)if(!str_contains($page->seo['robots'],'noindex'))
  $xml.='<url><loc>'.e($page->seo['canonical']).'</loc></url>';
 return response($xml.'</urlset>')->header('Content-Type','application/xml');
});
Route::get('/{path?}',fn($path='')=>App\Site::render(Page::where('path',trim($path,'/'))->firstOrFail()))->where('path','.*');
