@php($d=$linked?->details??[])
<section class="wrap vz-rich" style="padding:38px 0;max-width:950px;overflow-wrap:anywhere">
@if(!empty($d['project_logo']))<img style="max-height:88px;width:auto" src="{{$d['project_logo']}}" alt="{{$d['client']??$page->label}}">@endif
@foreach(['client'=>'Client','technology'=>'Technology','build_date'=>'Build date'] as $key=>$name)
@if(!empty($d[$key]))<p><b>{{$name}}</b> · {{$d[$key]}}</p>@endif
@endforeach
{!! App\Rich::clean($page->rich_body) !!}
@if(!empty($d['project_url']))<a class="btn" rel="noopener noreferrer" target="_blank" href="{{$d['project_url']}}">Visit project ↗</a>@endif
</section>
