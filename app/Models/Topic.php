<?php
namespace App\Models;
use App\Site;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
class Topic extends Model {
 protected $guarded=[];
 public function pages(){return $this->belongsToMany(Page::class);}
 public static function selector($path){
  return match($path){''=>'main details[name=homefaq]','our-solutions','faq'=>'main details',default=>'main details[name=servicefaq]'};
 }
 public static function install(){
  if(!Page::wherePath('blog')->exists()||DB::table('settings')->where('name','topics_v5')->exists())return;
  DB::transaction(function(){
   $tags=[];$questions=[];
   foreach(Page::orderBy('id')->get() as $page){
    if(!in_array($page->path,['','blog','our-solutions','faq'])&&!str_starts_with($page->path,'services/'))continue;
    $doc=Entry::dom(Site::render($page,null,true)->getContent());
    if($page->path==='blog'){
     foreach($doc->querySelectorAll('main .postcard[data-tags]') as $card){
      $article=Page::wherePath(trim($card->getAttribute('href'),'/'))->first();
      if(!$article)continue;
      foreach(array_filter(array_map('trim',explode(',',$card->getAttribute('data-tags')))) as $name){
       $tag=$tags[$name]??=self::create(['kind'=>'tags','name'=>$name,'position'=>count($tags)+1]);
       $tag->pages()->syncWithoutDetaching([$article->id]);
      }
     }
    }
    foreach($doc->querySelectorAll(self::selector($page->path)) as $i=>$node){
     $name=trim($node->querySelector('summary')->textContent);
     $answer=trim($node->querySelector('p')?->textContent??'');
     $key=json_encode([$i,$name,$answer]);
     $faq=$questions[$key]??=self::create(compact('name','answer')+['kind'=>'faqs','position'=>$i+1]);
     $faq->pages()->syncWithoutDetaching([$page->id]);
    }
   }
   DB::table('settings')->insert(['name'=>'topics_v5','value'=>'1']);
  });
 }
 public static function apply($html,Page $page){
  $faq=$page->topics()->whereKind('faqs')->wherePublished(true)->orderBy('position')->orderBy('topics.id')->get();
  $blog=$page->section==='Blog';
  if(!$blog&&!$faq->count()&&!str_contains($html,'<details'))return $html;
  $doc=Entry::dom($html);$main=$doc->querySelector('main');
  $old=iterator_to_array($doc->querySelectorAll(self::selector($page->path)));
  $first=$old[0]??null;
  if($faq->count()){
   if(!$first){
    $wrap=$doc->createElement('section');$wrap->setAttribute('class','wrap extraFaq');
    $heading=$doc->createElement('h2');$heading->textContent='Frequently asked questions';$wrap->append($heading);
    ($doc->querySelector('main article')??$main)->append($wrap);
   }
   $schema=[];
   foreach($faq as $row){
    $details=$doc->createElement('details');$details->setAttribute('name',$first?->getAttribute('name')?:'questions');
    foreach(['summary'=>$row->name,'p'=>$row->answer] as $tag=>$text){
     $el=$doc->createElement($tag);$el->textContent=$text;$details->append($el);
    }
    if($first)$first->before($details);else $wrap->append($details);
    $schema[]=['@type'=>'Question','name'=>$row->name,'acceptedAnswer'=>['@type'=>'Answer','text'=>$row->answer]];
   }
   $script=$doc->createElement('script');$script->setAttribute('type','application/ld+json');
   $script->textContent=json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>$schema],JSON_HEX_TAG|JSON_HEX_AMP);
   $doc->head->append($script);
  }elseif($first){
   if($page->path==='faq'){
    $msg=$doc->querySelector('#empty');$msg?->removeAttribute('hidden');
    if($msg)$msg->textContent='No published questions yet.';
    $doc->querySelector('#search')?->closest('label')?->remove();
   }elseif(in_array($page->path,['','our-solutions']))$first->closest('section')?->remove();
   else $first->parentNode->querySelector('h2')?->remove();
  }
  foreach($old as $node)$node->remove();
  if($blog){
   $tags=self::whereKind('tags')->wherePublished(true)->whereHas('pages',fn($q)=>$q->published())->with(['pages'=>fn($q)=>$q->published()->select('pages.id','pages.path')])->orderBy('position')->orderBy('id')->get();
   $byPath=[];
   foreach($tags as $tag)foreach($tag->pages as $article)$byPath[$article->path][]=$tag->name;
   foreach($doc->querySelectorAll('main .postcard') as $card){
    $names=$byPath[trim($card->getAttribute('href'),'/')]??[];
    $card->setAttribute('data-tags',implode(',',$names));$card->setAttribute('data-keywords',implode(' ',$names));
   }
   $box=$doc->querySelector('main .tagset');
   if($box){
    $box->textContent='';
    $box->setAttribute('class','blogTagList');
    foreach($tags as $tag){
     self::addTag($doc,$box,$tag->name);
     $box->lastChild->setAttribute('class','catlink');
     $count=$doc->createElement('span');$count->textContent=(string)$tag->pages->count();
     $box->lastChild->append($count);
    }
    if(!$tags->count())$box->parentNode->remove();
   }
   if(isset($byPath[$page->path])){
    $nav=$doc->createElement('nav');$nav->setAttribute('class','tagset articleTags');$nav->setAttribute('aria-label','Article tags');
    foreach($byPath[$page->path] as $name)self::addTag($doc,$nav,$name);
    ($doc->querySelector('main article')??$main)->append($nav);
   }
  }
  return $doc->saveHtml();
 }
 private static function addTag($doc,$box,$name){
  $a=$doc->createElement('a');$a->textContent=$name;$a->setAttribute('href','/blog/?tag='.rawurlencode($name));$box->append($a);
 }
}
