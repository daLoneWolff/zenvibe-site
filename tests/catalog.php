<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\{Page,Entry};
use App\Site;
use Illuminate\Support\Facades\DB;
if(!app()->environment('local','testing'))exit("Use a local test installation.\n");
DB::beginTransaction();
try{
 $removed=[];
 foreach(Entry::ROOT as $m=>$root){
  $items=Entry::where('module',$m)->orderBy('slot')->get();
  $remove=$items->first();$edit=$items->last();
  $edit->update(['version'=>2,'title'=>'Edit '.$m,'summary'=>'Preview edit','image'=>'/assets/v.webp']);
  if($remove->page){$removed[]='/'.$remove->page->path.'/';$remove->page->delete();}else $remove->delete();
 }
 foreach(Page::all() as $p){
  $html=Site::render($p)->getContent();
  foreach($removed as $url)if(str_contains($html,'href="'.$url))throw new Exception('Stale link '.$url.' on '.$p->path);
  foreach(Entry::ROOT as $m=>$root){
   if($p->path===$root&&!str_contains($html,'Edit '.$m))throw new Exception('Missing edit '.$m);
  }
 }
 echo "PASS existing entries, links and pages\n";
}finally{DB::rollBack();}
