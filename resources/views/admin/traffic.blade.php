@extends('admin.shell')
@section('title','Visitor reports')
@section('body')
<a href="/admin/google">Search queries, locations and Google reports →</a>
<div class="row"><h1>Visitor reports</h1>
@foreach([1,7,30,90] as $range)<a class="{{$range===$days?'primary':'quiet'}}" href="?days={{$range}}">{{$range===1?'Today':$range.' days'}}</a>@endforeach
</div>
<div class="trafficHead"><span><b>{{number_format($stats->visitors)}}</b>Visitor sessions</span><span><b>{{number_format($stats->views)}}</b>Page views</span><span><b>{{round($stats->views/max(1,$stats->visitors),2)}}</b>Views per session</span></div>
<section class="panel"><div class="trendTop"><h2>Page views</h2><small>Daily peak · {{$trend->max()}}</small></div>
<div class="trend">@foreach($trend as $day=>$hits)<span title="{{$day}} · {{$hits}} views" style="height:{{max(1,100*$hits/max(1,$trend->max()))}}%"></span>@endforeach</div>
<div class="trendTop"><small>{{$trend->keys()->first()}}</small><small>{{$trend->keys()->last()}}</small></div></section>
<div class="columns">
@foreach($ranks as $heading=>$rows)
<section class="panel"><div class="trendTop"><h2>{{$heading}}</h2><small>Sessions / Views</small></div>
@forelse($rows as $row)<div class="rank"><span>{{$row->item??'Unknown'}}</span><strong>{{$row->people}} / {{$row->hits}}</strong></div>@empty<p>No public visits recorded.</p>@endforelse
</section>
@endforeach
</div>
<p>Sessions estimate visitors. One person can have several sessions. Admin visits and identified bots are excluded. Source uses campaign tags or referring domains. Countries require a trusted proxy. Dates use Nepal time.</p>
@endsection
