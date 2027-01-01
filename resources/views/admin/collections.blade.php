@extends('admin.shell')
@section('title',$module)
@section('body')
@php($base='/admin/collections/'.$module)
<div class="row"><h1>{{$module}} <small>　{{$items->total()}}</small></h1><a class="addEntry" href="{{$base}}/new">＋ Add new</a></div>
<div class="row"><p>Manage published records and their website previews.</p><a href="/{{$root}}/" target="_blank">View listing ↗</a></div>
<section class="panel">
<form class="row search"><input aria-label="Search by name" placeholder="Search by name" name="q" value="{{request('q')}}"><button>Search</button></form>
@forelse($items as $item)
<div class="record"><a href="{{$base}}/{{$item->id}}">{{$item->title}} <small>· {{$item->publication}}</small></a><span>{{$item->category?:($item->sample?'Sample':$module)}}</span>
@if($item->page)<a href="/admin/pages/{{$item->page_id}}">Page & SEO</a>@else<span class="badge">{{$item->sample?'Sample':'Published'}}</span>@endif
<div class="inlineActions">
@if($item->page)<a target="_blank" href="/{{$item->page->path}}/">View</a>@else<a href="/{{$root}}/" target="_blank">View</a>@endif
<a href="{{$base}}/{{$item->id}}">Edit</a>
<form action="{{$base}}/{{$item->id}}" method="post" onsubmit="return confirm('Permanently delete this record and its detail page?')">@csrf @method('DELETE')
<input type="hidden" name="version" value="{{$item->version}}"><input type="hidden" name="revision" value="{{$item->page?->revision}}"><button class="removeLink">Delete</button></form>
</div></div>
@empty<p>No records found.</p>@endforelse
<div class="row">@if($items->previousPageUrl())<a href="{{$items->previousPageUrl()}}">← Previous</a>@endif
@if($items->nextPageUrl())<a href="{{$items->nextPageUrl()}}">Next →</a>@endif</div>
</section>
@endsection
