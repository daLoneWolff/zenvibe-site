@extends('admin.shell')
@section('title','Job applications')
@section('body')
<div class="row"><h1>Job applications ({{ $items->total() }})</h1><a href="/admin/studio/jobs">Manage vacancies</a></div>
@forelse($items as $row)
<article class="panel" style="overflow-wrap:anywhere">
<small>#{{ $row->id }} · {{ $row->created_at }} · {{ $row->status }}</small>
<h2>{{ $row->fullname }} · {{ $row->position }}</h2>
<p><a href="mailto:{{ $row->email }}">{{ $row->email }}</a> · {{ $row->phone }}</p>
@if($row->portfolio)<a href="{{ $row->portfolio }}" target="_blank" rel="noopener noreferrer">{{ $row->portfolio }}</a>@endif
<p style="white-space:pre-wrap">{{ $row->note }}</p>
<form method="post" class="row" action="/admin/applications/{{ $row->id }}">
@csrf
@method('PATCH')
<a class="primary" href="/admin/applications/{{ $row->id }}/view" target="_blank" rel="noopener noreferrer">View CV ↗</a>
<a href="/admin/applications/{{ $row->id }}/cv">Download CV (PDF)</a>
<select aria-label="Status" name="status">
@foreach($states as $state)
<option @selected($state===$row->status)>{{ $state }}</option>
@endforeach
</select>
<button class="primary">Save status</button>
</form>
</article>
@empty
<p>No applications yet.</p>
@endforelse
<div class="row">
@if($items->previousPageUrl())<a href="{{ $items->previousPageUrl() }}">Previous</a>@endif
@if($items->nextPageUrl())<a href="{{ $items->nextPageUrl() }}">Next</a>@endif
</div>
@endsection
