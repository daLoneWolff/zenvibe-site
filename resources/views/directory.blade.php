<!--studio-start--><section class="wrap studioDirectory">
@foreach($people as $person)
@php($d=$person->data)
<article>
@if($kind==='team')
@if(!empty($d['photo']))<img class="portrait" loading="lazy" src="{{$d['photo']}}" alt="{{$d['name']}}">@endif
<h2>{{$d['name']}}</h2><strong>{{$d['role']}}</strong>
<p>{{$d['bio']}}</p>
<div class="profileLinks">
@foreach(App\Models\Studio::pairs($d['profiles']) as [$network,$url])
<a href="{{$url}}" target="_blank" rel="noopener noreferrer">{{$network}} ↗</a>
@endforeach
</div>
@else
<small>{{$d['location']}} · {{$d['employment']}}</small>
<h2>{{$d['name']}}</h2>
<p>{{$d['description']}}</p>
<a class="btn" href="{{$d['apply_url']}}">Apply now ↗</a>
@endif
</article>
@endforeach
</section><!--studio-end-->
