<?php
namespace App\Models;
class Page extends \Illuminate\Database\Eloquent\Model {
 protected $guarded=[];
 protected $casts=['content'=>'array','seo'=>'array'];
 public function checks():array {
  $s=$this->seo;
  $text=implode(' ',$this->content);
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
