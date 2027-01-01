<?php
require __DIR__.'/../vendor/autoload.php';
$app=require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use Illuminate\Support\Facades\{Http,DB};
use App\Models\{Topic,Page};
use App\Services\Chatbot\RagService;
if(!app()->environment('local','testing'))exit("Local only.\n");
DB::beginTransaction();
try {
 $qa=Topic::whereKind('faqs')->wherePublished(true)->firstOrFail();
 $reply=App\Http\BotDesk::localReply($qa->name,null,true);
 if($reply['response']!==$qa->answer)throw new RuntimeException('FAQ reply failed');
 $tag=Topic::whereKind('tags')->firstOrFail();
 $html=App\Site::render(Page::wherePath('blog')->firstOrFail())->getContent();
 if(!str_contains($html,'?tag='.rawurlencode($tag->name)))throw new RuntimeException('Blog tag missing');
 config(['chatbot.key'=>'local-test-only']);
 Http::preventStrayRequests();
 Http::fake(['*embedContent'=>Http::response(['embedding'=>['values'=>[1.0,0.0,0.5]]]),
  '*generateContent'=>Http::response(['candidates'=>[['content'=>['parts'=>[['text'=>'Simulated answer']]]]]])]);
 $rag=app(RagService::class);
 if(!$rag->indexCmsPages())throw new RuntimeException('CMS indexing failed');
 if(!$rag->indexText('Example','Sample public document for testing Vibezen Technology knowledge base.'))throw new RuntimeException('Upload indexing failed');
 if($rag->chat('What can you build for my store?')['response']!=='Simulated answer')throw new RuntimeException('AI test failed');
 echo "PASS FAQ, tags, simulated Gemini indexing and response\n";
} finally {DB::rollBack();}
