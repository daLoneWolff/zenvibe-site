@props(['page' => null, 'services' => collect(), 'solutions' => collect()])
@php
  $k = trim($page?->path ?? '', '/');
  $current = explode('/', $k)[0];
  $isHome = $k === '';
  $company = [
    'about-us' => 'About us',
    'our-clients' => 'Our clients',
    'testimonials' => 'Testimonials',
    'careers' => 'Careers',
    'faq' => 'FAQ',
    'contact-us' => 'Contact us',
    'our-team' => 'Our team',
  ];
  $demoHref = str_starts_with($k, 'our-solutions/') ? '#request' : '/contact-us/?topic=demo#enquiry';
  $navMobile = [
    '' => 'Home',
    'services' => 'Services',
    'our-solutions' => 'Our Solutions',
    'projects' => 'Projects',
    'blog' => 'Blog',
  ];
@endphp
<a class="skip-link" href="#content">Skip to content</a>
<header class="vz-header {{ $isHome ? 'is-home is-top' : 'is-compact' }}" data-vz-header>
  <div class="header-overlay" aria-hidden="true"></div>
  <div class="header-wrap">
    <div class="header-pill">
      <a class="brand vz-brand" href="/" aria-label="Vibezen Technology, back to top">
        <span class="vz-wordmark-lockup">
          @if(!empty(App\Models\Studio::options()['header_logo']))
          <img class="vz-wordmark" src="{{ App\Models\Studio::options()['header_logo'] }}" width="164" height="42" alt="Vibezen">
          @elseif(is_file(public_path('assets/vibezen-wordmark-compact.svg')))
          <img class="vz-wordmark" src="/assets/vibezen-wordmark-compact.svg?v={{ filemtime(public_path('assets/vibezen-wordmark-compact.svg')) }}" width="164" height="42" alt="Vibezen">
          @else
          <img class="vz-wordmark" src="/assets/vibezen-wordmark.svg" width="164" height="42" alt="Vibezen">
          @endif
          <span class="vz-wordmark-sub" aria-hidden="true">TECHNOLOGY</span>
        </span>
      </a>

      <nav id="nav" class="nav-desktop" aria-label="Main">
        <a class="nav-link text-link {{ $isHome ? 'is-active' : '' }}" href="/">Home</a>
        <div class="branch">
          <button type="button" class="trigger nav-link text-link {{ $current === 'services' ? 'is-active' : '' }}" data-href="/services/" aria-controls="mega-services" aria-expanded="false">Services</button>
          <div class="fly" id="mega-services" hidden>
            <div class="vzChooser serviceChoose">
              <button type="button" class="vzPick tone0" id="tab0" aria-controls="group0" aria-expanded="true">
                <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18v16H3zM3 9h18M6 6.5h.2M9 6.5h.2M9 12l-2 2 2 2m6-4 2 2-2 2"/></svg>
                <span>Development<small>Web, apps &amp; software</small></span>
              </button>
              <div class="vzInfo tone0" id="group0" role="region" aria-labelledby="tab0">
                <div class="svcHead">Development</div>
                <div class="svcList">
                  <a class="entry" href="/services/website-development/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h18v16H3zM3 9h18M6 6.5h.2M9 6.5h.2M9 12l-2 2 2 2m6-4 2 2-2 2"/></svg>
                    <span><strong>Website design &amp; development</strong><small>Business websites, online stores and landing pages.</small></span>
                  </a>
                  <a class="entry" href="/services/mobile-app-development/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2h8q3 0 3 3v14q0 3-3 3H8q-3 0-3-3V5q0-3 3-3M10 5h4m-3 14h2"/></svg>
                    <span><strong>Mobile app development</strong><small>Android and iOS apps for customers and staff.</small></span>
                  </a>
                  <a class="entry" href="/services/custom-software/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l10 5-10 5L2 7zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                    <span><strong>Custom software development</strong><small>CRM, ERP and SaaS platforms built for your workflow.</small></span>
                  </a>
                </div>
              </div>

              <button type="button" class="vzPick tone1" id="tab1" aria-controls="group1" aria-expanded="false">
                <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 12l10 10 10-10zM7 12l5-5 5 5-5 5z"/></svg>
                <span>Design &amp; branding<small>Interfaces &amp; brand identity</small></span>
              </button>
              <div class="vzInfo tone1" id="group1" role="region" aria-labelledby="tab1" hidden>
                <div class="svcHead">Design &amp; branding</div>
                <div class="svcList">
                  <a class="entry" href="/services/ui-ux-design/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4l6 16 2-7 7-2zM14 14l7 7"/></svg>
                    <span><strong>UI/UX design</strong><small>User flows and interactive prototypes for digital products.</small></span>
                  </a>
                  <a class="entry" href="/services/product-branding/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 12l10 10 10-10zM7 12l5-5 5 5-5 5z"/></svg>
                    <span><strong>Product branding</strong><small>Logos, packaging and a consistent visual identity.</small></span>
                  </a>
                </div>
              </div>

              <button type="button" class="vzPick tone2" id="tab2" aria-controls="group2" aria-expanded="false">
                <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
                <span>Digital marketing<small>Ads, search &amp; campaigns</small></span>
              </button>
              <div class="vzInfo tone2" id="group2" role="region" aria-labelledby="tab2" hidden>
                <div class="svcHead">Digital marketing</div>
                <div class="svcList">
                  <a class="entry" href="/services/digital-marketing/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
                    <span><strong>Digital marketing</strong><small>Plan campaigns across search, social media and organic channels.</small></span>
                  </a>
                  <a class="entry" href="/services/google-ads/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 20V4m0 16h18M7 16v-3m5 3v-5m5 5V9M6 9l5-4 4 1 5-4"/></svg>
                    <span><strong>Google Ads</strong><small>Reach people searching for your products or services.</small></span>
                  </a>
                  <a class="entry" href="/services/meta-ads/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l14-6v14L3 14zM6 15l2 5h3l-2-5M20 9q3 3 0 6"/></svg>
                    <span><strong>Meta Ads</strong><small>Facebook and Instagram campaigns for your audience.</small></span>
                  </a>
                  <a class="entry" href="/services/seo/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3a7 7 0 1 0 .01 0M15 15l6 6"/></svg>
                    <span><strong>Search engine optimization</strong><small>Technical SEO, local visibility and content planning.</small></span>
                  </a>
                </div>
              </div>

              <button type="button" class="vzPick tone3" id="tab3" aria-controls="group3" aria-expanded="false">
                <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19a5 5 0 0 1-1-10 7 7 0 0 1 13 1 4.6 4.6 0 0 1-1 9H7M12 17v-7m-3 3 3-3 3 3"/></svg>
                <span>Hosting<small>Cloud &amp; server care</small></span>
              </button>
              <div class="vzInfo tone3" id="group3" role="region" aria-labelledby="tab3" hidden>
                <div class="svcHead">Hosting</div>
                <div class="svcList">
                  <a class="entry" href="/services/web-hosting/">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19a5 5 0 0 1-1-10 7 7 0 0 1 13 1 4.6 4.6 0 0 1-1 9H7M12 17v-7m-3 3 3-3 3 3"/></svg>
                    <span><strong>Web hosting</strong><small>Hosting setup, website migration and ongoing care.</small></span>
                  </a>
                  <a class="entry" href="/services/web-hosting/#explore">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l10 5-10 5L2 7zM2 12l10 5 10-5M2 17l10 5 10-5"/></svg>
                    <span><strong>Hosting packages</strong><small>Compare Starter, Business and Cloud plans.</small></span>
                  </a>
                  <a class="entry" href="/services/web-hosting/#servers">
                    <svg aria-hidden="true" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 19a5 5 0 0 1-1-10 7 7 0 0 1 13 1 4.6 4.6 0 0 1-1 9H7M12 17v-7m-3 3 3-3 3 3"/></svg>
                    <span><strong>Server management</strong><small>Explore managed VPS and cloud setups.</small></span>
                  </a>
                </div>
              </div>
            </div>
            <div class="vzCompare">
              <a href="/services/">Explore all services</a>
              <a href="/contact-us/">Discuss a project</a>
            </div>
          </div>
        </div>

        <div class="branch">
          <button type="button" class="trigger nav-link text-link {{ $current === 'our-solutions' ? 'is-active' : '' }}" data-href="/our-solutions/" aria-controls="mega-our-solutions" aria-expanded="false">Our Solutions</button>
          <div class="fly" id="mega-our-solutions" hidden>
            <div class="vzChooser">
              <button type="button" class="vzPick tone0" id="pick0" data-href="/our-solutions/construction-management/" aria-expanded="true" aria-controls="product0">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round" stroke-width="1.7" aria-hidden="true"><path d="M3 19v-2a9 9 0 0 1 6-8.5M15 8.5a9 9 0 0 1 6 8.5v2M9 13V6h6v7M2 17h20v3H2z"/></svg>
                <span>Construction management<small>Projects &amp; costs</small></span>
              </button>
              <div class="vzInfo tone0" id="product0" role="region" aria-labelledby="pick0">
                <a class="vzTitle" href="/our-solutions/construction-management/">Construction management</a>
                <p>Keep site updates, costs and milestones together from the first estimate to handover.</p>
                <a href="/our-solutions/construction-management/#request" class="vzRequest">Request a demo</a>
              </div>

              <button type="button" class="vzPick tone1" id="pick1" data-href="/our-solutions/billing/" aria-expanded="false" aria-controls="product1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round" stroke-width="1.7" aria-hidden="true"><path d="M5 21V3l3 2 4-2 4 2 3-2v18l-3-2-4 2-4-2zM9 9h6M9 13h3m3 0h.1"/></svg>
                <span>Billing software<small>Invoices &amp; payments</small></span>
              </button>
              <div class="vzInfo tone1" id="product1" role="region" aria-labelledby="pick1" hidden>
                <a class="vzTitle" href="/our-solutions/billing/">Billing software</a>
                <p>Prepare invoices and track outstanding payments across your business.</p>
                <a href="/our-solutions/billing/#request" class="vzRequest">Request a demo</a>
              </div>

              <button type="button" class="vzPick tone2" id="pick2" data-href="/our-solutions/ai/" aria-expanded="false" aria-controls="product2">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linejoin="round" stroke-linecap="round" stroke-width="1.7" aria-hidden="true"><path d="M12 3q0 9 9 9-9 0-9 9 0-9-9-9 9 0 9-9ZM19 2v5m-2.5-2.5h5M5 17v4m-2-2h4"/></svg>
                <span>AI for business<small>Customer support</small></span>
              </button>
              <div class="vzInfo tone2" id="product2" role="region" aria-labelledby="pick2" hidden>
                <a class="vzTitle" href="/our-solutions/ai/">AI for business</a>
                <p>Explore how an AI assistant could answer common questions and guide visitors to the right service.</p>
                <a href="/our-solutions/ai/#request" class="vzRequest">Request a demo</a>
              </div>
            </div>
            <div class="vzCompare">
              <a href="/our-solutions/">Compare all solutions</a>
              <a href="/contact-us/">Talk to our team</a>
            </div>
          </div>
        </div>

        <a class="nav-link text-link {{ $current === 'projects' ? 'is-active' : '' }}" href="/projects/">Projects</a>
        <a class="nav-link text-link {{ $current === 'blog' ? 'is-active' : '' }}" href="/blog/">Blog</a>

        <details class="drop">
          <summary class="nav-link text-link {{ in_array($k, array_keys($company), true) ? 'is-active' : '' }}">Company</summary>
          <div>
            @foreach($company as $path => $label)
              <a href="/{{ $path }}/">{{ $label }}</a>
            @endforeach
          </div>
        </details>
      </nav>

      <div class="header-actions">
        <button id="theme" type="button" hidden aria-hidden="true" tabindex="-1" aria-label="Switch theme"></button>
        <button id="menu" type="button" hidden aria-hidden="true" tabindex="-1" aria-label="Legacy menu"></button>
        <a class="vz-cta-btn header-cta" href="{{ $demoHref }}">
          <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="icon-plane" aria-hidden="true">
            <g transform="rotate(-45 50 50)">
              <path d="M13 10 Q8 8 11 18 L35 51 L12 82 Q6 94 18 90 L91 55 Q99 51 91 46 Z" fill="currentColor" />
              <path d="M17 15 L86 49 L37 49 Z" fill="white" />
            </g>
          </svg>
          Request for demo
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Open menu" data-vz-menu-toggle>
          <span class="menu-bars" aria-hidden="true">
            <i></i>
            <i></i>
            <i></i>
          </span>
        </button>
      </div>
    </div>
  </div>

  <nav class="mobile-menu" id="mobile-menu" aria-label="Mobile navigation" data-vz-mobile-menu hidden>
    <div class="mobile-menu-inner">
      <div>
        <ul class="mobile-nav-list">
          @foreach($navMobile as $path => $label)
            <li><a href="/{{ $path === '' ? '' : $path.'/' }}">{{ $label }}</a></li>
          @endforeach
          @foreach($company as $path => $label)
            <li><a href="/{{ $path }}/">{{ $label }}</a></li>
          @endforeach
        </ul>
        <a class="vz-cta-btn vz-cta-full" href="{{ $demoHref }}">
          <svg viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg" class="icon-plane" aria-hidden="true">
            <g transform="rotate(-45 50 50)">
              <path d="M13 10 Q8 8 11 18 L35 51 L12 82 Q6 94 18 90 L91 55 Q99 51 91 46 Z" fill="currentColor" />
              <path d="M17 15 L86 49 L37 49 Z" fill="white" />
            </g>
          </svg>
          Request for demo
        </a>
      </div>
      <div class="mobile-contact">
        <a href="https://wa.me/9779746230853" target="_blank" rel="noopener noreferrer" class="text-link">
          <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" class="vz-inline-icon"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
          +977-9746230853
        </a>
        <a href="mailto:info@vibezentechnology.com" class="text-link">info@vibezentechnology.com</a>
      </div>
    </div>
  </nav>
