<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
 public function up():void {
  Schema::create('media',function(Blueprint $t){
   $t->id();$t->string('path')->unique();$t->string('title');$t->string('alt')->nullable();
   $t->boolean('original')->default(false);$t->unsignedBigInteger('bytes');$t->timestamps();
  });
  Schema::create('image_placements',function(Blueprint $t){
   $t->id();$t->foreignId('source_id')->constrained('media')->cascadeOnDelete();
   $t->foreignId('media_id')->constrained('media')->restrictOnDelete();
   $t->string('scope',64);$t->unique(['source_id','scope']);
  });
  $files=Illuminate\Support\Facades\File::allFiles(public_path('assets'));
  $files[]=new SplFileInfo(public_path('favicon.png'));
  foreach($files as $file){
   if(!in_array(strtolower($file->getExtension()),['jpg','png','webp','jpeg','svg','gif','avif']))continue;
   $path=str_replace('\\','/',substr($file->getPathname(),strlen(public_path())));
   DB::table('media')->insert(['title'=>ucwords(str_replace(['-','_'],' ',pathinfo($path,PATHINFO_FILENAME))),
    'path'=>$path,'original'=>true,'bytes'=>$file->getSize(),'created_at'=>now(),'updated_at'=>now()]);
  }
 }
 public function down():void {Schema::dropIfExists('image_placements');Schema::dropIfExists('media');}
};
