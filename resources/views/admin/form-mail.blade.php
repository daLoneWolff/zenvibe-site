@extends('admin.shell')
@section('title','Form email')
@section('body')
<h1>Form email</h1>
<p>Sent means the SMTP server accepted the message. Check your provider for delivery or bounces. Fix SMTP before retrying failed mail.</p>
<p><a href="/admin/form-mail">All messages</a> · <a href="/admin/form-mail?failed=1">Failed messages</a></p>
<section class="panel" style="overflow:auto">
<table><thead><tr><th>Submission</th><th>Recipient</th><th>State</th><th>Attempts</th><th>Updated</th><th>Action</th></tr></thead>
<tbody>
@forelse($items as $row)
<tr>
<td><a href="{{ $row->source==='application'?'/admin/applications':'/admin/inbox/'.$row->record_id }}">{{ $row->source==='application'?'J':'E' }}-{{ $row->record_id }}</a></td>
<td>{{ ucfirst($row->audience) }}</td><td>{{ $row->state }}</td><td>{{ $row->attempts }}</td><td>{{ $row->updated_at }}</td>
<td>@if(in_array($row->state,['pending','failed'])||($row->state==='sending'&&$row->updated_at < now()->subMinutes(10)->toDateTimeString()))
<form method="post" action="/admin/form-mail/{{ $row->id }}/retry">@csrf<button class="btn">Retry</button></form>
@endif</td></tr>
@empty<tr><td colspan="6">No messages yet.</td></tr>@endforelse
</tbody></table>
</section>{{ $items->links() }}
@endsection
