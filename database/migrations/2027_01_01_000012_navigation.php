<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration{
 public function up():void{
  DB::transaction(function(){
   if(!DB::table('studio')->where('kind','menus')->exists()){
    foreach(App\Navigation::defaults() as $group=>$links){
     $order=0;
     foreach($links as $link=>$name){
      DB::table('studio')->insert(['kind'=>'menus','position'=>$order+=10,'data'=>json_encode(compact('group','link','name')),'created_at'=>now(),'updated_at'=>now()]);
     }
    }
   }
  });
 }
 public function down():void{throw new RuntimeException('Preserve the configured navigation.');}
};
