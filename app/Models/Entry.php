<?php
namespace App\Models;
use App\Site;
use Illuminate\Support\Facades\DB;
class Entry extends \Illuminate\Database\Eloquent\Model {
 protected $guarded=[];
 protected $casts=['details'=>'array'];
 public function scopePublished($q){
  if(!\Illuminate\Support\Facades\Schema::hasColumn('entries','publication'))return $q;
  $now=today()->toDateString();
  return $q->where(fn($x)=>$x->where(fn($p)=>$p->where('module','!=','Projects')->where('publication','Published'))
    ->orWhere(fn($p)=>$p->where('module','Projects')->where('publication','Live')
      ->where(fn($v)=>$v->whereNull('launch_on')->orWhere('launch_on','<=',$now))
      ->where(fn($v)=>$v->whereNull('expires_on')->orWhere('expires_on','>',$now))));
 }
 const ROOT=['Services'=>'services','Solutions'=>'our-solutions','Projects'=>'projects','Blog'=>'blog','Clients'=>'our-clients','Reviews'=>'testimonials'];
 const SELECT=['Services'=>'a.tile','Solutions'=>'.compare .offer','Projects'=>'a.folio','Blog'=>'a.postcard','Clients'=>'.logoWall>div','Reviews'=>'.vzSlide'];
 const CATEGORIES=['Development','Hosting','Marketing','Design'];
 public function page(){return $this->belongsTo(Page::class);}
 public static function dom($html){return \Dom\HTMLDocument::createFromString($html,LIBXML_NOERROR,'UTF-8');}
 public static function importExamples(){
  DB::transaction(function(){
   if(DB::table('settings')->where('name','examples_v3')->exists())return;
   foreach([5,4.5,5] as $i=>$rating)self::where('module','Reviews')->where('slot',$i)->where('sample',1)->where('version',1)->update(['rating'=>$rating]);
   $extra=[
    ['Clients',13,'Everest Logistics','Everest','',null],
    ["Reviews", 3, "Prakash Thapa", "Tracking daily site updates and project expenses used to take hours of phone calls. Having everything in one dashboard saved our supervisors real time every week.", "Construction", 4.0],
    ["Reviews", 4, "Nabin Adhikari", "Our hotel website loads quickly on mobile and guests can send room enquiries directly without calling. Bookings from Pokhara and Kathmandu visitors picked up noticeably.", "Hospitality", 5.0],
    ["Reviews", 5, "Srijana Poudel", "The product catalogue and filter layout made it easy for customers to compare handmade items and message us with exact sizes right away.", "E-commerce", 4.5],
   ];
   foreach($extra as [$module,$slot,$title,$summary,$category,$rating]){
    if(self::where('module',$module)->where(fn($q)=>$q->where('slot',$slot)->orWhere('title',$title))->exists())continue;
    self::create(compact('module','slot','title','summary','category','rating')+['sample'=>true]);
   }
   DB::table('settings')->insert(['name'=>'examples_v3','value'=>'1']);
  });
 }
 public static function install(){
  DB::transaction(function(){
   if(DB::table('settings')->where('name','collections_installed')->exists())return;
   foreach(self::ROOT as $m=>$root){
    $doc=self::dom(Site::document($m==='Reviews'?'':$root));
    foreach($doc->querySelectorAll(self::SELECT[$m]) as $i=>$node){
     $txt=fn($s)=>trim($node->querySelector($s)?->textContent??'');
     $fields=['module'=>$m,'slot'=>$i,'image'=>$node->querySelector('img')?->getAttribute('src')];
     if($m==='Clients')$fields+=['title'=>$txt('small'),'summary'=>$txt('strong'),'sample'=>true];
     elseif($m==='Reviews')$fields+=['title'=>$txt('strong'),'summary'=>preg_replace('~^“|”$~u','',$txt('blockquote')),'category'=>$txt('small'),'sample'=>true];
     else{
      $link=$m==='Solutions'?$node->querySelector('a'):$node;
      $page=Page::where('path',trim($link->getAttribute('href'),'/'))->firstOrFail();
      $fields+=['title'=>$txt('h2,h3'),'summary'=>$txt('p'),'page_id'=>$page->id,'category'=>$m==='Services'?self::CATEGORIES[(int)$node->getAttribute('data-cat')-1]:($node->getAttribute('data-category')??'')];
     }
     if($m==='Projects'&&\Illuminate\Support\Facades\Schema::hasColumn('entries','publication'))$fields['publication']='Live';
     self::create($fields);
    }
   }
   DB::table('settings')->insert(['name'=>'collections_installed','value'=>'1']);
  });
 }
}
