<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration {
 public function up():void{
  foreach(['users'=>['role'=>'Administrator','active'=>true],'media'=>['caption'=>null,'description'=>null],'entries'=>['publication'=>'Published','launch_on'=>null,'expires_on'=>null,'details'=>null],'pages'=>['rich_body'=>null,'visible'=>true]] as $name=>$columns)
   foreach($columns as $key=>$default)if(!Schema::hasColumn($name,$key))Schema::table($name,function(Blueprint $t)use($key,$default){
    if(is_bool($default))$t->boolean($key)->default(true);
    elseif($default!==null)$t->string($key,32)->default($default);
    elseif(str_ends_with($key,'_on'))$t->date($key)->nullable();
    else $t->longText($key)->nullable();
   });
  if(!DB::table('settings')->where('name','publication_installed')->exists()){
   DB::table('entries')->where('module','Projects')->where('publication','Published')->update(['publication'=>'Live']);
   DB::table('settings')->insert(['name'=>'publication_installed','value'=>'1']);
  }
 }
 public function down():void{throw new RuntimeException('This migration retains user data. Restore a verified backup to revert.');}
};
