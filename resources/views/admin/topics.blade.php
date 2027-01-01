@extends('admin.shell')
@section('title',$tags?'Blog tags':'FAQs')
@section('body')
<div class="desk"><div class="row"><h1>@yield('title')</h1><a href="{{$tags?'/blog/':'/faq/'}}" target="_blank">View website ↗</a></div>
<p>{{$tags?'Renaming a tag updates every assigned post. Only published tags used on articles appear in the blog filters.':'Publish a question on one or more pages. Published answers are also available to the chatbot.'}}</p>
<div class="columns">
<form class="panel" method="post">@csrf
<h2>{{$item->exists?'Edit':'Add'}} {{$tags?'tag':'question'}}</h2>
<label>{{$tags?'Tag name':'Question'}}<input name="name" value="{{old('name',$item->name)}}" maxlength="{{$tags?80:255}}" required></label>
@if(!$tags)<label>Answer<textarea name="answer" rows="6" required maxlength="8000">{{old('answer',$item->answer)}}</textarea></label>@endif
<label>Display order<input type="number" min="0" max="99999" name="position" required value="{{old('position',$item->position??$rows->count()+1)}}"></label>
<label class="tick"><input type="checkbox" name="published" value="1" @checked(old('name')?old('published'):$item->published)>Published</label>
<b>{{$tags?'Blog posts':'Show on pages'}}</b>
<div class="topicList">
@php($selected=old('name')?old('pages',[]):$item->pages->modelKeys())
@foreach($pages as $p)
<label><input name="pages[]" type="checkbox" value="{{$p->id}}" @checked(in_array($p->id,$selected))>{{$p->label}}</label>
@endforeach
</div>
<div class="row"><button class="primary">{{$item->exists?'Save changes':'Create'}}</button>@if($item->exists)<a href="{{$base}}">Cancel</a>@endif</div>
</form>
<section class="panel"><h2>All {{$tags?'tags':'questions'}} · {{$rows->count()}}</h2>
<input type="search" aria-label="Filter items" placeholder="Filter by name or page" oninput="this.parentElement.querySelectorAll('.studioItem').forEach(row=>row.hidden=!row.textContent.toLowerCase().includes(this.value.toLowerCase()))">
@foreach($rows as $record)
<form class="studioItem" action="{{$base}}/{{$record->id}}" method="post" onsubmit="return confirm('Remove from every assigned page?')">@csrf @method('DELETE')
<a href="{{$base}}/{{$record->id}}">{{$record->name}}<br><small>{{$record->published?'Published':'Draft'}} · {{$record->position}} · {{$record->pages->pluck('label')->join(', ')?:'Unassigned'}}</small></a>
<button class="quiet">Delete</button>
</form>
@endforeach</section>
</div></div>
@endsection