</header>
<script>
(function(){
  var header = document.querySelector('[data-vz-header]');
  if (!header) return;
  var toggle = header.querySelector('[data-vz-menu-toggle]');
  var menu = header.querySelector('[data-vz-mobile-menu]');
  var isHome = header.classList.contains('is-home');

  function setCompact() {
    if (!isHome) return;
    var compact = window.scrollY > 16;
    header.classList.toggle('is-compact', compact);
    header.classList.toggle('is-top', !compact);
  }

  if (isHome) {
    setCompact();
    window.addEventListener('scroll', setCompact, { passive: true });
  }
  requestAnimationFrame(function(){ header.classList.add('is-ready'); });

  function setOpen(open) {
    if (!toggle || !menu) return;
    menu.hidden = !open;
    menu.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    document.documentElement.style.overflow = open ? 'hidden' : '';
  }

  if (toggle && menu) {
    toggle.addEventListener('click', function(){ setOpen(menu.hidden); });
    menu.querySelectorAll('a').forEach(function(a){
      a.addEventListener('click', function(){ setOpen(false); });
    });
    window.addEventListener('keydown', function(e){
      if (e.key === 'Escape' && !menu.hidden) setOpen(false);
    });
    window.matchMedia('(min-width: 1024px)').addEventListener('change', function(e){
      if (e.matches) setOpen(false);
    });
  }

  // Click on Services / Our Solutions triggers and solution submenu items navigates directly on desktop
  var desktopMq = window.matchMedia('(min-width: 1024px)');
  header.querySelectorAll('.branch .trigger[data-href], #mega-our-solutions .vzPick[data-href]').forEach(function(btn){
    btn.addEventListener('click', function(e){
      if (!desktopMq.matches) return;
      e.preventDefault();
      window.location.href = btn.getAttribute('data-href');
    });
  });

  // Hover-to-open for Company dropdown on desktop (matching Services & Our Solutions)
  var drop = header.querySelector('.drop');
  if (drop) {
    var dropTimer = null;
    drop.addEventListener('pointerenter', function(e){
      if (!desktopMq.matches || e.pointerType !== 'mouse') return;
      clearTimeout(dropTimer);
      header.querySelectorAll('.branch .trigger[aria-expanded="true"]').forEach(function(t){
        t.setAttribute('aria-expanded', 'false');
        var fly = t.nextElementSibling;
        if (fly) fly.hidden = true;
      });
      drop.open = true;
    });
    drop.addEventListener('pointerleave', function(e){
      if (!desktopMq.matches || e.pointerType !== 'mouse') return;
      dropTimer = setTimeout(function(){ drop.open = false; }, 230);
    });
  }
})();
</script>
