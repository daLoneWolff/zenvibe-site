<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::table('entries',fn(Blueprint $t)=>$t->decimal('rating',2,1)->nullable());
  if(DB::table('pages')->exists())App\Models\Entry::importExamples();
 }
 public function down():void{
  Schema::table('entries',fn(Blueprint $t)=>$t->dropColumn('rating'));
 }
};
