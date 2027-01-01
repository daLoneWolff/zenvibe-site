@extends('admin.shell')
@section('title',$training?'Training & chats':'Chatbot')
@section('body')
<div class="desk">
@if(!$training)
<div class="row"><h1>Chatbot</h1><a class="quiet" href="/admin/faqs">Manage FAQs →</a></div>
<div class="botHero">
<div><small>PUBLIC ASSISTANT</small><h2>{{$config['name']}}</h2>
<span class="botState">{{$config['mode']==='off'?'Offline':($config['mode']==='faq'||!$connected?'FAQ replies':'FAQ + Gemini')}}</span></div>
<div><b>{{$questions->count()}}</b>FAQs</div><div><b>{{$documents->count()}}</b>Documents</div><div><b>{{$count}}</b>Chats</div>
</div>
<nav class="deskTabs"><a href="#setup">Appearance</a><a href="/admin/chatbot/documents">Knowledge base</a><a href="/admin/chatbot/documents#history">Conversations</a></nav>
<div class="columns" id="setup">
<form action="/admin/chatbot/settings" method="post" class="panel">@csrf
<h2>Assistant settings</h2>
<label>Response mode<select name="mode">@foreach(['auto'=>'Automatic · FAQ + Gemini','faq'=>'FAQ only · local answers','off'=>'Off · hide widget'] as $value=>$caption)<option value="{{$value}}" @selected(old('mode',$config['mode'])===$value)>{{$caption}}</option>@endforeach</select></label>
<label>Display name<input name="name" required maxlength="42" value="{{old('name',$config['name'])}}"></label>
<label>Welcome message<textarea name="welcome" required rows="3" maxlength="600">{{old('welcome',$config['welcome'])}}</textarea></label>
<label>Quick questions · one per line, up to eight<textarea name="starters" rows="5" maxlength="900">{{old('starters',$config['starters'])}}</textarea></label>
<label>Unmatched question in FAQ mode<textarea name="fallback" required rows="3" maxlength="600">{{old('fallback',$config['fallback'])}}</textarea></label>
<div class="row"><button class="primary">Save changes</button><a href="/admin/studio/brand">Change logo ↗</a></div>
</form>
<div>
<section class="panel">
<h2>Test published replies</h2><p>Tests appear in conversation history. Automatic mode can use your Gemini quota.</p>
<div class="thread" id="trial" role="log"><div>{{$config['welcome']}}</div></div>
<form id="askBot" class="askBot"><input name="question" required maxlength="1500" placeholder="Ask a question…" aria-label="Test question"><button class="primary">Send</button></form>
<details><summary>Try an existing FAQ</summary><div class="pickList">@foreach($questions as $q)<button type="button" class="tryQuestion">{{$q->name}}</button>@endforeach</div></details>
</section>
<section class="panel"><h2>Gemini</h2>
<p>{{$connected?'API key present · connection not verified':'No API key · local FAQ replies available'}}</p>
<p>Set GEMINI_API_KEY in the server’s .env file to enable AI. Run php artisan config:clear and restart Laravel.</p>
<p>FAQ replies use published questions on assigned pages. Exact questions work in both modes. Local mode also matches a phrase in a question.</p>
</section>
</div>
</div>
@else
@include('admin.training')
<section class="panel" id="history">
<div class="trendTop"><h2>Chat records</h2><a href="/admin/chatbot/documents#history">All conversations</a></div>
<form class="askBot" method="get" action="/admin/chatbot/documents#history"><input type="search" name="q" value="{{$search}}" maxlength="120" placeholder="Search visitor messages and replies" aria-label="Search chat records"><button class="quiet">Search</button></form>
<div class="historyGrid">
<div>
@forelse($threads as $chat)
<a class="chatLine" @if($thread===$chat->id) aria-current="true" @endif href="/admin/chatbot/documents?thread={{$chat->id}}&amp;page={{$threads->currentPage()}}&amp;q={{rawurlencode($search)}}#history"><small>#{{$chat->id}} · {{$chat->created_at}}</small><br>{{Str::limit($chat->snippet,74)}}</a>
@empty<p>No conversations yet.</p>@endforelse
<div class="row">@if($threads->previousPageUrl())<a href="{{$threads->previousPageUrl()}}#history">Previous</a>@endif @if($threads->nextPageUrl())<a href="{{$threads->nextPageUrl()}}#history">Next</a>@endif</div>
</div>
<div>
@if($thread)
<form class="row" action="/admin/chatbot/history/{{$thread}}" method="post" onsubmit="return confirm('Permanently delete this conversation and all its messages?')">@csrf @method('DELETE')
<b>Conversation #{{$thread}}</b><button class="quiet">Delete conversation</button></form>
<div class="thread">
@foreach($messages as $message)<div class="{{$message->role==='user'?'visitor':''}}"><small>{{$message->role==='user'?'Visitor':'Assistant'}} · {{$message->created_at}}</small><br>{{$message->content}}</div>@endforeach
</div>
@else<p>Select a conversation to read the messages.</p>@endif
</div></div>
</section>
@endif
</div>
<script src="/cms/{{$training?'training':'bot'}}.js?v=060" defer></script>
@endsection
