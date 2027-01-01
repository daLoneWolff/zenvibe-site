<?php
// On an isolated local test database with the Vibezen SQL installed.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\{Page,Entry,Studio};
use App\Site;
use Illuminate\Support\Facades\DB;
if(!app()->environment('local','testing'))exit("Local only.\n");
function checkStudio($ok,$label){if(!$ok)throw new RuntimeException($label);}
DB::beginTransaction();
try{
 foreach(['javascript:alert(1)','data:text/html,test','//evil.example','/\\evil.example'] as $bad)checkStudio(!Studio::safe($bad),'Invalid URL');
 foreach(Page::all() as $page){
  $doc=Entry::dom(Site::render($page)->getContent());
  checkStudio($doc->querySelector('main h1'),$page->path.' heading');
  checkStudio($doc->querySelectorAll('meta[name=keywords]')->length===1,$page->path.' keywords');
  checkStudio($doc->querySelector('header a[href^="/request-demo/"]'),$page->path.' demo');
 }
 $page=Page::wherePath('our-solutions/billing')->firstOrFail();
 $editor=new App\Http\Editor;
 Site::render($page,$editor);
 $key=collect($editor->fields)->search(fn($item)=>$item['original']==='Invoice creation');
 checkStudio($key!==false,'Feature not found');
 $page->custom=['fields'=>[$key=>'Invoice <example>'],'links'=>'Team | /our-team/','blocks'=>[['title'=>'New section','copy'=>'Text','image'=>null,'url'=>null]]];
 $doc=Entry::dom(Site::render($page)->getContent());
 checkStudio(str_contains($doc->body->textContent,'Invoice <example>'),'Feature text');
 checkStudio($doc->querySelector('.related a')->getAttribute('href')==='/our-team/','Links');
 checkStudio($doc->querySelector('.studioBlock h2')->textContent==='New section','Blocks');
 echo "PASS ".Page::count()." pages, demo, keywords, links, feature overrides and extra sections\n";
}finally{DB::rollBack();}
