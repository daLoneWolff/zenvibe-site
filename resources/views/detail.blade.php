<main id="content">
<div class="intro"><div class="wrap"><div class="crumb"><a href="/">Home</a><svg class="crumb-sep" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg><a href="/{{explode('/',$page->path)[0]}}/">{{$page->section}}</a><svg class="crumb-sep" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg><i class="crumb-current">{{$entry->title}}</i></div>
<h1>{{$entry->title}}</h1><p>{{$entry->summary}}</p></div></div>
<section><div class="wrap" style="max-width:880px;overflow-wrap:anywhere">
@if($entry->image)<img style="display:block;max-width:100%;max-height:480px;border-radius:20px;margin:0 auto 32px" alt="{{$entry->title}}" src="{{$entry->image}}">@endif
<div style="white-space:pre-line;line-height:1.85;font-size:1.12rem;margin-bottom:32px">{{$page->content[0]}}</div>
@if($page->section==='Solutions')<a href="/contact-us/?topic=demo#enquiry" class="btn">Request a demo</a>
@elseif($page->section!=='Blog')<a class="btn" href="/contact-us/#enquiry">Discuss a project</a>@endif
</div></section></main>
