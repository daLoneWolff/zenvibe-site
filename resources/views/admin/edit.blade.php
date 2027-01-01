@extends('admin.shell')
@section('title',$page->section)
@section('body')
@if(!empty($page->custom['managed']))
<div class="panel row"><b>{{$page->visible?'Published':'Draft'}}</b>
<form method="post" action="/admin/pages/{{$page->id}}/state">@csrf @method('PATCH')<input type="hidden" name="visible" value="{{$page->visible?0:1}}"><button>{{$page->visible?'Unpublish':'Publish page'}}</button></form>
<form method="post" action="/admin/pages/{{$page->id}}/state" onsubmit="return confirm('Delete this page permanently?')">@csrf @method('DELETE')<button class="removeLink">Delete page</button></form></div>
@endif
<form method="post">@csrf @method('PUT')
<input type="hidden" name="revision" value="{{$page->revision}}">
<div class="row sticky"><h1>{{$page->label}}</h1><a target="_blank" href="/{{$page->path}}">View page ↗</a><button class="primary">Save changes</button></div>
<a href="/admin/editor/{{$page->id}}">Edit visible content, images & links →</a><p>Changes go live on this installation when saved. Text edits apply to this page only.</p>
<div class="columns">
<div>
<section class="panel"><h2>Search appearance</h2>
@foreach(['title'=>'SEO title','description'=>'Meta description','focus'=>'Focus keyword','keywords'=>'Meta keywords','canonical'=>'Canonical URL','image'=>'Social image URL','og_title'=>'Social title override','og_description'=>'Social description override'] as $key=>$label)
<label>{{$label}}
@if(str_contains($key,'description'))
<textarea rows="3" name="seo[{{$key}}]">{{old('seo.'.$key,$page->seo[$key])}}</textarea>
@else
<input name="seo[{{$key}}]" value="{{old('seo.'.$key,$page->seo[$key])}}">
@endif
</label>
@if($key==='image')@include('admin.picker',['field'=>'seo[image]'])@endif
@endforeach
<label>Search robots<select name="seo[robots]">@foreach(['index,follow','noindex,follow','index,nofollow','noindex,nofollow'] as $opt)<option @selected($page->seo['robots']===$opt)>{{$opt}}</option>@endforeach</select></label>
</section></div>
<div><section class="panel"><h2>SEO checker</h2><div class="score">{{round(array_sum($page->checks())*100/7)}}%</div><p>Saved version · updated after saving</p>
@foreach($page->checks() as $label=>$pass)<div class="check">{{$pass?'✓':'○'}}　{{$label}}</div>@endforeach
</section><section class="panel preview"><h2>Search preview</h2><small>{{$page->seo['canonical']}}</small><h3>{{$page->seo['title']}}</h3><p>{{$page->seo['description']}}</p></section></div></div>
<section class="panel"><h2>Additional page content</h2><textarea name="rich_body" data-rich>{{old('rich_body',$page->rich_body)}}</textarea></section>
<section class="panel"><h2>Page text</h2><p>Text blocks follow their order on the page. Keep labels short to fit the original layout.</p>
<div class="fieldgrid">
@foreach($page->content as $i=>$text)
<label>Block {{$i+1}}<textarea name="content[{{$i}}]" rows="{{mb_strlen($text)>130?5:2}}">{{old('content.'.$i,$text)}}</textarea></label>
@endforeach
</div><button class="primary">Save changes</button></section>
</form>
@endsection
