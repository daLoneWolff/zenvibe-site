@php($brand=App\Models\Studio::options())
@props(['page'=>null,'services'=>collect(),'solutions'=>collect(),'projects'=>collect(),'posts'=>collect()])
<footer class="vz-footer" aria-label="Footer">
  <div class="vz-wrap">
    <div class="vz-footer-grid">
      <div>
        <a class="vz-brand" href="/" aria-label="Vibezen Technology, back to top">
          <span class="vz-wordmark-lockup">
            @if(!empty($brand['footer_logo']))
            <img class="vz-wordmark" src="{{ $brand['footer_logo'] }}" width="164" height="42" alt="Vibezen">
            @elseif(is_file(public_path('assets/vibezen-wordmark-compact.svg')))
            <img class="vz-wordmark" src="/assets/vibezen-wordmark-compact.svg?v={{ filemtime(public_path('assets/vibezen-wordmark-compact.svg')) }}" width="164" height="42" alt="Vibezen">
            @else
            <img class="vz-wordmark" src="/assets/vibezen-wordmark.svg" width="164" height="42" alt="Vibezen">
            @endif
            <span class="vz-wordmark-sub" aria-hidden="true">TECHNOLOGY</span>
          </span>
        </a>
        <address class="vz-footer-contact">
          <a href="https://wa.me/{{preg_replace('/[^0-9]/','',$brand['phone'])}}" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            {{$brand['phone']}}
          </a>
          <a href="mailto:{{$brand['email']}}" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            {{$brand['email']}}
          </a>
@if($brand['extra_email'])<a href="mailto:{{$brand['extra_email']}}" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            {{$brand['extra_email']}}
          </a>@endif

          <a href="https://www.google.com/maps/search/?api=1&query={{rawurlencode($brand['location'])}}" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.7"/></svg>
            {{$brand['location']}}
          </a>
          <div class="vz-footer-meta">
            <span class="vz-footer-legal">
              <a href="/privacy-policy/" class="text-link">Privacy Policy</a>
              <span aria-hidden="true">&middot;</span>
              <a href="/terms-and-conditions/" class="text-link">Terms &amp; Conditions</a>
              <span aria-hidden="true">&middot;</span>
              <a href="/sitemap/" class="text-link">Sitemap</a>
            </span>
          </div>
          <div class="vz-footer-socials" aria-label="Social media">
@foreach(App\Models\Studio::items('social') as $row)
@php($social=$row->data)
<a href="{{$social['link']}}" target="_blank" rel="noopener noreferrer" aria-label="{{$social['name']}}" title="{{$social['name']}}">@include('social-icon')</a>
@endforeach
</div>
</address>
      </div>

      <nav class="vz-footer-col" aria-label="Services">
        <p class="vz-footer-nav-label">Services</p>
        <ul class="vz-footer-links">
          <li><a href="/services/website-development/" class="text-link">Web development</a></li>
          <li><a href="/services/mobile-app-development/" class="text-link">Mobile apps</a></li>
          <li><a href="/services/custom-software/" class="text-link">Custom software</a></li>
          <li><a href="/services/web-hosting/" class="text-link">Hosting</a></li>
          <li><a href="/services/digital-marketing/" class="text-link">Digital marketing</a></li>
          <li><a href="/services/product-branding/" class="text-link">Branding</a></li>
          <li><a href="/services/" class="text-link">All services</a></li>
        </ul>
      </nav>

      <nav class="vz-footer-col" aria-label="Solutions">
        <p class="vz-footer-nav-label">Solutions</p>
        <ul class="vz-footer-links">
          <li><a href="/our-solutions/construction-management/" class="text-link">Construction management</a></li>
          <li><a href="/our-solutions/billing/" class="text-link">Billing software</a></li>
          <li><a href="/our-solutions/ai/" class="text-link">AI for business</a></li>
          <li><a href="/our-solutions/" class="text-link">All solutions</a></li>
        </ul>
      </nav>

      <nav class="vz-footer-col" aria-label="Company">
        <p class="vz-footer-nav-label">Company</p>
        <ul class="vz-footer-links">
          <li><a href="/about-us/" class="text-link">About us</a></li>
          <li><a href="/our-team/" class="text-link">Our team</a></li>
          <li><a href="/our-clients/" class="text-link">Our clients</a></li>
          <li><a href="/testimonials/" class="text-link">Testimonials</a></li>
          <li><a href="/careers/" class="text-link">Careers</a></li>
          <li><a href="/projects/" class="text-link">Projects</a></li>
          <li><a href="/blog/" class="text-link">Blog</a></li>
          <li><a href="/faq/" class="text-link">FAQ</a></li>
          <li><a href="/contact-us/" class="text-link">Contact us</a></li>
        </ul>
      </nav>
    </div>

    <div class="vz-wordmark-wrap" aria-hidden="true">
      @if(!empty($brand['footer_art']))<img class="footerArt" src="{{$brand['footer_art']}}" alt="">@else
<p class="type-wordmark">
        @foreach(str_split('Vibezen') as $i => $ch)<span class="wordmark-letter" style="--letter-delay: {{ $i * 38 }}ms">@if($i===1)<span class="stem">i</span>@else{{ $ch }}@endif</span>@endforeach
      </p>
@endif
    </div>

    <div class="vz-footer-copy" style="display:flex!important">
      <span class="copyright">&copy; {{date('Y')}} {{$brand['copyright']}}</span>
    </div>
  </div>
</footer>
