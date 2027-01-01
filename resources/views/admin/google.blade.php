@extends('admin.shell')
@section('title','Google reports')
@section('body')
<div class="row"><h1>Google reports</h1><a class="primary" href="/admin/studio/seo">Configure Google</a></div>
<p>Last 28 completed days · Top 25 results · Cached for 15 minutes</p>
@foreach(['GA4'=>['https://analytics.google.com/','Country, city & source','Sessions / Views'],'Search Console'=>['https://search.google.com/search-console','Search query','Clicks / Impressions / CTR / Position']] as $name=>$info)
<section class="panel">
<div class="trendTop"><h2>{{$name}}</h2><a href="{{$info[0]}}" rel="noopener" target="_blank">Open in Google ↗</a></div>
@if(!$configured)<p>Not connected. Set GOOGLE_SERVICE_ACCOUNT_FILE on the server and grant the service account read access.</p>
@elseif(isset($failures[$name]))<p>{{$failures[$name]}}</p>
@elseif(!isset($reports[$name]))<p>Add your property in SEO & Google.</p>
@else
<div class="trendTop"><strong>{{$info[1]}}</strong><small>{{$info[2]}}</small></div>
@forelse($reports[$name] as $row)<div class="rank"><span>{{$row[0]}}</span><b>{{implode(' / ',array_slice($row,1))}}</b></div>@empty<p>No data in this period.</p>@endforelse
@endif
</section>
@endforeach
@endsection
