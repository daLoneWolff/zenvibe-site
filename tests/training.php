<?php
// Run on a disposable installation with the supplied SQL and no private files.
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\{Http,DB,Artisan};
use App\Services\Chatbot\LibraryIndex;
use App\Http\Training;
use Illuminate\Http\Request;
if(!app()->environment('local','testing'))exit("Local only.\n");
config(['chatbot.key'=>'mock-only']);
Http::preventStrayRequests();
Http::fake(['*embedContent'=>Http::response(['embedding'=>['values'=>[0.2,0.8,0.5]]])]);
$dir=LibraryIndex::folder();
if(!is_dir($dir))mkdir($dir,0750,true);
$name='training-'.bin2hex(random_bytes(6)).'.md';
$file=$dir.DIRECTORY_SEPARATOR.$name;
DB::beginTransaction();
try{
 file_put_contents($file,'Training test. The team designs and develops ecommerce sites.');
 $library=app(LibraryIndex::class);
 $source=array_search($name,array_column($library->sources(),'name'));
 if($source===false)throw new RuntimeException('Local document not found');
 if(Artisan::call('chatbot:index',['--file'=>$file,'--title'=>'Example title']))throw new RuntimeException('Single file CLI failed');
 $key=collect($library->sources())->search(fn($s)=>$s['name']===$name);
 $run=fn($key)=>app(Training::class)->run(Request::create('/admin/chatbot/index','POST',['source'=>$key,'title'=>'Revised title']),$library,app(App\Services\Chatbot\RagService::class));
 if(!$run($key)->isSuccessful()||$run('../.env')->getStatusCode()!==404)throw new RuntimeException('Folder selection error');
 if(Artisan::call('chatbot:index'))throw new RuntimeException('Full indexing failed');
 $docs=DB::table('chatbot_documents')->where('file_name',$name);
 if($docs->count()!==1||$docs->value('title')!=='Revised title')throw new RuntimeException('Duplicate or title lost');
 if(!$run('profile')->isSuccessful()||!$run('finish')->isSuccessful())throw new RuntimeException('CMS failed');
 echo "PASS CLI + training action, folder selection, title preservation and repeat indexing (simulated Gemini).\n";
}finally{DB::rollBack();unlink($file);}
