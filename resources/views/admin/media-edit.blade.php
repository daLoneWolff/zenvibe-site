@extends('admin.shell')
@section('title','Image details')
@section('body')
<a href="/admin/media">← Media Library</a>
<h1>{{$media->title}}</h1><small style="display:block">{{$media->original?"Indexed":"Uploaded"}} · {{$media->created_at?->timezone("Asia/Kathmandu")->format("d M Y · H:i")??"Unknown"}} NPT</small>
<div class="columns"><div><section class="panel">
<img class="mediaLarge" src="{{$media->path}}" alt="{{$media->alt}}">
<div class="row"><small>{{$media->path}}</small><button type="button" data-copy="{{url($media->path)}}">Copy URL</button></div>
<form method="post">@csrf @method('PUT')
<label>Title<input name="title" required maxlength="180" value="{{old('title',$media->title)}}"></label>
<label>Alt text<input name="alt" maxlength="250" value="{{old('alt',$media->alt)}}"></label>
<label>Image caption<textarea name="caption" maxlength="1000">{{old('caption',$media->caption)}}</textarea></label>
<label>Description<textarea name="description" maxlength="4000">{{old('description',$media->description)}}</textarea></label>
<p>Leave blank to keep the original page descriptions.</p><button class="primary">Save details</button></form>
</section></div>
<section class="panel">
@if($media->original)
<h2>Replace website image</h2>
<p>Replaces this image wherever it appears within the selected scope. A page setting takes priority over the site default.</p>
<form method="post" action="/admin/media/{{$media->id}}/placement">@csrf
<label>Apply to<select name="scope"><option value="all">Entire website</option>@foreach($pages as $p)<option value="{{$p->id}}">/{{$p->path?:' (home)'}}</option>@endforeach</select></label>
<input type="hidden" name="target" required>
@include('admin.picker',['field'=>'target'])
<button disabled id="applyPlacement" class="primary">Apply image</button>
</form>
<h2 style="margin-top:26px">Active replacements</h2>
@forelse($links as $link)
<form class="row" method="post" action="/admin/media/{{$media->id}}/placement">@csrf
<input type="hidden" name="scope" value="{{$link->scope}}">
<div><b>{{$link->scope==='all'?'Entire website':($pages->firstWhere('id',$link->scope)?->label??'Removed page')}}</b><br>{{$items[$link->media_id]->title}}</div>
<button>Reset</button></form>
@empty<p>Original image in use.</p>@endforelse
@else
<h2>Using this image</h2><p>Choose it in a content editor, or open a site original in the library to replace it with this upload.</p>
@if($media->inUse())<span class="badge">In use · protected from deletion</span>
@else<form method="post" onsubmit="return confirm('Delete this upload permanently?')">@csrf @method('DELETE')<button>Delete upload</button></form>@endif
@endif</section></div>
@endsection
