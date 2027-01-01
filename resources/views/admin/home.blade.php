@extends('admin.shell')
@section('title','Overview')
@section('body')
<div class="row"><div><h1>Website overview</h1><p>{{now()->format('l, d F Y')}} · Kathmandu</p></div><a class="primary" href="/admin/inbox">View inbox <img src="/cms/arrow-right.svg" alt=""></a></div>
<div class="stats">
@foreach([['Published pages',$stats->sum(),'files','pages'],['Total enquiries',$total,'mail','inbox'],['Demo requests',$demos,'monitor','inbox?kind=Demo'],['New requests',$new,'inbox','inbox?status=New']] as [$label,$num,$icon,$path])
<a class="panel stat" href="/admin/{{$path}}"><span><img src="/cms/{{$icon}}.svg" alt=""></span><strong>{{$num}}</strong>{{$label}}</a>
@endforeach
</div>
<div class="columns">
<section class="panel"><div class="row"><h2>Enquiry activity</h2><span class="badge">Last 7 days</span></div>
<div class="chart">
@foreach($week as $day)
@php($value=$counts[$day->toDateString()]??0)
<div><b>{{$value}}</b><i style="height:{{max(1, round(78*$value/max(1,$counts->max())))}}%"></i><small>{{$day->format('D')}}</small></div>
@endforeach
</div></section>
<section class="panel"><h2>Manage content</h2>
@foreach(['Services','Solutions','Projects','Blog','Clients','Reviews'] as $key)
<a class="quick" href="/admin/collections/{{$key}}"><img src="/cms/{{['Services'=>'wrench','Solutions'=>'blocks','Projects'=>'folder-open','Blog'=>'book-open','Clients'=>'users','Reviews'=>'messages-square'][$key]}}.svg" alt="">{{$key}}<b>{{$totals[$key]??0}}</b><img src="/cms/arrow-right.svg" alt=""></a>
@endforeach
<a class="quick" href="/admin/media"><img src="/cms/image.svg" alt="">Media Library<b>{{$images}}</b><img src="/cms/arrow-right.svg" alt=""></a>
</section></div>
<section class="panel"><div class="row"><h2>Recent requests</h2><a href="/admin/inbox">View all →</a></div>
@include('admin.rows',['items'=>$latest])
</section>
@endsection
