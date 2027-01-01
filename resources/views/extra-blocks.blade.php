@foreach($blocks as $block)
<section class="wrap studioBlock">
@if($block['image'])<img src="{{$block['image']}}" loading="lazy" alt="{{$block['alt']}}">@endif
<div>
@if($block['title'])<h2>{{$block['title']}}</h2>@endif
@if($block['copy'])<div class="vz-rich">{!! \App\Rich::clean($block['copy']) !!}</div>@endif
@if($block['url'])<a class="btn" href="{{$block['url']}}">{{$block['label']}} →</a>@endif
</div>
</section>
@endforeach
