<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void{
  Schema::create('topics',function(Blueprint $t){
   $t->id();$t->string('kind',8);$t->string('name',255);$t->text('answer')->nullable();
   $t->unsignedInteger('position')->default(0);$t->boolean('published')->default(true);$t->timestamps();
   $t->index(['kind','published','position']);
  });
  Schema::create('page_topic',function(Blueprint $t){
   $t->foreignId('page_id')->constrained()->cascadeOnDelete();
   $t->foreignId('topic_id')->constrained()->cascadeOnDelete();
   $t->primary(['page_id','topic_id']);
  });
  App\Models\Topic::install();
 }
 public function down():void{
  DB::table('settings')->where('name','topics_v5')->delete();Schema::dropIfExists('page_topic');Schema::dropIfExists('topics');
 }
};
