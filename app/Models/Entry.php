<?php
namespace App\Models;
use App\Site;
use Illuminate\Support\Facades\DB;
class Entry extends \Illuminate\Database\Eloquent\Model {
 protected $guarded=[];
 const ROOT=['Services'=>'services','Solutions'=>'our-solutions','Projects'=>'projects','Blog'=>'blog','Clients'=>'our-clients','Reviews'=>'testimonials'];
 const SELECT=['Services'=>'a.tile','Solutions'=>'.compare .offer','Projects'=>'a.folio','Blog'=>'a.postcard','Clients'=>'.logoWall>div','Reviews'=>'.vzSlide'];
 const CATEGORIES=['Development','Hosting','Marketing','Design'];
 public function page(){return $this->belongsTo(Page::class);}
 public static function dom($html){return \Dom\HTMLDocument::createFromString($html,LIBXML_NOERROR,'UTF-8');}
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
     self::create($fields);
    }
   }
   DB::table('settings')->insert(['name'=>'collections_installed','value'=>'1']);
  });
 }
}
