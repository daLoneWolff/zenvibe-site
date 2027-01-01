<?php
namespace Database\Seeders;
use App\Models\Page;
use App\Site;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void {
  $base=base_path('frontend/dist');
  foreach(\Illuminate\Support\Facades\File::allFiles($base) as $file){
   if($file->getFilename()!=='index.html')continue;
   $path=trim(str_replace('\\','/',$file->getRelativePath()),'/');
   $html=Site::document($path);
   $extract=fn($rx)=>html_entity_decode(preg_match($rx,$html,$m)?$m[1]:'',ENT_QUOTES|ENT_HTML5,'UTF-8');
   $title=$extract('~<title>(.*?)</title>~');
   $seo=['title'=>$title,'description'=>$extract('~name="description" content="([^"]*)"~'),'robots'=>$extract('~name="robots" content="([^"]*)"~'),'canonical'=>$extract('~rel="canonical" href="([^"]*)"~'),'image'=>$extract('~property="og:image" content="([^"]*)"~'),'keywords'=>'','focus'=>'','og_title'=>'','og_description'=>''];
   $group=explode('/',$path)[0];
   $section=['services'=>'Services','our-solutions'=>'Solutions','projects'=>'Projects','blog'=>'Blog','our-clients'=>'Clients','testimonials'=>'Reviews'][$group]??'Pages';
   Page::firstOrCreate(['path'=>$path],['section'=>$section,'label'=>$path?explode(' | ',$title)[0]:'Homepage','content'=>Site::copy($html)[1],'seo'=>$seo]);
  }
  \App\Models\Entry::install();
  \App\Models\Entry::importExamples();
  \App\Models\Topic::install();
 }
}
