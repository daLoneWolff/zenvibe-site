@extends('admin.shell')
@section('title',request('section','SEO checker'))
@section('body')
<h1>@yield('title')</h1><p>Open a page to edit its text and search appearance. Scores reflect seven internal checks.</p>
<section class="panel">
<form class="row search" method="get">
@if(request('section'))<input type="hidden" name="section" value="{{request('section')}}">@endif
<input name="q" placeholder="Find a page" aria-label="Find a page" value="{{request('q')}}"><button>Search</button></form>
@forelse($pages as $page)
<a class="record" href="/admin/pages/{{$page->id}}"><b>{{$page->label}}</b><span>/{{$page->path}}</span><span class="badge">SEO {{round(array_sum($page->checks())*100/7)}}%</span><small>Edit →</small></a>
@empty<p>No matching pages.</p>@endforelse
</section>
@endsection
