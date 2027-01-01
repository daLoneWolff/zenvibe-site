<?php
namespace App\Http;

use App\Models\{Entry,Page,Media,Studio};
use App\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Editor {
 public array $fields=[];
 public function process($html,Page $page){
  $doc=Entry::dom($html);
  $main=$doc->querySelector('main');
  if(!$main)return $html;
  $custom=$page->custom??[];
  foreach(array_values(array_filter(iterator_to_array($main->childNodes),fn($n)=>$n instanceof \Dom\Element)) as $i=>$section){
   if($section->matches('.sky,script,style,[hidden],.studioDirectory'))continue;
   $title=trim($section->querySelector('h1,h2')?->textContent??'');
   $group=($i+1).' · '.mb_substr($title?:($section->getAttribute('class')?:'Content'),0,75);
   $pagePath=$page->path;$blog=$page->section==='Blog';
   $walk=function($el,$key,$group)use(&$walk,$doc,$custom,$pagePath,$blog){
    if($el->localName==='section'){
     $heading=trim($el->querySelector('h1,h2,h3')?->textContent??'');
     if($heading)$group=mb_substr($heading,0,76);
    }
    if($el->matches(\App\Models\Topic::selector($pagePath))||($blog&&$el->matches('.tagset')))return;
    if($el->matches('style,script,template,input,textarea,option,[hidden],noscript'))return;
    $tag=$el->localName;
    $field=function($type,$original,$set,$label)use($key,$group,$custom,$tag){
     $id=$key.'_'.$tag.'_'.$type;
     $value=$custom['fields'][$id]??$original;
     $this->fields[$id]=compact('type','original','value','label','group');
     if($value!==$original)$set($value);
    };
    if($tag==='svg'){
     if(!$el->matches('.icon,.feature-icon,article svg,.tile svg,.ico svg'))return;
     $field('image','',function($path)use($doc,$el){
      $img=$doc->createElement('img');$img->setAttribute('src',$path);
      $img->setAttribute('width','32');$img->setAttribute('height','32');$img->setAttribute('alt','');$el->replaceWith($img);
     },'Replace icon');
     return;
    }
    if($tag==='img'){
     foreach(['src'=>'image','alt'=>'alt'] as $attr=>$type)
      $field($type,(string)$el->getAttribute($attr),function($v)use($el,$attr){
       $el->setAttribute($attr,$v);if($attr==='src')$el->removeAttribute('srcset');
      },$attr==='src'?'Image':'Image description');
    }
    if($tag==='a'&&$el->hasAttribute('href'))
     $field('url',$el->getAttribute('href'),fn($v)=>$el->setAttribute('href',$v),'Destination · '.mb_substr(trim($el->textContent),0,48));
    foreach(iterator_to_array($el->childNodes) as $index=>$child){
     if($child instanceof \Dom\Element)$walk($child,$key.'_'.$index,$group);
     elseif($child instanceof \Dom\Text && trim($child->textContent)!==''){
      $field('text'.$index,trim($child->textContent),function($value)use($child){
       $child->textContent=str_replace(trim($child->textContent),$value,$child->textContent);
      },strtoupper($tag));
     }
    }
   };
   $walk($section,'s'.$i,$group);
  }
  if(!empty($custom['blocks'])){
   $extras=Entry::dom('<body>'.view('extra-blocks',['blocks'=>$custom['blocks']])->render().'</body>');
   foreach($extras->body->childNodes as $n)$main->append($doc->importNode($n,true));
  }
  if(!empty($custom['links'])){
   $nav=$doc->createElement('nav');$nav->setAttribute('class','wrap related');$nav->setAttribute('aria-label','Related links');
   foreach(Studio::pairs($custom['links']) as [$name,$url]){
    $a=$doc->createElement('a');$a->textContent=$name.' ↗';$a->setAttribute('href',$url);$nav->append($a);
   }
   $main->append($nav);
  }
  return $doc->saveHtml();
 }
 public function edit(Request $r,Page $page){
  Site::render($page,$this);
  $custom=$page->custom??[];
  if($r->isMethod('post')){
   $r->validate(['revision'=>'required|integer','fields'=>'sometimes|array','fields.*'=>'nullable|string|max:10000','links'=>'nullable|string|max:8000']);
   if($r->has('reset_all'))$custom=array_intersect_key($custom,array_flip(['managed','layout']));
   else{
    foreach($r->input('fields',[]) as $key=>$v){
     $f=$this->fields[$key]??null;abort_unless($f,422);
     $v=(string)$v;
     if($f['type']==='image'&&$v==='')$v=$f['original'];
     if($f['original']===$v){unset($custom['fields'][$key]);continue;}
     if($f['type']==='image'&&!Media::wherePath($v)->exists())abort(422);
     if($f['type']==='url'&&!Studio::safe($v))return back()->withErrors(['fields'=>'Use an https://, /path, #anchor, tel: or mailto: link.'])->withInput();
     $custom['fields'][$key]=$v;
    }
    if($r->has('blocks')){
     $r->validate(['blocks'=>'array|max:60','blocks.*'=>'array:title,copy,image,alt,label,url,order,remove',
      'blocks.*.title'=>'nullable|string|max:180','blocks.*.copy'=>'nullable|string|max:120000','blocks.*.image'=>'nullable|string|max:512',
      'blocks.*.alt'=>'nullable|string|max:250','blocks.*.label'=>'nullable|string|max:100','blocks.*.url'=>'nullable|string|max:2048',
      'blocks.*.order'=>'nullable|integer|min:0|max:9999']);
     $blocks=[];
     foreach($r->blocks as $block){
      if(isset($block['remove'])||!array_filter(array_diff_key($block,['order'=>1])))continue;
      $block+=array_fill_keys(['title','copy','image','alt','label','url','order'],null);
      if($block['image']&&!Media::wherePath($block['image'])->exists())abort(422);
      if(($block['url']&&!Studio::safe($block['url']))||(!$block['url']!==!$block['label']))
       return back()->withErrors(['blocks'=>'Enter a link label and a valid destination together.'])->withInput();
      $blocks[]=$block;
     }
     $custom['blocks']=collect($blocks)->sortBy('order')->values()->all();
    }
    if($r->has('links')){
     if(!Studio::checkPairs($r->links))return back()->withErrors(['links'=>'Use Label | URL on each line.'])->withInput();
     $custom['links']=$r->links;
    }
   }
   $saved=Page::whereKey($page->id)->where('revision',$r->revision)->update(['custom'=>json_encode($custom,JSON_THROW_ON_ERROR),'revision'=>DB::raw('revision+1')]);
   if(!$saved)return back()->withErrors(['revision'=>'This page changed. Reload and try again.']);
   return back()->with('ok','Page changes saved.')->with('section',$r->section);
  }
  $groups=collect($this->fields)->groupBy('group',true);
  $incoming=Page::whereNotNull('custom')->get()->filter(function($other)use($page){
   foreach(Studio::pairs($other->custom['links']??'') as [,$url])
    if(str_starts_with($url,'/')&&trim(parse_url($url,PHP_URL_PATH),'/')===$page->path)return true;
   return false;
  });
  return view('admin.editor',compact('page','groups','incoming')+['images'=>Media::latest('id')->get()]);
 }
}
