@extends('layouts.public')

@section('content')
<div class="svc-page">
  <div class="intro svc-hero">
    <div class="vz-wrap">
      <div class="crumb"><a href="/">Home</a><svg class="crumb-sep" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg><i class="crumb-current">Services</i></div>
      <span hidden aria-hidden="true">IT services in Nepal</span>
      <h1 class="type-title" id="page-title"><i class="svc-h1-text">IT services we provide</i></h1>
      <p class="lead type-lead">Choose the right support for your website, software, infrastructure or marketing.</p>
    </div>
  </div>

  <section class="svc-section bg-white">
    <div class="vz-wrap">
      <div id="filters" class="svc-filter">
        <button aria-pressed="true" data-filter="0">All services</button>
        <button aria-pressed="false" data-filter="1">Development</button>
        <button aria-pressed="false" data-filter="2">Hosting</button>
        <button aria-pressed="false" data-filter="3">Marketing</button>
        <button aria-pressed="false" data-filter="4">Design</button>
      </div>
      <div class="grid svc-cards cols-3">
        <a class="tile svc-card" data-cat="1" href="/services/website-development/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18v16H3zM3 9h18M6 6.5h.2M9 6.5h.2M9 12l-2 2 2 2m6-4 2 2-2 2"/></svg>
          <h3>Website design &amp; development</h3>
          <p>Business websites, online stores and landing pages.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="1" href="/services/mobile-app-development/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h8q3 0 3 3v14q0 3-3 3H8q-3 0-3-3V5q0-3 3-3M10 5h4m-3 14h2"/></svg>
          <h3>Mobile app development</h3>
          <p>Android and iOS apps for customers and staff.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="1" href="/services/custom-software/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l10 5-10 5L2 7zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
          <h3>Custom software development</h3>
          <p>CRM, ERP and SaaS platforms built for your workflow.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="2" href="/services/web-hosting/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19a5 5 0 0 1-1-10 7 7 0 0 1 13 1 4.6 4.6 0 0 1-1 9H7M12 17v-7m-3 3 3-3 3 3"/></svg>
          <h3>Web hosting</h3>
          <p>Hosting setup, website migration and ongoing care.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="3" href="/services/google-ads/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
          <h3>Google Ads</h3>
          <p>Reach people searching for your products or services.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="3" href="/services/meta-ads/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
          <h3>Meta Ads</h3>
          <p>Facebook and Instagram campaigns for your audience.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="4" href="/services/product-branding/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 12l10 10 10-10zM7 12l5-5 5 5-5 5z"/></svg>
          <h3>Product branding</h3>
          <p>Logos, packaging and a consistent visual identity.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="4" href="/services/ui-ux-design/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 12l10 10 10-10zM7 12l5-5 5 5-5 5z"/></svg>
          <h3>UI/UX design</h3>
          <p>User flows and interactive prototypes for digital products.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="3" href="/services/seo/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18v16H3zM3 9h18M6 6.5h.2M9 6.5h.2M9 12l-2 2 2 2m6-4 2 2-2 2"/></svg>
          <h3>Search engine optimization</h3>
          <p>Technical SEO, local visibility and content planning.</p>
          <b>Explore service</b>
        </a>
        <a class="tile svc-card" data-cat="3" href="/services/digital-marketing/">
          <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
          <h3>Digital marketing</h3>
          <p>Plan campaigns across search, social media and organic channels.</p>
          <b>Explore service</b>
        </a>
      </div>
    </div>
  </section>
</div>
@endsection
