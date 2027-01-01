@extends('admin.shell')
@section('title',App\Models\Studio::GROUPS[$kind])
@section('body')
<div class="row"><h1>@yield('title')</h1><a href="/admin/media">Open Media Library ↗</a></div>
@if($kind==='menus')
<p>Header links also appear on mobile. Use /services/ and /our-solutions/ for the mega menus. Use #company for the Company dropdown. Give each link a unique destination within its group. Lower positions appear first.</p>
@elseif($kind==='seo')
<p>Global keywords are combined with each page’s keywords. Edit titles, descriptions, canonical URLs and indexing in <a href="/admin/pages">SEO checker</a>.</p>
<p>Google fields are optional. Use the verification meta content, G- measurement ID, numeric GA4 property and exact Search Console property (sc-domain:example.com or https://example.com/). A measurement ID enables Google tracking on public pages.</p>
@elseif($kind==='jobs')
<p>Leave Apply URL empty to collect applications and PDFs in <a href="/admin/applications">Job applications</a>. A URL overrides the built-in form. Remove an opening to stop accepting new applications.</p>
@elseif($kind==='brand')
<p>Choose a logo from Media Library or keep the site default. Leave footer art empty for the animated wordmark. Only the primary email appears in the footer. Inter, Georgia and Arial work without Google Fonts.</p>
@elseif($kind==='hero')
<p>Use one short headline per line. The client strip follows your <a href="/admin/collections/Clients">Clients</a> list.</p>
@endif
<div class="{{$many?'columns':''}}">
<form method="post" class="panel studioForm">@csrf
<h2>{{$many?($id?'Edit entry':'New entry'):'Site settings'}}</h2>
@foreach($fields as $key=>$type)
@php($v=old($key,$values[$key]??App\Models\Studio::DEFAULTS[$key]??''))
<label>{{ucfirst(str_replace('_',' ',$key))}}
@if($type==='nav')
<select name="group">@foreach(App\Navigation::GROUPS as $group)<option @selected($group===$v)>{{$group}}</option>@endforeach</select>
@elseif($type==='image')
@include('admin.photo',['name'=>$key,'current'=>$v])
@elseif($type==='font')
<select name="{{$key}}">@foreach(App\Models\Studio::FONTS as $font)<option @selected($font===$v)>{{$font}}</option>@endforeach</select>
@elseif(in_array($type,['lines','pairs']))
<textarea name="{{$key}}" rows="4" placeholder="{{$type==='pairs'?'LinkedIn | https://linkedin.com/in/yourname':''}}">{{$v}}</textarea>
@if($type==='pairs')<small>One social profile per line · Network | URL</small>@endif
@else
<input name="{{$key}}" value="{{$v}}" type="{{$type==='email'?'email':'text'}}">
@endif
</label>
@endforeach
@if($many)<label>Display order<input type="number" name="position" min="0" value="{{old('position',$item->position??$items->count())}}"></label>@endif
<div class="row"><button class="primary">{{$many&&!$id?'Add entry':'Save changes'}}</button>@if($id)<a href="/admin/studio/{{$kind}}">Cancel</a>@endif</div>
</form>
@if($many)
<section class="panel"><h2>Published · {{$items->count()}}</h2>
@foreach($items as $row)
<form class="studioItem" action="/admin/studio/{{$kind}}/{{$row->id}}" method="post" onsubmit="return confirm('Remove this entry?')">@csrf @method('DELETE')
<small>{{$row->position}}</small><a href="/admin/studio/{{$kind}}/{{$row->id}}">{{$row->data['name']}} · {{$row->data['group']??''}}</a><button class="quiet">Delete</button></form>
@endforeach
</section>
@endif
</div>
@endsection
