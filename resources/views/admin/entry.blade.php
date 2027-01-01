@extends('admin.shell')
@section('title',$module)
@section('body')
@php($base='/admin/collections/'.$module)
<a href="{{$base}}">← {{$module}}</a>
<div class="row"><h1>{{$entry->exists?'Edit record':'Add new'}}</h1>
@if($entry->page)<a href="/admin/pages/{{$entry->page_id}}">Page text & SEO →</a><a href="/{{$entry->page->path}}/" target="_blank">View page ↗</a>@endif</div>
<form method="post" action="{{$base}}{{$entry->exists?'/'.$entry->id:''}}">@csrf
@if($entry->exists)@method('PUT')@endif
<input type="hidden" name="version" value="{{$entry->version}}"><input type="hidden" name="revision" value="{{$entry->page?->revision}}">
<div class="columns"><section class="panel"><h2>Content</h2>
<label>{{$detail?'Title':'Name'}}<input required name="title" maxlength="180" value="{{old('title',$entry->title)}}"></label>
@if($detail&&!$entry->exists)<label>URL slug<input name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="example-name"></label><p>Use lowercase letters, numbers and hyphens. The address stays fixed after publishing.</p>@endif
<label>{{['Clients'=>'Short brand name','Reviews'=>'Review'][$module]??'Card summary'}}<textarea required maxlength="1500" rows="4" name="summary">{{old('summary',$entry->summary)}}</textarea></label>
@if($detail&&$entry->slot===null)<label>Page body<textarea name="body" required maxlength="6000" rows="12">{{old('body',$entry->page?->content[0]??'')}}</textarea></label>
@elseif($detail)<p>Use Page text & SEO for additional sections of this original page.</p>@endif
</section><div><section class="panel"><h2>Publishing</h2>
@if($module==='Services')<label>Category<select name="category">@foreach(\App\Models\Entry::CATEGORIES as $c)<option @selected($c===old('category',$entry->category))>{{$c}}</option>@endforeach</select></label>
@elseif(!in_array($module,['Clients','Solutions']))<label>{{$module==='Reviews'?'Role or location':'Category'}}<input required name="category" value="{{old('category',$entry->category)}}"></label>@endif
<label>{{$module==='Clients'?'Logo':'Image'}} URL<input name="image" placeholder="https://…" value="{{old('image',$entry->image)}}"></label>
@include('admin.picker',['field'=>'image'])
@if($module==='Reviews')<label>Rating · optional<input name="rating" type="number" min="1" max="5" step="0.1" value="{{old('rating',$entry->rating)}}"></label>@endif
@if(!$detail)<label><input style="width:auto" type="checkbox" name="sample" value="1" @checked(old('sample',$entry->sample))> Label as sample</label>@endif
<p>Saving publishes this record immediately.</p>
<button class="primary">{{$entry->exists?'Save changes':'Publish'}}</button></section></div></div></form>
@if($entry->exists)
<section class="panel"><h2>Delete record</h2><p>Removes this record and any linked detail page permanently.</p>
<form method="post" onsubmit="return confirm('Permanently delete this record?')">@csrf @method('DELETE')
<input type="hidden" name="version" value="{{$entry->version}}"><input type="hidden" name="revision" value="{{$entry->page?->revision}}">
<button style="color:#ae203c;background:#fff0f2">Delete record</button></form></section>
@endif
@endsection
