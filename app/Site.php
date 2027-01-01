<?php
namespace App;
use App\Models\Page;
use Illuminate\Support\Facades\DB;

class Site {
 // Only the trusted, packaged HTML supplies markup. Editors can replace plain text nodes.
 public static function document($path){
  $html=file_get_contents(base_path('frontend/dist/'.trim($path,'/').'/index.html'));
  return str_replace([
   'Prepare demo email','Prepare email','Review the draft and send it in your email app.',
   'Send the draft from your email app to info@vibezentechnology.com.',
   'The contact form prepares a draft in your email app with your name, email address, optional phone number, selected topic and message. Your email app may save the draft. Vibezen receives it only when you send it.'
  ],['Request a demo','Send enquiry','Your details will be saved for follow-up.',
   'We’ll use your details to arrange a demo.',
   'Contact and demo forms store your name, email, optional phone number, topic and message in our website database for follow-up by authorised administrators. We use a session cookie to protect form submissions.'], $html);
 }
 public static function copy($html,$changes=[]){
  $texts=[];
  $html=preg_replace_callback('~<main\b[^>]*>.*?</main>~s',function($m)use(&$texts,$changes){
   return preg_replace_callback('~<(h[1-6]|p|blockquote|summary|strong|li|b|figcaption|small|span|em)\b[^>]*>\K[^<>]+(?=</\1>)~iu',function($hit) use(&$texts,$changes){
    $text=html_entity_decode(trim($hit[0]),ENT_QUOTES|ENT_HTML5,'UTF-8');
    if(!preg_match('/\pL/u',$text)||mb_strlen($text)<3)return $hit[0];
    $i=count($texts);$texts[]=$text;
    return isset($changes[$i]) && $changes[$i]!==$text ? str_replace(trim($hit[0]),e($changes[$i]),$hit[0]) : $hit[0];
   },$m[0]);
  },$html);
  return [$html,$texts];
 }
 public static function render(Page $page){
  $view=self::viewFor($page);
  if($view){
   $entries=\App\Models\Entry::with('page:id,path')->orderBy('id')->get()->groupBy('module');
   $s=$page->seo;
   $schema=[
    '@context'=>'https://schema.org',
    '@type'=>str_contains($page->path,'blog/') ? 'BlogPosting' : (str_starts_with($page->path,'services/') ? 'Service' : 'WebPage'),
    'url'=>$s['canonical'] ?? '',
    'name'=>$s['title'] ?? $page->label,
    'description'=>$s['description'] ?? '',
   ];
   $org=['@type'=>'Organization','name'=>'Vibezen Technology','url'=>url('/'),'telephone'=>'+9779746230853','email'=>'info@vibezentechnology.com','logo'=>url('/assets/vibezen-logo.svg')];
   $schema[$schema['@type']==='Service'?'provider':'publisher']=$org;
   if($schema['@type']==='BlogPosting'){$schema['headline']=$s['title']??$page->label;$schema['author']=$org;if(!empty($s['image']))$schema['image']=$s['image'];}
   $html=view($view,[
    'page'=>$page,
    'seo'=>$page->seo,
    'ogType'=>str_contains($page->path,'blog/') ? 'article' : 'website',
    'schema'=>$schema,
    'themeCss'=>'',
    'services'=>$entries->get('Services',collect()),
    'solutions'=>$entries->get('Solutions',collect()),
    'projects'=>$entries->get('Projects',collect()),
    'posts'=>$entries->get('Blog',collect()),
    'clients'=>$entries->get('Clients',collect()),
    'reviews'=>$entries->get('Reviews',collect()),
   ])->render();
   // Keep admin content-block edits working (same index mapping as dist)
   [$html]=self::copy($html,$page->content);
  }else{
   if(is_file(base_path('frontend/dist/'.$page->path.'/index.html'))){
    [$html]=self::copy(self::document($page->path),$page->content);
   }else{
    $entry=\App\Models\Entry::where('page_id',$page->id)->firstOrFail();
    $html=preg_replace_callback('~<main\b.*?</main>~s',fn()=>view('detail',['page'=>$page,'entry'=>$entry])->render(),self::document('about-us'));
   }
  }
  $html=(new Catalog)->render($html,$page);
  $s=$page->seo;
  $meta=['description'=>$s['description'],'robots'=>$s['robots'],'og:title'=>$s['og_title']?:$s['title'],'og:description'=>$s['og_description']?:$s['description'],'og:url'=>$s['canonical'],'og:image'=>$s['image']];
  $html=preg_replace_callback('~(<meta (?:name|property)="([^"]+)" content=")([^"]*)~',fn($m)=>$m[1].(isset($meta[$m[2]])?e($meta[$m[2]]):$m[3]),$html);
  $html=preg_replace_callback('~<title>.*?</title>~s',fn()=>'<title>'.e($s['title']).'</title>',$html);
  $html=preg_replace_callback('~<link rel="canonical" href="[^"]*">~',fn()=>'<link rel="canonical" href="'.e($s['canonical']).'">',$html);
  $html=preg_replace_callback('~(<script type="application/ld\+json">)(.*?)</script>~s',function($m)use($s){
   $j=json_decode($m[2],true);
   if(!is_array($j))$j=[];
   $j['description']=$s['description'];$j['url']=$s['canonical'];$j['name']=$s['title'];
   return $m[1].json_encode($j,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).'</script>';
  },$html);
  $add='<meta name="keywords" content="'.e($s['keywords']).'"><meta name="twitter:card" content="summary_large_image">';
  foreach(['title','description','image'] as $k)$add.='<meta name="twitter:'.$k.'" content="'.e($meta['og:'.$k]).'">';
  if(!str_contains($html,'name="csrf-token"'))$add.='<meta name="csrf-token" content="'.e(csrf_token()).'">';
  $theme=DB::table('settings')->pluck('value','name');
  $css='';
  foreach(['accent','ink','paper','soft','blue'] as $key)if(preg_match('/^#[a-fA-F0-9]{6}$/',$theme[$key]??''))$css.='--'.$key.':'.$theme[$key].';';
  if($css)$add.='<style>html:not([data-theme=dark]),html:not([data-theme=dark]) body{'.$css.'}html:not([data-theme=dark]) .btn{background:var(--blue)}</style>';
  $html=str_replace('</head>',$add.'</head>',$html);
  if(str_contains($html,'<form')){
   $html=preg_replace_callback('~<form([^>]*)>~',fn($m)=>'<form'.$m[1].' method="post" action="/enquiries">'.csrf_field().'<input type="hidden" name="source" value="'.e($page->path).'">',$html);
   $html=str_replace('<select id="topic"','<select name="topic" id="topic"',$html);
   if(session('receipt'))$html=str_replace('</form>','<p role="status">'.e(session('receipt')).'</p></form>',$html);
  }
  return response(Models\Media::apply($html,$page))->header('Cache-Control','private, no-store');
 }

 private static function viewFor(Page $page): ?string {
  $p=trim($page->path,'/');
  $name=$p==='' ? 'home' : str_replace('/','.',$p);
  $view='pages.'.$name;
  return view()->exists($view) ? $view : null;
 }
}
