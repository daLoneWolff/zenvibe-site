<?php
// Use only on a disposable copy after importing the included SQL.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use App\Models\{Entry,Page,Media};
use App\Site;
use Illuminate\Support\Facades\DB;
if(!app()->environment('local','testing'))exit("Local only.\n");
DB::beginTransaction();
try{
 $home=Page::where('path','')->firstOrFail();
 $other=Page::where('path','about-us')->firstOrFail();
 $source=Media::where('path','/assets/vibezen-wordmark.svg')->firstOrFail();
 $target=Media::where('path','/assets/v.webp')->firstOrFail();
 DB::table('image_placements')->insert(['source_id'=>$source->id,'scope'=>$home->id,'media_id'=>$target->id]);
 $src=fn($page)=>Entry::dom(Site::render($page)->getContent())->querySelector('img.vz-wordmark')->getAttribute('src');
 if($src($home)!==$target->path||$src($other)===$target->path)throw new Exception('Page scope failed');
 foreach(['Services','Solutions','Projects','Blog','Clients','Reviews'] as $m){
  $entry=Entry::where('module',$m)->firstOrFail();
  $entry->update(['version'=>2,'image'=>'/assets/v.webp','title'=>'Media test '.$m]);
 }
 foreach(Page::all() as $page)Site::render($page);
 echo "PASS scoped replacements and six content types\n";
}finally{DB::rollBack();}
