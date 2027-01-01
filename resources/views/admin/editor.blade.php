@extends('admin.shell')
@section('title','Page studio')
@section('body')
<div class="row"><h1>{{$page->label}}</h1><a href="/admin/pages/{{$page->id}}">SEO & original text</a><a target="_blank" href="/{{$page->path}}">View ↗</a></div>
<p>Save one section at a time. These values override the template on this page. Edit global content in its collection. Check overrides after changing the order of content.</p>
@if(!$page->path)<a href="/admin/studio/hero">Homepage hero →</a>@endif
<p>Manage shared <a href="/admin/faqs">FAQs</a> here. Edit tags alongside Category in the <a href="/admin/collections/Blog">blog post editor</a>.</p><div class="editor">
<section class="panel">
@foreach($groups as $group=>$fields)
<details @if(old('section')===$group||session('section')===$group) open @endif><summary>{{$group}} · {{count($fields)}} fields</summary>
<form method="post">@csrf
<input type="hidden" name="section" value="{{$group}}">
<input type="hidden" name="revision" value="{{$page->revision}}">
@foreach($fields as $key=>$f)
<label>{{$f['label']}} @if($f['original']!==$f['value'])<small> · Customized</small>@endif
@if($f['type']==='image')
@include('admin.photo',['name'=>"fields[$key]",'current'=>$f['value']])
@else
<textarea name="fields[{{$key}}]" rows="{{mb_strlen($f['value'])>90?4:2}}">{{old('fields.'.$key,$f['value'])}}</textarea>
@endif
</label>
@endforeach
<button class="primary">Save section</button></form>
</details>
@endforeach
</section>
<form method="post" class="panel">@csrf
<input type="hidden" name="revision" value="{{$page->revision}}">
<h2>Additional sections</h2>
<p>Combine text, images and links. Use the display order to position these sections before related links.</p>
@foreach(old('blocks',[...($page->custom['blocks']??[]),[]]) as $i=>$block)
<details @if($errors->any()) open @endif><summary>{{$block['title']??($block?'Section '.($i+1):'＋ Add a section')}}</summary>
@foreach(['title'=>'Heading','alt'=>'Alternative text','label'=>'Link label','url'=>'Link destination','order'=>'Display order'] as $key=>$caption)
<label>{{$caption}}<input name="blocks[{{$i}}][{{$key}}]" value="{{$block[$key]??($key==='order'?$i:'')}}"></label>
@if($key==='title')
<label>Paragraph<textarea data-rich name="blocks[{{$i}}][copy]" rows="4">{{$block['copy']??''}}</textarea></label>
<label>Image @include('admin.photo',['name'=>"blocks[$i][image]",'current'=>$block['image']??''])</label>
@endif
@endforeach
@if($block)<label><input type="checkbox" style="width:auto" name="blocks[{{$i}}][remove]" value="1"> Remove section on save</label>@endif
</details>
@endforeach
<button class="primary" style="margin-top:18px">Save additional sections</button></form>
<form method="post" class="panel">@csrf
<input type="hidden" name="revision" value="{{$page->revision}}">
<h2>Related links</h2>
<label>One per line · Link text | URL<textarea name="links" rows="5" placeholder="Our team | /our-team/&#10;Reference | https://example.org/">{{old('links',$page->custom['links']??'')}}</textarea></label>
<button class="primary">Save links</button>
<p>Incoming links from other related-link lists</p>
@forelse($incoming as $other)<a href="/admin/editor/{{$other->id}}">{{$other->label}} ↗ </a>@empty No links yet. @endforelse
</form>
<form method="post" onsubmit="return confirm('Reset all overrides and related links on this page?')">@csrf<input type="hidden" name="revision" value="{{$page->revision}}"><button class="quiet" name="reset_all" value="1">Reset page overrides</button></form>
</div>
@endsection
