<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  if(!Schema::hasTable('entries'))Schema::create('entries',function(Blueprint $t){
   $t->id();$t->string('module',25)->index();
   $t->foreignId('page_id')->nullable()->unique()->constrained()->cascadeOnDelete();
   $t->unsignedInteger('slot')->nullable();$t->unique(['module','slot']);
   $t->string('title');$t->text('summary');$t->string('category')->default('');
   $t->text('image')->nullable();$t->boolean('sample')->default(false);
   $t->unsignedInteger('version')->default(1);$t->timestamps();
  });
  if(DB::table('pages')->exists())App\Models\Entry::install();
 }
 public function down():void {Schema::dropIfExists('entries');}
};
