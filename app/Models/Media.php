<?php
namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class Media extends \Illuminate\Database\Eloquent\Model {
 protected $table='media';
 protected $guarded=[];

 public static function directory(){return storage_path('app/media');}
 public function location(){return self::directory().'/'.basename($this->path);}
 public function inUse(){
  if(DB::table('image_placements')->where('media_id',$this->id)->exists())return true;
  if(Studio::where('data','like','%'.basename($this->path).'%')->exists()||Page::where('custom','like','%'.basename($this->path).'%')->exists())return true;
  if(Page::where('rich_body','like','%'.basename($this->path).'%')->exists()||Entry::where('details','like','%'.basename($this->path).'%')->exists())return true;
  if(Entry::where('image','like','%'.$this->path)->exists())return true;
  return Page::get(['seo'])->contains(fn($p)=>str_contains($p->seo['image']??'',$this->path));
 }
 public static function apply($html,Page $page){
  $all=self::all()->keyBy('id');
  $links=DB::table('image_placements')->whereIn('scope',['all',(string)$page->id])
   ->orderByRaw("case when scope='all' then 0 else 1 end")->get();
  $map=[];$alt=[];
  foreach($all as $image)if($image->alt)$alt[$image->path]=$image->alt;
  foreach($links as $link){
   $to=$all[$link->media_id];$from=$all[$link->source_id];
   $map[$from->path]=$to->path;
   if($from->path==='/assets/vibezen-wordmark.svg')$map['/assets/vibezen-wordmark-compact.svg']=$to->path;
   if($to->alt||$from->alt)$alt[$to->path]=$to->alt?:$from->alt;
  }
  if(!$map&&!$alt)return $html;
  $doc=Entry::dom($html);
  foreach($doc->querySelectorAll('img[src],link[rel="icon"],link[rel="apple-touch-icon"],meta[property="og:image"],meta[name="twitter:image"]') as $el){
   $key=match($el->localName){'img'=>'src','link'=>'href',default=>'content'};
   $old=$el->getAttribute($key);
   $path=parse_url($old,PHP_URL_PATH)?:'';
   if(isset($map[$path])){
    $path=$map[$path];
    $el->setAttribute($key,$key==='content'?url($path):$path);
    if($key==='href')$el->removeAttribute('type');
   }
   if($key==='src'&&isset($alt[$path]))$el->setAttribute('alt',$alt[$path]);
  }
  foreach($doc->querySelectorAll('script[type="application/ld+json"]') as $el){
   $data=json_decode($el->textContent,true);
   if(!is_array($data))continue;
   array_walk_recursive($data,function(&$v,$k)use($map){
    if(in_array($k,['logo','image'])&&is_string($v)&&isset($map[parse_url($v,PHP_URL_PATH)]))$v=url($map[parse_url($v,PHP_URL_PATH)]);
   });
   $el->textContent=json_encode($data,JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_SLASHES);
  }
  foreach($doc->querySelectorAll('[style*="url("]') as $el){
   $el->setAttribute('style',strtr($el->getAttribute('style'),$map));
  }
  $css='';
  foreach($map as $path=>$target){
   if(!preg_match('~^/(assets|media)/[a-zA-Z0-9_./-]+$|^/favicon\.png$~D',$target))continue;
   $css.='--vz-'.Str::slug(str_replace('.','-',basename($path))).':url("'.$target.'");';
   if($path==='/assets/home/hero-spark-hands.jpg')$doc->documentElement->setAttribute('data-spark-image',$target);
   if($path==='/assets/vibezen-logo.svg')$doc->documentElement->setAttribute('data-bot-image',$target);
  }
  if($css){$style=$doc->createElement('style');$style->textContent=':root{'.$css.'}';$doc->head->append($style);}
  return $doc->saveHtml();
 }
}
