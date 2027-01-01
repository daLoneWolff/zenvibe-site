<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up():void {
        Schema::create('vz_mail',function(Blueprint $t){
            $t->id();
            $t->string('source',24);
            $t->unsignedBigInteger('record_id');
            $t->string('audience',16);
            $t->string('state',16)->index();
            $t->unsignedInteger('attempts')->default(0);
            $t->timestamps();
            $t->unique(['source','record_id','audience']);
        });
    }
    public function down():void {
        if (\Illuminate\Support\Facades\DB::table('vz_mail')->exists()) {
            throw new RuntimeException('Preserve the mail history before rollback.');
        }
        Schema::dropIfExists('vz_mail');
    }
};
