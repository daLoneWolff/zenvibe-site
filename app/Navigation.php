<?php
namespace App;
use App\Models\{Page,Studio,Entry};
final class Navigation{
 public const GROUPS=['Header','Company','Footer Services','Footer Solutions','Footer Company','Footer Explore','Legal'];
 public static function defaults(){
  return [
   'Header'=>['/'=>'Home','/services/'=>'Services','/our-solutions/'=>'Our Solutions','/projects/'=>'Projects','/blog/'=>'Blog','#company'=>'Company'],
   'Company'=>['/about-us/'=>'About us','/our-team/'=>'Our team','/our-clients/'=>'Our clients','/testimonials/'=>'Testimonials','/careers/'=>'Careers','/faq/'=>'FAQ','/contact-us/'=>'Contact us'],
   'Footer Services'=>['/services/website-development/'=>'Web development','/services/mobile-app-development/'=>'Mobile apps','/services/custom-software/'=>'Custom software','/services/web-hosting/'=>'Hosting','/services/digital-marketing/'=>'Digital marketing','/services/product-branding/'=>'Branding','/services/'=>'All services'],
   'Footer Solutions'=>['/our-solutions/construction-management/'=>'Construction management','/our-solutions/billing/'=>'Billing software','/our-solutions/ai/'=>'AI for business','/our-solutions/'=>'All solutions'],
   'Footer Company'=>['/about-us/'=>'About us','/our-team/'=>'Our team','/our-clients/'=>'Our clients','/testimonials/'=>'Testimonials','/careers/'=>'Careers'],
   'Footer Explore'=>['/projects/'=>'Projects','/blog/'=>'Blog','/faq/'=>'FAQ','/contact-us/'=>'Contact us'],
   'Legal'=>['/privacy-policy/'=>'Privacy Policy','/terms-and-conditions/'=>'Terms & Conditions','/sitemap/'=>'Sitemap']
  ];
 }
 public static function apply($html,$page){
  $doc=Entry::dom($html);
  $rows=Studio::items('menus')->groupBy(fn($s)=>$s->data['group']);
  $paths=Page::published()->pluck('path')->flip();
  $links=function($group)use($rows,$paths){
   $links=[];
   foreach($rows->get($group,collect()) as $row){
    $d=$row->data;$url=$d['link'];
    if(!Studio::safe($url))continue;
    if(str_starts_with($url,'/')&&!isset($paths[trim(parse_url($url,PHP_URL_PATH),'/')]))continue;
    $links[$url]=$d['name'];
   }
   return $links;
  };
  $make=function($url,$name)use($doc){
   $a=$doc->createElement('a');$a->setAttribute('href',$url);$a->textContent=$name;
   return $a;
  };
  $nav=$doc->querySelector('.nav-desktop');
  $mobile=$doc->querySelector('.mobile-nav-list');
  if($nav&&$mobile){
   $branches=[];
   foreach($nav->querySelectorAll('.branch') as $b)$branches[$b->querySelector('.trigger')?->getAttribute('data-href')??'']=$b;
   $drop=$nav->querySelector('details.drop');
   $nav->textContent='';$mobile->textContent='';
   $addMobile=function($url,$label)use($doc,$mobile,$make){$li=$doc->createElement('li');$li->append($make($url,$label));$mobile->append($li);};
   foreach($links('Header') as $url=>$label){
    if($url==='#company'&&$drop){
     $drop->querySelector('summary')->textContent=$label;
     $menu=$drop->querySelector('div');$menu->textContent='';
     foreach($links('Company') as $u=>$name){$menu->append($make($u,$name));$addMobile($u,$name);}
     if($menu->childElementCount)$nav->append($drop);
     continue;
    }
    if(isset($branches[$url])){
     $node=$branches[$url];$trigger=$node->querySelector('.trigger');
     foreach($trigger->childNodes as $n)if($n instanceof \Dom\Text&&trim($n->textContent)!==''){$n->textContent=$label;break;}
    }else{
     $node=$make($url,$label);$node->setAttribute('class','nav-link text-link'.(trim(request()->path(),'/')===trim($url,'/')?' is-active':''));
    }
    $nav->append($node);$addMobile($url,$label);
   }
  }
  foreach($doc->querySelectorAll('[data-vz7="footer"] details') as $group){
   $summary=$group->querySelector('summary');
   if(!$summary)continue;
   $type='Footer '.trim($summary->textContent);
   if(!in_array($type,self::GROUPS,true))continue;
   $group->textContent='';$group->append($summary);
   foreach($links($type) as $url=>$label){$a=$make($url,$label);if(in_array($url,['/services/','/our-solutions/']))$a->setAttribute('class','more');$group->append($a);}
  }
  if($legal=$doc->querySelector('[data-vz7="footer"] nav.links')){
   $legal->textContent='';
   foreach($links('Legal') as $url=>$label)$legal->append($make($url,$label));
  }
  if($page->path===''&&!empty($page->custom['layout'])&&($main=$doc->querySelector('main'))){
   $items=[];
   foreach($doc->querySelectorAll('main > *') as $node){
    $config=null;
    foreach($page->custom['layout'] as $key=>$v)if($node->classList->contains($key)){$config=$v;break;}
    if($config&&$config['hide']){$node->remove();continue;}
    $items[]=['node'=>$node,'order'=>$config['order']??1000];
   }
   foreach(collect($items)->sortBy('order') as $v)$main->append($v['node']);
  }
  return $doc->saveHtml();
 }
}
