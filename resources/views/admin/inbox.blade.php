@extends('admin.shell')
@section('title',request('kind')==='Demo'?'Demo requests':'Enquiries')
@section('body')
<h1>@yield('title')</h1><p>{{$items->total()}} matching requests</p><section class="panel">
<form class="row search">@if(request('kind'))<input type="hidden" name="kind" value="{{request('kind')}}">@endif
<input aria-label="Name or email" name="q" placeholder="Name or email" value="{{request('q')}}">
<select name="status" aria-label="Status"><option value="">All statuses</option>@foreach(App\Models\Enquiry::STATES as $status)<option @selected(request('status')===$status)>{{$status}}</option>@endforeach</select>
<button>Search</button></form>
@include('admin.rows')
<div class="row">@if($items->previousPageUrl())<a href="{{$items->previousPageUrl()}}">← Previous</a>@endif @if($items->nextPageUrl())<a href="{{$items->nextPageUrl()}}">Next →</a>@endif</div></section>
@endsection
