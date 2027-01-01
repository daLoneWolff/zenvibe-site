@extends('admin.shell')
@section('title','Overview')
@section('body')
@php
$audience=App\Http\Traffic::overview();
$period=request()->integer('days')===30?30:7;
$days=collect(range($period-1,0))->map(fn($n)=>today()->subDays($n));
$views=DB::table('traffic')->where('day','>=',$days->first())->selectRaw('day, count(*) as hits')->groupBy('day')->pluck('hits','day');
$values=$days->map(fn($d)=>(int)($views[$d->toDateString()]??0));
$max=max(1,$values->max());
$line=$values->map(fn($n,$i)=>round($i*600/($period-1),2).','.round(182-$n*165/$max,2))->join(' ');
$apps=DB::table('job_applications')->count();
$sum=$total+$apps;
$end=round(($total-$demos)*100/max(1,$sum),2);
$end2=round($total*100/max(1,$sum),2);
@endphp
<div class="row"><div><h1>Website overview</h1><p>{{now()->format('l, j F Y')}} · Kathmandu</p></div><a class="primary" href="/admin/inbox">View inbox <img src="/cms/arrow-right.svg" alt=""></a></div>
<div class="stats dash">
@foreach([['Page views',$audience->views,'layout-dashboard','traffic','Today · '.$audience->visitors.' sessions'],['Enquiries',$total,'inbox','inbox',$new.' new requests'],['Demo requests',$demos,'monitor','inbox?kind=Demo','Included in enquiries'],['Applications',$apps,'briefcase-business','applications','Review applicants']] as [$label,$num,$icon,$path,$note])
<a class="panel stat" href="/admin/{{$path}}"><span><img src="/cms/{{$icon}}.svg" alt=""></span>{{$label}}<strong>{{number_format($num)}}</strong><small>{{$note}}</small></a>
@endforeach
</div>
<div class="columns">
<section class="panel"><div class="row"><h2>Website traffic</h2><select aria-label="Traffic period" style="max-width:140px" onchange="location.href='?days='+this.value"><option value="7">Last 7 days</option><option value="30" @selected($period===30)>Last 30 days</option></select></div>
<p>{{number_format($values->sum())}} page views · <a href="/admin/traffic">Traffic sources ↗</a></p>
<svg role="img" aria-label="Daily page views" viewBox="0 0 600 198" style="display:block;width:100%;height:193px;overflow:visible" preserveAspectRatio="none">
<defs><linearGradient id="fade" x2="0" y2="1"><stop stop-color="#2470f4" stop-opacity=".24"/><stop offset="1" stop-color="#2470f4" stop-opacity="0"/></linearGradient></defs>
@foreach([17,58,99,140,182] as $y)<path d="M0 {{$y}}H600" stroke="#8798bb" stroke-dasharray="4 4" opacity=".25"/>@endforeach
<polygon points="0,184 {{$line}} 600,184" fill="url(#fade)"/><polyline points="{{$line}}" stroke="#2468ef" stroke-width="3" fill="none" vector-effect="non-scaling-stroke"/>
@foreach($days as $i=>$d)<circle cx="{{$i*600/($period-1)}}" cy="{{182-$values[$i]*165/$max}}" r="4" fill="#2468ef"><title>{{$d->format('M j')}} · {{$values[$i]}}</title></circle>@endforeach
</svg>
<div class="row"><small>{{$days->first()->format('M j')}}</small><small>{{$days->get(intdiv($period,2))->format('M j')}}</small><small>{{$days->last()->format('M j')}}</small></div></section>
<section class="panel"><h2>Form submissions</h2>
<div class="donut" style="background:{{ $sum ? 'conic-gradient(#2468ef 0 '.$end.'%,#0eb397 '.$end.'% '.$end2.'%,#8860e9 '.$end2.'% 100%)' : 'var(--edge)' }}"><div><strong>{{$sum}}</strong><small>Total</small></div></div>
@foreach([['Contact enquiries',$total-$demos,'#2468ef','inbox?kind=Contact'],['Demo requests',$demos,'#0eb397','inbox?kind=Demo'],['Job applications',$apps,'#8860e9','applications']] as [$title,$n,$color,$href])
<a class="quick" href="/admin/{{$href}}"><i style="background:{{$color}};width:9px;height:9px;border-radius:50%"></i>{{$title}}<b>{{$n}}</b></a>
@endforeach
</section>
</div>
<div class="columns">
<section class="panel"><div class="row"><h2>Recent requests</h2><a href="/admin/inbox">View all →</a></div>
@forelse($latest as $lead)
<a class="quick" href="/admin/inbox/{{$lead->id}}">{{$lead->name}}<small>{{$lead->topic}}</small><b>{{$lead->status}}</b></a>
@empty<p>Your first contact or demo request will appear here.</p>@endforelse
</section>
<section class="panel"><h2>Quick actions</h2>
@foreach([['New article','collections/Blog/new','book-open'],['Upload an image','media','image'],['Edit a page','pages?section=Pages','files'],['Review email status','form-mail','mail']] as [$label,$path,$icon])
<a class="quick" href="/admin/{{$path}}"><img src="/cms/{{$icon}}.svg" alt="">{{$label}}</a>
@endforeach
</section></div>
@endsection
