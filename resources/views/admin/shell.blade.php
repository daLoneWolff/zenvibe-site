<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>@yield('title') · Vibezen CMS</title><link rel="icon" href="/assets/vibezen-mark.svg"><link rel="stylesheet" href="/cms/admin.css"><link rel="stylesheet" href="/cms/media.css"></head>
<body>
@php
$groups=['Pages'=>'files','Services'=>'wrench','Solutions'=>'blocks','Projects'=>'folder-open','Blog'=>'book-open','Clients'=>'users','Reviews'=>'messages-square'];
$brand='<a class="brand" href="/admin"><img src="/assets/vibezen-mark.svg" width="38" alt="">Vibezen <sup>CMS</sup></a>';
@endphp
@auth
<aside id="sidebar">{!! $brand !!}
<nav><small>Workspace</small>
<a href="/admin"><img src="/cms/layout-dashboard.svg" alt="">Overview</a>
<a href="/admin/inbox"><img src="/cms/inbox.svg" alt="">Enquiries</a>
<a href="/admin/inbox?kind=Demo"><img src="/cms/monitor.svg" alt="">Demo requests</a>
<small>Content</small>
@foreach($groups as $name=>$icon)
<a href="{{$name==='Pages'?'/admin/pages?section=Pages':'/admin/collections/'.$name}}"><img src="/cms/{{$icon}}.svg" alt="">{{$name}}</a>
@endforeach
<a href="/admin/media"><img src="/cms/image.svg" alt="">Media Library</a>
<small>Site tools</small>
<a href="/admin/pages"><img src="/cms/search.svg" alt="">SEO checker</a>
<a href="/admin/colors"><img src="/cms/palette.svg" alt="">Global colors</a></nav>
<form action="/admin/logout" method="post">@csrf<button class="quiet"><img src="/cms/log-out.svg" alt="">Sign out</button></form>
</aside><button id="shade" aria-label="Close navigation" hidden></button>
<div class="workspace"><header><button id="menu" aria-label="Open navigation" aria-expanded="false"><img src="/cms/menu.svg" alt=""></button><b>Workspace　/　@yield('title')</b><a href="/" target="_blank">View site <img src="/cms/arrow-up-right.svg" alt=""></a><span class="avatar" title="{{auth()->user()->name}}">{{mb_strtoupper(mb_substr(auth()->user()->name,0,1))}}</span></header><main>
@else
<div class="login"><div class="panel">{!! $brand !!}
@endauth
@if(session('ok'))<p class="alert">{{session('ok')}}</p>@endif
@if($errors->any())<p class="alert error" role="alert">{{$errors->first()}}</p>@endif
@yield('body')
@auth
<footer>Vibezen Technology CMS · v0.3.0　 /　 Nepal time</footer></main></div>
@else
</div></div>
@endauth
<script src="/cms/admin.js"></script>@stack('media')
<script src="/cms/media.js"></script></body></html>
