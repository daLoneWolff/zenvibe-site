<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('users',function(Blueprint $t){
   $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password'); $t->rememberToken(); $t->timestamps();
  });
  Schema::create('pages',function(Blueprint $t){
   $t->id(); $t->string('path')->unique(); $t->string('section')->index(); $t->string('label');
   $t->longText('content'); $t->longText('seo'); $t->unsignedSmallInteger('revision')->default(1); $t->timestamps();
  });
  Schema::create('enquiries',function(Blueprint $t){
   $t->id(); $t->string('name'); $t->string('email'); $t->string('phone')->nullable(); $t->string('topic');
   $t->string('kind')->index(); $t->text('message')->nullable(); $t->string('status')->default('New')->index(); $t->text('notes')->nullable(); $t->timestamps();
  });
  Schema::create('settings',function(Blueprint $t){$t->string('name')->primary();$t->text('value');});
 }
 public function down(): void {
  foreach(['settings','enquiries','pages','users'] as $table)Schema::dropIfExists($table);
 }
};
