@extends('layouts.public')
@section('content')
@php
$picked=request()->integer('product');
if(!$picked && is_string(request('topic'))){
 $picked=$solutions->first(fn($entry)=>$entry->page?->path==='our-solutions/'.request('topic'))?->id??0;
}
@endphp
<link rel="stylesheet" href="/vz-forms/demo.css">
<section class="demo24" id="request"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a><span aria-hidden="true">›</span><span class="crumb-current" aria-current="page">Request a demo</span></nav><div class="demoGrid"><div><div class="overline">Vibezen Technology</div><h1>Request a <span>demo</span></h1><p>{{ $page->content[1]??'Choose a product and request a walkthrough.' }}</p>
@foreach($solutions as $solution)
<button type="button" class="pickDemo" data-topic="{{ mb_substr($solution->title,0,100) }}" aria-pressed="false">
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="4"/><path d="M7 8h10M7 12h10M7 16h5"/></svg>
<strong>{{ $solution->title }}</strong><i aria-hidden="true"></i></button>
@endforeach
</div><form class="walkForm"><h2>Your details</h2>
<label>Full name *<input name="person" required autocomplete="name" maxlength="120" placeholder="Your full name"></label>
<label class="half">Work email *<input name="email" type="email" required autocomplete="email" maxlength="200" placeholder="you@company.com"></label>
<label class="half">Phone (optional)<input name="phone" type="tel" autocomplete="tel" maxlength="40" placeholder="Phone number"></label>
<label>What would you like to see?<select name="topic" data-vz-select-init="true"><option value="demo">Help me choose</option>
@foreach($solutions->concat($services) as $option)
<option value="{{mb_substr($option->title,0,100)}}" @selected((string)$picked===(string)$option->id)>{{$option->title}}</option>
@endforeach
</select></label>
<label>Message (optional)<textarea name="message" rows="3" maxlength="4000" placeholder="What would you like to do with the software?"></textarea></label>
<button type="submit" class="btn">Request a demo <span aria-hidden="true">→</span></button>
<small>See our <a href="/privacy-policy/">Privacy Policy</a>.</small></form></div></section>
<script defer src="/vz-forms/demo.js"></script>
@endsection
