@php
$jobs=App\Models\Studio::items('jobs');
$internal=$jobs->filter(fn($job)=>empty($job->data['apply_url']));
$selected=$internal->firstWhere('id',request()->integer('apply'));
@endphp
<div data-vz7="jobs"><div class="skin light"><div class="vzmain">
@if(!$selected)
<div id="careers">
<section id="openings" class="career-wrap">
<div class="heading"><div><div class="tiny">Careers at Vibezen</div><h1>All vacancies <span id="count">{{ $jobs->count() }}</span></h1></div></div>
@if(request()->has('apply'))<p role="status">This application is unavailable. See the current openings below.</p>@endif
<div id="roles">
@forelse($jobs as $job)
@php($d=$job->data)
<article class="job">
<div class="jobrow">
<span class="symbol"><svg viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="3"/><path d="M8 7V4h8v3M2 12q10 5 20 0M12 13v3"/></svg></span>
<div><h3>{{ $d['name'] }}</h3>@include('vz7.meta')</div>
<button class="toggle" aria-expanded="false" aria-controls="details-{{ $job->id }}">View details +</button>
<a class="action" href="{{ ($d['apply_url']??null) ?: '/careers/?apply='.$job->id }}">Apply now <span>↗</span></a>
</div>
<div class="details" id="details-{{ $job->id }}" hidden>
<p>{{ $d['description']??'' }}</p>
@if(!empty($d['responsibilities']))<h4>What you’ll do</h4><p>{{ $d['responsibilities'] }}</p>@endif
@if(!empty($d['requirements']))<h4>What to bring</h4><p>{{ $d['requirements'] }}</p>@endif
</div></article>
@empty
<p>No vacancies are open right now. <a class="back" href="mailto:{{ $prefs['email'] }}">Email your portfolio</a></p>
@endforelse
</div></section>
<section class="career-wrap steps"><div class="tiny">Hiring process</div><h2>What happens next?</h2>
<div class="stages"><div><b>01</b><h3>Application review</h3><p>We look at your CV and the work you’ve shared for the role.</p></div><div><b>02</b><h3>Team conversation</h3><p>Walk us through a project you know well and ask about the team’s day-to-day work.</p></div><div><b>03</b><h3>Decision</h3><p>We share the outcome by email and discuss a start date if we make an offer.</p></div></div></section>
</div>
@else
@php($d=$selected->data)
<div id="apply"><div class="career-wrap">
<a href="/careers/" class="back">← All positions</a>
<div class="applygrid"><aside><div class="tiny">Job application</div><h1 id="jobtitle">{{ $d['name'] }}</h1>
@include('vz7.meta')
<p id="description">{{ $d['description']??'' }}</p>
<div class="asidebox"><h3>Before you start</h3><p>Have your PDF résumé ready. You can also include a portfolio, GitHub or LinkedIn link.</p></div></aside>
<div class="formbox"><form id="candidate" action="/careers/applications" method="post" enctype="multipart/form-data">
@csrf
<div class="progress"><span class="current">01 &nbsp; Your details</span><i></i><span>02 &nbsp; Review</span></div>
<h2>Apply for this role</h2><p>Fields marked * are required. Review your details before submitting them to Vibezen.</p>
<div class="fields">
<label class="wide">Position *<select id="position" name="position" required>
@foreach($internal as $option)
<option data-description="{{ $option->data['description']??'' }}" data-meta="{{ implode(' · ',array_filter([$option->data['department']??null,$option->data['location']??null,$option->data['work_mode']??null,$option->data['employment']??null])) }}" value="{{ $option->id }}" @selected($selected->id===$option->id)>{{ $option->data['name'] }}</option>
@endforeach
</select></label>
<label class="wide">Full name *<input id="fullname" name="fullname" autocomplete="name" required maxlength="100" pattern=".*\S.*" placeholder="Your full name"></label>
<label>Email address *<input id="email" name="email" type="email" autocomplete="email" required maxlength="180" placeholder="you@example.com"></label>
<label>Phone number *<input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="+977 98XXXXXXXX" maxlength="25"></label>
<label class="wide">Portfolio or profile link<input id="portfolio" name="portfolio" type="url" maxlength="500" placeholder="https://" pattern="https?://.+" title="Enter a full http or https URL"></label>
<label class="wide">CV or résumé *<span class="upload"><svg viewBox="0 0 24 24"><path d="M12 16V3m-6 6 6-6 6 6M3 15v5h18v-5"/></svg><strong id="filelabel">Choose a PDF</strong><small>PDF only · Up to 5 MB</small><input id="resume" name="resume" type="file" required accept=".pdf,application/pdf"></span></label>
<label class="wide">Why this role?<textarea id="note" name="note" rows="4" maxlength="1200" placeholder="Tell us about a relevant project or what you’d like to work on."></textarea></label>
</div>
<p class="error" role="alert"></p>
<button class="action" type="submit">Review application <span>→</span></button></form>
<section id="review" hidden><div class="progress"><span>✓ &nbsp; Your details</span><i></i><span class="current">02 &nbsp; Review</span></div><h2>Review your application</h2><dl></dl><p>Submitting shares your contact details, message and CV with Vibezen Technology for recruitment.</p>
<div class="reviewbuttons"><button id="edit" type="button">← Edit details</button><button class="action" id="send" type="button">Submit application →</button></div>
<p id="status" role="status"></p></section>
<div class="done" hidden role="status"><h2>Application received</h2><p>Thank you for applying for {{ $d['name'] }}. Your application has been saved.</p><a class="back" href="/careers/">See all vacancies</a></div>
</div></div></div></div>
@endif
</div></div></div>
