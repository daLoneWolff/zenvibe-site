<?php
namespace App\Services\Chatbot;

use App\Models\Page;
use Illuminate\Support\Facades\{Cache,DB};
use RuntimeException;

class LibraryIndex {
 public function __construct(private RagService $rag){}
 public static function folder():string{return storage_path('app/chatbot-docs');}
 public function sources():array{
  $list=['profile'=>['kind'=>'cms','label'=>'Company profile','name'=>'company-profile']];
  foreach(Page::published()->orderBy('id')->get() as $page){
   if(str_contains($page->seo['robots']??'','noindex'))continue;
   $list['page-'.$page->id]=['kind'=>'cms','label'=>$page->label,'name'=>$page->path?:'home','page'=>$page->id];
  }
  $dir=self::folder();
  if(is_dir($dir)&&!is_link($dir)){
   foreach(scandir($dir)?:[] as $name){
    $path=$dir.DIRECTORY_SEPARATOR.$name;
    if(str_starts_with($name,'.')||is_link($path)||!is_file($path)||!is_readable($path)||!preg_match('/\.(pdf|docx|txt|md)$/iD',$name))continue;
    $list['file-'.hash('sha256',$name)]=['kind'=>'folder','label'=>$name,'name'=>$name,'bytes'=>filesize($path),'modified'=>filemtime($path)];
   }
  }
  return $list;
 }
 private function replace(string $kind,string $name,callable $write):int{
  return Cache::lock('bot-index-'.hash('sha256',$kind.'/'.$name),1800)->block(3,function()use($kind,$name,$write){
   return DB::transaction(function()use($kind,$name,$write){
    $old=DB::table('chatbot_documents')->where('source_type',$kind)->where('file_name',$name)->pluck('id');
    $count=$write();
    if(!$count)throw new RuntimeException('Document contains no readable text.');
    DB::table('chatbot_documents')->whereIn('id',$old)->delete();
    return $count;
   });
  });
 }
 public function file(string $path,?string $title=null):int{
  if(!is_file($path)||!is_readable($path)||!preg_match('/\.(pdf|docx|txt|md)$/iD',$path))throw new RuntimeException('Choose a readable PDF, DOCX, TXT or MD file.');
  $name=basename($path);
  if(realpath(dirname($path))!==realpath(self::folder()))return DB::transaction(fn()=>$this->rag->indexFile($path,$title));
  $title=$title?:DB::table('chatbot_documents')->where('source_type','folder')->where('file_name',$name)->latest('id')->value('title');
  return $this->replace('folder',$name,fn()=>$this->rag->indexFile($path,$title,$name,'folder'));
 }
 public function one(array $source,?string $title=null):int{
  if($source['kind']==='folder')return $this->file(self::folder().DIRECTORY_SEPARATOR.$source['name'],$title);
  $page=isset($source['page'])?Page::findOrFail($source['page']):null;
  return $this->replace('cms',$source['name'],fn()=>$this->rag->indexPage($page));
 }
 public function cleanCms():void{
  $keys=array_column(array_filter($this->sources(),fn($s)=>$s['kind']==='cms'),'name');
  DB::table('chatbot_documents')->where('source_type','cms')->whereNotIn('file_name',$keys)->delete();
 }
}
