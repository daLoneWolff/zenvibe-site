@props(['page'=>null,'services'=>collect(),'solutions'=>collect(),'projects'=>collect(),'posts'=>collect()])
<footer class="vz-footer" aria-label="Footer">
  <div class="vz-wrap">
    <div class="vz-footer-grid">
      <div>
        <a class="vz-brand" href="/" aria-label="Vibezen Technology, back to top">
          <img src="/assets/vibezen-logo.png" width="44" height="39" alt="">
          <span class="vz-brand-name">
            <span class="vz-brand-main">Vibezen</span>
            <span class="vz-brand-sub">Technology</span>
          </span>
        </a>
        <address class="vz-footer-contact">
          <a href="https://wa.me/9779746230853" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
            +977-9746230853
          </a>
          <a href="mailto:info@vibezentechnology.com" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
            info@vibezentechnology.com
          </a>
          <a href="https://www.facebook.com/vibezentechnology/" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12Z"/></svg>
            Facebook
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="vz-ext-arrow"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
          <a href="https://www.instagram.com/vibezentechnology/" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7Zm0 2h10c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.66 0-3-1.34-3-3V7c0-1.66 1.34-3 3-3Zm11 1.5a1 1 0 1 0 0 2 1 1 0 0 0 0-2ZM12 7a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6Z"/></svg>
            Instagram
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="vz-ext-arrow"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
          <a href="https://www.tiktok.com/@vibezentechnology" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 7.5a4.5 4.5 0 0 1-2.7-2.2A4.4 4.4 0 0 1 16 3.5V3h-2.8v11.2a2.3 2.3 0 1 1-1.6-2.2V9.1a5.2 5.2 0 1 0 4.4 5.1V8.7a7.2 7.2 0 0 0 4.2 1.4V7.5c-.4 0-.8 0-1.2-.1Z"/></svg>
            TikTok
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="vz-ext-arrow"><path d="M7 17 17 7M7 7h10v10"/></svg>
          </a>
          <a href="https://www.google.com/maps/search/?api=1&query=Kalanki%2C%20Kathmandu%2C%20Nepal" target="_blank" rel="noopener noreferrer" class="text-link vz-contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11Z"/><circle cx="12" cy="10" r="2.7"/></svg>
            Kalanki, Ward No. 14, Kathmandu, Nepal
          </a>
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
      <p class="type-wordmark">
        @foreach(str_split('Vibezen') as $i => $ch)<span class="wordmark-letter" style="--letter-delay: {{ $i * 38 }}ms">{{ $ch }}</span>@endforeach
      </p>
    </div>

    <div class="vz-footer-copy">
      <span>&copy; {{ date('Y') }} Vibezen Technology. All rights reserved.</span>
      <span class="vz-footer-legal">
        <a href="/privacy-policy/" class="text-link">Privacy Policy</a>
        <span aria-hidden="true">&middot;</span>
        <a href="/terms-and-conditions/" class="text-link">Terms &amp; Conditions</a>
        <span aria-hidden="true">&middot;</span>
        <a href="/sitemap/" class="text-link">Sitemap</a>
      </span>
    </div>
  </div>
</footer>
