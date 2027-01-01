<meta name="vz-assistant" content="{{json_encode(App\Http\BotDesk::settings())}}">
<link rel="stylesheet" href="/assets/studio.css?v={{filemtime(public_path('assets/studio.css'))}}">
@if(!empty($prefs['body_font'])||!empty($prefs['heading_font']))
<style>html body#top { @foreach(['body_font'=>'sans','heading_font'=>'display'] as $k=>$var) @if(in_array($prefs[$k]??'',App\Models\Studio::FONTS,true)&&$prefs[$k]!=='Site default') --font-{{$var}}:"{{$prefs[$k]}}",sans-serif; @endif @endforeach }</style>
@endif
@foreach(['heading_font'=>'html body#top main#content :is(h1,h2,h3,h4,h5,h6)','body_font'=>'html body#top,body#top :is(p,li,button,input,textarea,select,a,label,small,.hero-lead)'] as $key=>$selector)
@php($family=$prefs[$key]??'Site default')
@if(in_array($family,App\Models\Studio::FONTS,true)&&$family!=='Site default')
@if(!in_array($family,['Inter','Arial','Georgia']))
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{urlencode($family)}}:wght@400;500;600;700&display=swap">
@endif
<style>{!!$selector!!}{font-family:"{{$family}}",sans-serif!important}</style>
@endif
@endforeach
@if(!empty($prefs['verification_token']))<meta name="google-site-verification" content="{{$prefs['verification_token']}}">@endif
@if(!empty($prefs['measurement_id']))
<script async src="https://www.googletagmanager.com/gtag/js?id={{$prefs['measurement_id']}}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config',@json($prefs['measurement_id']));</script>
@endif

<link rel="stylesheet" href="/vz7/fonts.css">
<style>
@if(($prefs['body_font']??'Inter')==='Inter')
html body#top { --font-sans: VZInter, Inter, sans-serif !important; }
html body#top, html body#top :is(header,nav,main,footer,aside,dialog,form,.label,button,input,select,textarea,div,span,a,p,li,dt,dd,summary,small,strong,b,em,blockquote,figcaption,table) {
 font-family: VZInter, Inter, sans-serif !important;
}
html body#top main#content :is(p,li p,blockquote,.hero-lead),html body#top :is(input,select,textarea) {font-weight:400!important}
html body#top :is(nav a,nav button,button,.btn,.label,label,.more) {font-weight:500!important}
@endif
@if(($prefs['heading_font']??'Inter')==='Inter')
html body#top { --font-display: VZInter, Inter, sans-serif!important; }
html body#top main#content :is(h1,h2,h3,h4,h5,h6),html body#top main#content :is(h1,h2,h3,h4,h5,h6) :is(span,em,strong,b,a,i),html body#top main#content #glance strong[data-count],html body#top main#content .glanceBoard strong,html body#top :is(h1,h2,h3,h4,h5,h6) {
 font-family: VZInter, Inter, sans-serif!important;
 font-weight:600!important;
 letter-spacing:-.032em!important;
}
@endif
</style>

<link rel="stylesheet" href="/vz7/release.css">
@if(empty($prefs['header_logo']))<link rel="stylesheet" href="/vz7/mark.css">@endif
@if($page->path==='')
<link rel="stylesheet" href="/vz7/homepage.css"><script defer src="/vz7/sections.js"></script>
@endif
