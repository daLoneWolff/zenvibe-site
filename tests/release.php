<?php
use Illuminate\Support\Facades\{DB,Mail};
use App\Models\Entry;
use App\{Delivery,Rich};
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if(!app()->environment('testing','local'))exit("Only for a disposable local installation.\n");
function verifyRelease($ok,$what){ if(!$ok)throw new RuntimeException($what); }
DB::beginTransaction();
try{
    $project=Entry::published()->where('module','Projects')->firstOrFail();
    foreach([['Live',null,null,true],['Live',null,today(),false],['Live',today()->addDay(),null,false],['Under construction',null,null,false],['Expired',null,null,false]] as [$state,$from,$to,$expected]){
        $project->update(['publication'=>$state,'launch_on'=>$from,'expires_on'=>$to]);
        verifyRelease(Entry::published()->whereKey($project->id)->exists()===$expected,'Project visibility '.$state);
    }
    $out=Rich::clean('<p><strong>Safe</strong><img src="x" onerror="bad"><script>bad()</script><a href="javascript:bad()">test</a></p>');
    verifyRelease(str_contains($out,'<strong>Safe</strong>')&&!str_contains($out,'bad'),'HTML filtering');
    config(['vz_forms.smtp'=>['host'=>'test','transport'=>'array'],'vz_forms.from'=>'sender@example.com','vz_forms.inbox'=>'company@example.com']);
    $record=DB::table('enquiries')->insertGetId(['kind'=>'Demo','name'=>'Demo','email'=>'customer@example.com','topic'=>'Test','message'=>'PRIVATE-BODY']);
    foreach(['customer','company'] as $who){
        $id=DB::table('vz_mail')->insertGetId(['source'=>'enquiry','record_id'=>$record,'audience'=>$who,'state'=>'pending']);
        Delivery::send($id);
        Delivery::send($id);
        verifyRelease(DB::table('vz_mail')->where('id',$id)->value('state')==='sent','Mail '.$who);
    }
    $messages=Mail::mailer('vz_forms')->getSymfonyTransport()->messages();
    verifyRelease($messages->count()===2,'Duplicate deliveries');
    foreach(['customer','company'] as $i=>$recipient){
        $msg=$messages[$i]->getOriginalMessage();
        verifyRelease($msg->getTo()[0]->getAddress()===$recipient.'@example.com','Recipient');
        verifyRelease(str_contains($msg->getTextBody(),'PRIVATE-BODY')===($i===1),'Confirmation privacy');
    }
    echo "PASS project dates, rich HTML, company/customer notifications with in-memory transport\n";
} finally { DB::rollBack(); }
