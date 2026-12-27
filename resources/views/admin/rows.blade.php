@forelse($items as $lead)
<a class="record" href="/admin/inbox/{{$lead->id}}"><b>{{$lead->name}}</b><span>{{$lead->topic}}</span><span class="badge">{{$lead->status}}</span><small>{{$lead->created_at->format('d M, H:i')}}</small></a>
@empty
<div class="empty"><img src="/cms/inbox.svg" alt=""><h3>No requests here yet</h3><p>Matching contact and demo requests will appear here.</p></div>
@endforelse
