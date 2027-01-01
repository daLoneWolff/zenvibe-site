<?php
namespace App;
use App\Models\{Entry,Page};

class Catalog {
 private $d;
 private function one($s){return $this->d->querySelector($s);}
 private function all($s){return $this->d->querySelectorAll($s);}
 private function add($target,$html,$first=false){
  $parent=is_string($target)?$this->one($target):$target;
  if(!$parent)return;
  $doc=Entry::dom('<body>'.$html.'</body>');
  $fragment=$this->d->createDocumentFragment();
  foreach($doc->body->childNodes as $node)$fragment->append($this->d->importNode($node,true));
  if($first)$parent->prepend($fragment);else $parent->append($fragment);
 }
 public function render($html,Page $page){
  $groups=Entry::published()->with('page:id,path')->orderBy('id')->get()->groupBy('module');
  $this->d=Entry::dom($html);
  foreach(Entry::ROOT as $module=>$root){
   $items=$groups->get($module,collect());
   if(in_array($module,['Clients','Reviews'])){
    $this->people($module,$items);
    continue;
   }
   $byPath=$items->keyBy('page.path');
   $counter=$this->one(".glanceBoard a[href='/$root/'] strong");
   if($counter){$counter->textContent=$items->count();$counter->setAttribute('data-count',$items->count());}
   $changed=false;
   foreach(glob(base_path("frontend/dist/$root/*/index.html")) as $file){
    $path=$root.'/'.basename(dirname($file));
    $row=$byPath->get($path);
    if($row&&$row->version===1)continue;
    $changed=true;
    if($row&&$path===$page->path){
     $h=$this->one('main h1');if($h)$h->textContent=$row->title;
    }
    foreach($this->all("a[href^='/$path/']") as $a){
     $card=$a->closest('.tryCard,.offer,.sample,.vzInfo:not([id^=group])')??$a;
     if(!$row){
      if(!$card->parentNode)continue;
      if($card->matches('.vzInfo'))$card->previousElementSibling?->remove();
      if($card->matches('.sample'))$this->one('[aria-controls="'.$card->id.'"]')?->remove();
      if($card->matches('.case')){
       $idx=array_search($card,iterator_to_array($this->all('.case')),true);
       if($idx!==false)$this->all('.worktabs button')->item($idx+1)?->remove();
      }
      $card->remove();continue;
     }
     $this->updateCard($card,$row);
    }
   }
   foreach($items->whereNull('slot') as $item){
    $changed=true;$this->insert($item);
   }
   if($changed&&$module==='Solutions'){
    foreach(['.vzChooser:not(.serviceChoose)>.vzPick','.chooser button'] as $sel){
     foreach($this->all($sel) as $i=>$b){
      $b->setAttribute(str_contains($sel,'vzPick')?'aria-expanded':'aria-pressed',$i?'false':'true');
      $panel=$this->d->getElementById($b->getAttribute('aria-controls'));
      if($panel)$panel->toggleAttribute('hidden',$i!==0);
     }
    }
   }
   if($changed&&in_array($module,['Projects','Blog'])){
    $categories=$items->countBy('category');
    if($page->path===$root&&$box=$this->one('.choice')){
     $box->textContent='';
     foreach([''=>$items->count()]+$categories->all() as $cat=>$count){
      $name=$cat===''?($module==='Blog'?'All posts':'All projects'):e($cat);
      $this->add($box,'<button data-choice="'.e($cat).'" aria-pressed="'.($cat===''?'true':'false').'">'.$name.' <span>'.$count.'</span></button>');
     }
    }
    if($module==='Blog'&&$box=$this->one('.catlink')?->parentNode){
     foreach($this->all('.catlink') as $a)$a->remove();
     foreach($categories as $cat=>$n)$this->add($box,'<a class="catlink" href="/blog/?category='.rawurlencode($cat).'">'.e($cat).'<span>'.$n.'</span></a>');
    }
   }
  }
  return $this->d->saveHtml();
 }
 private function updateCard($card,$row){
  $title=$row->title;
  if($card->matches('.entry')){
   $card->querySelector('strong')->textContent=$title;
   $card->querySelector('small')->textContent=$row->summary;
   $this->serviceMenu($row)?->append($card);return;
  }
  if($card->matches('.vzInfo')){
   $card->querySelector('.vzTitle')->textContent=$title.' →';
   $card->previousElementSibling->querySelector('span')->firstChild->textContent=$title;
  }
  if($card->matches('.recent')){
   $card->querySelector('span')->firstChild->textContent=$title;
   $card->querySelector('small')->textContent=$row->category;
  }
  if($card->matches('.tryCard'))$card->querySelector('h3 a')->textContent=$title;
  elseif($h=$card->querySelector('.folioCopy h3,.inner h3,h2,h3'))$h->textContent=$title;
  elseif(!$card->childElementCount&&$card->matches('footer a,.drop a,main li a'))$card->textContent=$title;
  if($p=$card->querySelector('.inner p,.folioCopy p,p'))$p->textContent=$row->summary;
  if($card->hasAttribute('data-cat'))$card->setAttribute('data-cat',1+array_search($row->category,Entry::CATEGORIES));
  if($card->hasAttribute('data-category')){
   $card->setAttribute('data-category',$row->category);
   $card->setAttribute('data-title',$title);
   if($label=$card->querySelector('small.label'))$label->textContent=$row->category;
  }
  if($row->image){
   if($card->matches('.tryCard')){$this->add($card->querySelector('h3'),$this->photo($row,'32px'),true);return;}
   if($img=$card->querySelector('img'))$img->setAttribute('src',$row->image);
   elseif($frame=$card->querySelector('.brandframe,.folioArt,.mini,.specItem>div')) {
    $frame->textContent='';$this->add($frame,$this->photo($row));
   }elseif($card->matches('a.tile')){$card->querySelector('svg')?->remove();$this->add($card,$this->photo($row,'48px'),true);}
  }
 }
 private function photo($x,$height='100%'){
  return '<img loading="lazy" alt="" style="max-width:100%;height:'.$height.';object-fit:contain" src="'.e($x->image?:'/assets/v.webp').'">';
 }
 private function serviceMenu($x){
  $index=['Development'=>0,'Design'=>1,'Marketing'=>2,'Hosting'=>3][$x->category];
  return $this->one("#group$index .svcList");
 }
 private function insert($x){
  $url='/'.$x->page->path.'/';$t=e($x->title);$s=e($x->summary);$c=e($x->category);
  $img=$this->photo($x);$icon=$this->photo($x,'42px');
  $href='href="'.$url.'"';
  $meta='data-title="'.$t.'" data-category="'.$c.'" data-keywords="'.$c.'"';
  if($x->module==='Services'){
   $n=1+array_search($x->category,Entry::CATEGORIES);
   $this->add($this->serviceMenu($x),"<a class=entry $href>$icon<span><strong>$t</strong><small>$s</small></span></a>");
   $this->add('#filters + .grid',"<a class=tile data-cat=$n $href>$icon<h3>$t</h3><p>$s</p><b>Explore service</b></a>",true);
   $this->add('.specSet',"<a class=specItem $href><div>$icon<span>→</span></div><h3>$t</h3><p>$s</p></a>",true);
  }elseif($x->module==='Solutions'){
   $id=$x->id;
   $this->add('.vzChooser:not(.serviceChoose)',"<button type=button class=vzPick aria-controls=custom$id aria-expanded=false>$icon<span>$t</span></button><div class=vzInfo id=custom$id hidden><a class=vzTitle $href>$t →</a><p>$s</p><a class=vzRequest href='/contact-us/?topic=demo'>Request a demo →</a></div>");
   $this->add('.compare .grid',"<div class=offer><div class=mini>$img</div><div class=inner><a $href><h3>$t</h3></a><p>$s</p><a class=btn $href>View solution →</a></div></div>",true);
   $this->add('.trySet',"<article class=tryCard><h3><a $href>$t</a></h3><p>$s</p><div class=pxPanel>$img</div><div class=tryLinks><a class=btn $href>View solution →</a></div></article>",true);
  }elseif($x->module==='Projects'){
   $this->add('.foliogrid',"<a class=folio $meta $href><div class=brandframe>$img</div><div class=folio-text><small class=label>$c</small><h2>$t</h2><p>$s</p><b>View case study →</b></div></a>",true);
   $this->add('.worktabs',"<button data-work='$x->id' aria-pressed=false>$c</button>");
   $this->add('.selection .grid',"<a class=case $href><div class='folioArt art0'>$img</div><div class=folioCopy><small>$c</small><h3>$t</h3><p>$s</p><span>View case study →</span></div></a>");
  }else{
   $picture='<img loading="lazy" alt="" src="'.e($x->image?:'/assets/kathmandu-team.jpg').'">';
   $this->add('.postgrid',"<a class=postcard $meta $href>$picture<div><small class=label>$c</small><h2>$t</h2><div class=metadata>Vibezen Editorial</div><p>$s</p><b>Read more</b></div></a>",true);
   $this->add('.readShelf',"<a class=readStory $href><div class=readPhoto>$picture</div><div><small>$c</small><h3>$t</h3><p>$s</p><span>Read article →</span></div></a>",true);
   $this->add('.railbox .widget',"<a class=recent $href>$picture<span>$t<small>$c</small></span></a>");
  }
  if($this->one('main .mapindex'))$this->add('main .mapindex',"<a $href>$t</a>");
 }
 private function people($module,$items){
  $clients=$module==='Clients';
  $area=$this->one($clients?'.vzClients':'.vzReviews');
  $grid=$this->one('main .grid');
  if(!$clients&&$this->one('.testimonials-sec .grid')){
   $grid=$this->one('.testimonials-sec .grid');
   $grid->textContent='';
   $this->add($grid,view('admin.review-tiles',compact('items'))->render());
  }
  if(!$area)return;
  if($clients){
   foreach($this->all('.hero-partners-set') as $track){
    $original=iterator_to_array($track->querySelectorAll('.hp-item'));
    $track->textContent='';
    foreach($items as $row){
     if($row->version===1&&$row->slot!==null&&isset($original[$row->slot])){
      $track->append($original[$row->slot]);continue;
     }
     $mark=$row->image?$this->photo($row,'36px'):'<i>'.e($row->summary).'</i>';
     $this->add($track,'<div class="hp-item" aria-label="'.e($row->title).'">'.$mark.'</div>');
    }
   }
   if(!$items->count()){$this->one('.hero-partners')?->remove();$area->remove();return;}
   $wall=$this->one('.logoWall');
   if(!$wall)return;
   $original=iterator_to_array($wall->querySelectorAll('div[style],figure.vz-extra-client'));
   $wall->textContent='';
   if($label=$this->one('#valued-clients .label'))$label->textContent=$items->contains('sample',true)?'Preview · Includes sample logos':'Clients';
   foreach($items as $row){
    if($row->slot!==null&&$row->version===1&&isset($original[$row->slot])){$wall->append($original[$row->slot]);continue;}
    $mark=$row->image?$this->photo($row,'42px'):e($row->summary);
    $this->add($wall,'<div style="--brand:#1758b4"><strong>'.$mark.'</strong><small>'.e($row->title).($row->sample?' · Sample':'').'</small></div>');
   }
  }else{
   if(!$items->count()){$area->remove();return;}
   if($more=$this->one('.vzHead .more'))$more->textContent='All reviews';
   $box=$this->one('.vzReviewTrack')??$this->one('.vzSlide')?->parentNode;
   if(!$box)return;
   $box->textContent='';
   foreach($items->sortBy(fn($r)=>$r->slot??-$r->id)->values() as $i=>$row){
    $label=($row->sample?'Sample review':'Client review').'　/　'.($i+1).' of '.$items->count();
    $img=$row->image?$this->photo($row,'50px'):'';
    $this->add($box,'<div class="vzSlide" '.($i?'hidden':'').'><div><div class="label">'.$label.'</div><blockquote>“'.e($row->summary).'”</blockquote><div class="byClient">'.$img.'<span><strong>'.e($row->title).'</strong><small>'.e($row->category).'</small></span></div></div></div>');
   }
  }
 }
}
