<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up():void {
        Schema::create('job_applications',function(Blueprint $t){
            $t->id();
            $t->unsignedBigInteger('job_id')->index();
            $t->string('position',512);
            $t->string('fullname',100);
            $t->string('email',180);
            $t->string('phone',25);
            $t->text('portfolio')->nullable();
            $t->text('note')->nullable();
            $t->uuid('document')->unique();
            $t->string('status',24)->default('New');
            $t->timestamps();
        });
    }
    public function down():void {
        if(\Illuminate\Support\Facades\DB::table('job_applications')->exists()){
            throw new RuntimeException('Applications exist. Preserve the table and private CVs before removing this feature.');
        }
        Schema::dropIfExists('job_applications');
    }
};
