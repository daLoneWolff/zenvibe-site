@extends('admin.shell')
@section('title',request('section','SEO checker'))
@section('body')
<div class="row"><h1>@yield('title')</h1><a href="/admin/homepage">Homepage sections</a><a class="primary" href="/admin/pages/new">＋ Add page</a></div><p>Open a page to edit its text and search appearance. Scores reflect seven internal checks.</p>
<section class="panel">
<form class="row search" method="get">
@if(request('section'))<input type="hidden" name="section" value="{{request('section')}}">@endif
<input name="q" placeholder="Find a page" aria-label="Find a page" value="{{request('q')}}"><button>Search</button></form>
@forelse($pages as $page)
<a class="record" href="/admin/pages/{{$page->id}}"><b>{{$page->label}} {{$page->visible?'':'· Draft'}}</b><span>/{{$page->path}}</span><span class="badge">SEO {{round(array_sum($page->checks())*100/7)}}%</span><small>Edit →</small></a>
@empty<p>No matching pages.</p>@endforelse
<div class="row">@if($pages->previousPageUrl())<a href="{{$pages->previousPageUrl()}}">← Previous</a>@endif @if($pages->nextPageUrl())<a href="{{$pages->nextPageUrl()}}">Next →</a>@endif</div></section>
@endsection
