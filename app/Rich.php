<?php
namespace App;
use App\Models\{Entry,Studio};
final class Rich {
 public static function clean(?string $value):string {
  if(!$value)return '';
  $doc=Entry::dom('<!doctype html><body>'.$value);
  $walk=function($node,$depth=0)use(&$walk){
   if($depth>45)return '';
   if($node instanceof \Dom\Text)return e($node->textContent);
   if(!$node instanceof \Dom\Element)return '';
   $tag=$node->localName;
   if(in_array($tag,['script','iframe','style','svg','math','object','template']))return '';
   if($tag==='br'||$tag==='hr')return '<'.$tag.'>';
   if($tag==='img'){
    $url=(string)$node->getAttribute('src');
    if(!preg_match('~^/(media|assets)/[a-zA-Z0-9_./-]+\.(png|jpe?g|webp|gif|svg)$~iD',$url)||str_contains($url,'..'))return '';
    return '<img loading="lazy" src="'.e($url).'" alt="'.e($node->getAttribute('alt')).'" title="'.e($node->getAttribute('title')).'">';
   }
   $body='';foreach($node->childNodes as $n)$body.=$walk($n,$depth+1);
   if(!in_array($tag,['p','h2','h3','h4','b','strong','i','em','u','ul','ol','li','a','blockquote','code','pre','figure','figcaption','div','span','s','strike']))return $body;
   $attr='';
   if($tag==='a'){
    $url=(string)$node->getAttribute('href');
    if(!Studio::safe($url))return $body;
    $attr=' href="'.e($url).'" rel="noopener noreferrer"';
   }
   if(preg_match('/^text-align:\s*(left|center|right);?$/D',(string)$node->getAttribute('style'),$m))$attr.=' style="text-align:'.$m[1].'"';
   return '<'.$tag.$attr.'>'.$body.'</'.$tag.'>';
  };
  $out='';foreach($doc->body->childNodes as $n)$out.=$walk($n);return $out;
 }
}
