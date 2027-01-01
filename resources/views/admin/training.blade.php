@php
 $plan=collect($sources)->map(fn($s)=>[$s['kind'],$s['label']])->all();
 $files=collect($sources)->where('kind','folder');
 $cms=collect($sources)->where('kind','cms');
 $indexed=$documents->where('source_type','folder')->keyBy('file_name');
@endphp
<section class="trainHero">
<div><small>CHATBOT　/　KNOWLEDGE BASE</small><h1>Training data</h1>
<p>Refresh answers from your live pages and local documents.</p></div>
<div><button class="primary" id="indexAll" @disabled(!$connected)>Index all sources →</button>
<small>{{$connected?'Gemini key present':'Gemini key required for indexing'}}</small></div>
</section>
<div class="trainStats">
@foreach([['CMS sources',$cms->count(),'globe'],['Local files',$files->count(),'folder-open'],['Indexed documents',$documents->count(),'files'],['Conversations',$count,'messages-square']] as [$label,$n,$icon])
<div><img src="/cms/{{$icon}}.svg" alt=""><b>{{$n}}</b>{{$label}}</div>
@endforeach
</div>
<nav class="deskTabs"><a href="#sources">Training data</a><a href="#knowledge">Indexed documents</a><a href="#history">Chat records</a><a href="/admin/chatbot">Assistant settings ↗</a></nav>
<div id="trainingProgress" class="panel" hidden><div class="row"><b id="jobLabel"></b><button class="quiet" id="stopJob">Stop after current source</button></div><progress max="1" value="0"></progress></div>
<p id="botStatus" role="status"></p>
@if(!$connected)<div class="panel setupNote">Add GEMINI_API_KEY in the private .env file, clear the Laravel configuration cache and restart the server. FAQ replies and saved chat records work without an API key.</div>@endif
<div class="columns" id="sources">
<section class="panel">
<div class="trendTop"><h2>Local documents</h2><a href="/admin/chatbot/documents#sources">Refresh ↻</a></div>
<p>Drop PDF, DOCX, TXT or MD files into <code>storage/app/chatbot-docs/</code> and refresh.</p>
<form id="folderBot">
<label>Choose a file<select name="source" required><option value="">Select a local document</option>
@foreach($files as $key=>$file)<option value="{{$key}}">{{$file['name']}} · {{round($file['bytes']/1024,1)}} KB</option>@endforeach
</select></label>
<label>Document title<input name="title" maxlength="200" placeholder="Company Pricing (optional)"></label>
<button class="primary" @disabled(!$connected||!$files->count())>Index selected file</button>
</form>
</section>
<section class="panel">
<h2>Upload & index</h2>
<p>Select one file from your computer. Only extracted text and its index are retained.</p>
<form id="uploadBot" enctype="multipart/form-data">
<label>File from computer<input name="file" type="file" accept=".pdf,.docx,.txt,.md" required></label>
<label>Document title<input name="title" maxlength="200" placeholder="Optional title"></label>
<button class="primary" @disabled(!$connected)>Upload & index</button>
</form></section>
</div>
<p>Upload limit 10 MB, subject to PHP limits. Indexing sends source text to Gemini. Include only public information. Keep this page open until processing finishes.</p>
<section class="panel">
<div class="trendTop"><h2>Source queue</h2><button class="quiet" data-reindex @disabled(!$connected)>Index CMS only</button></div>
@forelse($files as $key=>$file)
<div class="studioItem"><div style="flex:1"><b>{{$file['name']}}</b><br><small>{{date('d M Y H:i',$file['modified'])}} · {{number_format($file['bytes']/1024,1)}} KB</small></div>
<span class="badge">{{!$indexed->has($file['name'])?'New':(strtotime($indexed[$file['name']]->updated_at)<$file['modified']?'Modified':'Indexed')}}</span></div>
@empty<p>No supported files found in the local folder.</p>@endforelse
<details><summary>Show {{$cms->count()}} CMS sources</summary><div class="pickList">
@foreach($cms as $key=>$source)<div class="studioItem"><span style="flex:1">{{$source['label']}}</span><button class="quiet" data-source="{{$key}}" @disabled(!$connected)>Index</button></div>@endforeach
</div></details>
</section>
<section class="panel" id="knowledge">
<div class="trendTop"><h2>Indexed documents</h2><span class="badge">{{number_format($documents->sum('chunks'))}} text chunks</span></div>
<p>Deleting an index leaves the source file or page in place. Index all will include it again.</p>
<input id="findDoc" type="search" placeholder="Search by title, filename or source" aria-label="Search indexed documents">
<div class="pickList">
@forelse($documents as $d)
<div class="studioItem"><div style="flex:1"><b>{{$d->title}}</b><br><small>{{strtoupper($d->source_type)}} · {{$d->file_name}} · {{$d->chunks}} chunks · {{$d->created_at}}</small></div><button data-remove-doc="{{$d->id}}" class="quiet">Delete</button></div>
@empty<p>No indexed documents yet.</p>@endforelse
</div>
</section>
<input id="trainToken" type="hidden" value="{{csrf_token()}}">
<script type="application/json" id="sourcePlan">@json($plan)</script>
