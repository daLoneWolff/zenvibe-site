@extends('admin.shell')
@section('title','Request')
@section('body')
<a href="/admin/inbox">← Inbox</a><h1>{{$item->name}}</h1><p>{{$item->created_at}} · {{$item->kind}}</p>
<div class="columns"><section class="panel"><h2>{{$item->topic}}</h2><a href="mailto:{{$item->email}}">{{$item->email}}</a><p>{{$item->phone}}</p><div style="white-space:pre-wrap">{{$item->message}}</div></section>
<form class="panel" method="post">@csrf @method('PUT')<h2>Follow-up</h2><label>Status<select name="status">@foreach(App\Models\Enquiry::STATES as $status)<option @selected($item->status===$status)>{{$status}}</option>@endforeach</select></label>
<label>Private notes<textarea rows="6" name="notes">{{$item->notes}}</textarea></label><button class="primary">Update request</button></form></div>
@endsection
