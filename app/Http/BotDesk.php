<?php
namespace App\Http;

use App\Models\{Studio,Topic};
use App\Services\Chatbot\RagService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BotDesk {
 public const DEFAULTS=[
  'mode'=>'auto','name'=>'Vibezen AI',
  'welcome'=>'Namaste! How can we help you today?',
  'fallback'=>'I couldn’t find a matching answer. Please contact our team for details.',
  'starters'=>"How do I start a project?\nCan you improve an existing website?\nHow much will my website cost?"
 ];
 public static function settings(){
  return (Studio::whereKind('assistant')->first()?->data??[])+self::DEFAULTS;
 }
 public function save(Request $r){
  $data=$r->validate(['mode'=>'required|in:auto,faq,off','name'=>'required|string|max:42','welcome'=>'required|string|max:600','fallback'=>'required|string|max:600','starters'=>'nullable|string|max:900']);
  Studio::updateOrCreate(['kind'=>'assistant'],['data'=>$data]);
  return redirect('/admin/chatbot')->with('ok','Chatbot settings saved.');
 }
 public function index(Request $r,RagService $rag,?int $thread=null){
  $config=self::settings();
  $connected=$rag->isConfigured();
  $documents=DB::table('chatbot_documents as d')->select('d.*')->selectSub(DB::table('chatbot_chunks')->selectRaw('count(*)')->whereColumn('document_id','d.id'),'chunks')->orderByDesc('id')->get();
  $questions=Topic::whereKind('faqs')->wherePublished(true)->whereHas('pages',fn($q)=>$q->published())->orderBy('position')->get();
  $all=DB::table('chatbot_conversations');
  $count=$all->count();
  $search=mb_substr(trim((string)$r->string('q')),0,120);
  if($search!=='')$all->whereExists(fn($q)=>$q->from('chatbot_messages')->whereColumn('conversation_id','chatbot_conversations.id')->where('content','like','%'.addcslashes($search,'%_\\').'%'));
  $threads=$all->whereExists(fn($q)=>$q->from('chatbot_messages')->whereColumn('conversation_id','chatbot_conversations.id'))
   ->select('chatbot_conversations.*')->selectSub(DB::table('chatbot_messages')->select('content')->whereColumn('conversation_id','chatbot_conversations.id')->orderByDesc('id')->limit(1),'snippet')
   ->selectSub(DB::table('chatbot_messages')->selectRaw('max(id)')->whereColumn('conversation_id','chatbot_conversations.id'),'last_id')
   ->orderByDesc('last_id')->paginate(12)->appends(['q'=>$search]);
  $messages=collect();
  if($thread){
   abort_unless(DB::table('chatbot_conversations')->where('id',$thread)->exists(),404);
   $messages=DB::table('chatbot_messages')->where('conversation_id',$thread)->orderBy('id')->get();
  }
  $training=$r->is('admin/chatbot/documents','admin/chatbot/history/*');
  $library=app(\App\Services\Chatbot\LibraryIndex::class);
  $sources=$training?$library->sources():[];
  return view('admin.bot',compact('sources','training','search','config','connected','documents','questions','count','threads','thread','messages'));
 }
 public function remove(int $thread){
  abort_unless(DB::table('chatbot_conversations')->where('id',$thread)->delete(),404);
  return redirect('/admin/chatbot/documents#history')->with('ok','Conversation removed.');
 }
 public static function localReply(string $question,?string $uuid,bool $local){
  $config=self::settings();
  $normalize=fn($s)=>trim(preg_replace('/[^\pL\pN\pM]+/u',' ',mb_strtolower($s)));
  $query=$normalize($question);
  $answer=null;$suggestions=[];
  foreach(Topic::whereKind('faqs')->wherePublished(true)->whereHas('pages',fn($q)=>$q->published())->orderBy('position')->orderBy('id')->get() as $faq){
   $text=$normalize($faq->name);
   if($text===$query&&$query!==''){$answer=$faq->answer;break;}
   if(mb_strlen($query)>=3&&str_contains($text,$query))$suggestions[$faq->name]=$faq->answer;
  }
  if(!$answer&&!$local)return null;
  if(!$answer&&count($suggestions)===1)$answer=reset($suggestions);
  if(!$answer&&$suggestions)$answer="Choose a question by typing it in full.\n• ".implode("\n• ",array_slice(array_keys($suggestions),0,5));
  $answer??=$config['fallback'];
  return DB::transaction(function()use($uuid,$question,$answer){
   $id=$uuid?DB::table('chatbot_conversations')->where('conversation_id',$uuid)->value('id'):null;
   if(!$id){
    $uuid=(string)Str::uuid();
    $id=DB::table('chatbot_conversations')->insertGetId(['conversation_id'=>$uuid,'created_at'=>now(),'updated_at'=>now()]);
   }
   foreach(['user'=>$question,'assistant'=>$answer] as $role=>$content)
    DB::table('chatbot_messages')->insert(['conversation_id'=>$id,'role'=>$role,'content'=>$content,'created_at'=>now()]);
   return ['response'=>$answer,'conversation_id'=>$uuid];
  });
 }
}
