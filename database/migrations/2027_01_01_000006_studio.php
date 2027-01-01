<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\{DB,Schema};
use App\Models\Page;

return new class extends Migration {
 public function up():void {
  Schema::create('studio',function(Blueprint $t){
   $t->id();$t->string('kind',24)->index();$t->integer('position')->default(0);
   $t->json('data');$t->timestamps();
  });
  Schema::table('pages',fn(Blueprint $t)=>$t->json('custom')->nullable());
  Schema::create('traffic',function(Blueprint $t){
   $t->id();$t->date('day')->index();$t->uuid('visitor');$t->string('path');
   $t->string('source');$t->string('device',16);$t->string('country',2)->nullable();
   $t->index(['day','visitor']);
  });
  foreach(['Facebook'=>'https://www.facebook.com/vibezentechnology/','Instagram'=>'https://www.instagram.com/vibezentechnology/','TikTok'=>'https://www.tiktok.com/@vibezentechnology','WhatsApp'=>'https://wa.me/9779746230853'] as $name=>$link)
   DB::table('studio')->insert(['kind'=>'social','data'=>json_encode(compact('name','link')),'created_at'=>now()]);
  Page::firstOrCreate(['path'=>'request-demo'],['section'=>'Pages','label'=>'Request a demo','content'=>['Request a demo','Tell us what you want to explore. We’ll get in touch to arrange your walkthrough.'],'seo'=>[
   'title'=>'Request a software demo | Vibezen Technology','description'=>'Book a personal walkthrough of Vibezen software for construction management, billing or AI support in Nepal.',
   'robots'=>'index,follow','canonical'=>'https://vibezentechnology.com/request-demo/','image'=>'https://vibezentechnology.com/assets/kathmandu-team.jpg','keywords'=>'','focus'=>'software demo','og_title'=>'','og_description'=>'']]);
 }
 public function down():void {
  Schema::dropIfExists('traffic');Schema::dropIfExists('studio');
  Schema::table('pages',fn(Blueprint $t)=>$t->dropColumn('custom'));
  Page::wherePath('request-demo')->delete();
 }
};
