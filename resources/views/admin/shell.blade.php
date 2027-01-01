<!doctype html><html lang="en" data-vz-admin><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>@yield('title') · Vibezen CMS</title><link rel="icon" href="{{App\Models\Studio::options()['admin_logo']??'/assets/vibezen-mark.svg'}}" ><link rel="stylesheet" href="/cms/admin.css"><link rel="stylesheet" href="/cms/media.css"><link rel="stylesheet" href="/cms/studio.css?v=060"><link rel="stylesheet" href="/vz7/fonts.css"><meta name="csrf-token" content="{{csrf_token()}}"><link rel="stylesheet" href="/cms/release.css"></head>
<body>
@php
$cmsLogo=App\Models\Studio::options()['admin_logo']??'/vz7/logo-light.webp';
$brand='<a class="brand" href="/admin"><img src="'.e($cmsLogo).'" alt="Vibezen"><sup>CMS</sup></a>';
$links=[
 'Workspace'=>['Overview'=>['','layout-dashboard'],'Users'=>['users','users'],'Enquiries'=>['inbox','inbox'],'Demo requests'=>['inbox?kind=Demo','monitor'],'Job applications'=>['applications','briefcase-business'],'Form email'=>['form-mail','mail']],
 'Website'=>['Pages'=>['pages?section=Pages','files'],'Services'=>['collections/Services','wrench'],'Solutions'=>['collections/Solutions','blocks'],'Projects'=>['collections/Projects','folder-open'],'Clients'=>['collections/Clients','users'],'Reviews'=>['collections/Reviews','messages-square'],'FAQs'=>['faqs','circle-check'],'Media Library'=>['media','image']],
 'Posts'=>['All posts'=>['collections/Blog','book-open'],'Add post'=>['collections/Blog/new','newspaper'],'Categories'=>['studio/categories','folder-open'],'Tags'=>['tags','layers']],
 'Company'=>['Our team'=>['studio/team','users'],'Careers'=>['studio/jobs','briefcase-business'],'Social links'=>['studio/social','globe']],
 'Appearance'=>['Menus'=>['studio/menus','layers'],'Brand & fonts'=>['studio/brand','palette'],'Homepage sections'=>['homepage','layers'],'Homepage hero'=>['studio/hero','image'],'Global colors'=>['colors','palette']],
 'Insights & tools'=>['Visitor reports'=>['traffic','layout-dashboard'],'Google reports'=>['google','globe'],'SEO checker'=>['pages','search'],'SEO & Google'=>['studio/seo','monitor'],'Chatbot'=>['chatbot','messages-square'],'Training & chats'=>['chatbot/documents','layers']]
];
@endphp
@auth
<aside id="sidebar">{!! $brand !!}<nav>
@foreach($links as $section=>$group)
@continue(auth()->user()->role!=='Administrator'&&!in_array($section,['Website','Posts','Company']))
<small>{{$section}}</small>
@foreach($group as $name=>[$path,$icon])
@continue(auth()->user()->role==='Author'&&$section!=='Posts'&&$path!=='media')
<a href="/admin{{$path?'/'.$path:''}}"><img src="/cms/{{$icon}}.svg" alt="">{{$name}}</a>
@endforeach
@endforeach
</nav>
<form action="/admin/logout" method="post">@csrf<button class="quiet"><img src="/cms/log-out.svg" alt="">Sign out</button></form>
</aside><button id="shade" aria-label="Close navigation" hidden></button>
<div class="workspace"><header><button id="menu" aria-label="Open navigation" aria-expanded="false"><img src="/cms/menu.svg" alt=""></button><input id="seek" type="search" placeholder="Search workspace   Ctrl K" aria-label="Search workspace"><button id="adminTheme" aria-label="Switch theme">◐</button><a href="/" target="_blank">View site <img src="/cms/arrow-up-right.svg" alt=""></a><span class="avatar" title="{{auth()->user()->name}}">{{mb_strtoupper(mb_substr(auth()->user()->name,0,1))}}</span></header><main>
@else
<div class="login"><div class="panel">{!! $brand !!}
@endauth
@if(session('ok'))<p class="alert">{{session('ok')}}</p>@endif
@if($errors->any())<p class="alert error" role="alert">{{$errors->first()}}</p>@endif
@yield('body')
@auth
<footer>Vibezen Technology CMS · v0.8.0　 /　 Nepal time</footer></main></div>
@else
</div></div>
@endauth
<script src="/cms/admin.js"></script>@stack('media')
<script src="/cms/media.js"></script><script src="/cms/release.js"></script></body></html>
