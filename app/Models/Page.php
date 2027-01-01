<?php
namespace App\Models;
class Page extends \Illuminate\Database\Eloquent\Model {
 protected $guarded=[];
 public function topics(){return $this->belongsToMany(Topic::class);}
 protected $casts=['custom'=>'array','content'=>'array','seo'=>'array'];
 public function scopePublished($q){
  return $q->where('visible',true)->whereNotIn('pages.id',Entry::whereNotNull('page_id')->whereNotIn('id',Entry::published()->select('id'))->select('page_id'));
 }
 public function checks():array {
  $s=$this->seo;
  $text=implode(' ',$this->content).' '.implode(' ',$this->custom['fields']??[]);
  foreach($this->custom['blocks']??[] as $block)$text.=' '.$block['title'].' '.$block['copy'];
  $key=trim($s['focus']);
  return [
   'Title length (25–65)' => in_array(mb_strlen($s['title']),range(25,65)),
   'Description length (80–165)' => in_array(mb_strlen($s['description']),range(80,165)),
   'Unique page title'=>!self::where('id','!=',$this->id)->get(['seo'])->contains(fn($p)=>mb_strtolower($p->seo['title'])===mb_strtolower($s['title'])),
   'Focus phrase in title'=>$key!=='' && mb_stripos($s['title'],$key)!==false,
   'Focus phrase in copy'=>$key!=='' && mb_stripos($text,$key)!==false,
   'Canonical URL'=>(bool)filter_var($s['canonical'],FILTER_VALIDATE_URL),
   'Social image'=>(bool)filter_var($s['image'],FILTER_VALIDATE_URL),
  ];
 }
}
