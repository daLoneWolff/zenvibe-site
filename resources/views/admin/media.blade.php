@extends('admin.shell')
@section('title','Media Library')
@section('body')
<div class="row"><div><h1>Media Library</h1><p>{{$items->count()}} images　 ·　{{$items->where('original',false)->count()}} uploads</p></div>
<button class="primary" type="button" id="chooseFiles">＋ Upload images</button></div>
<form class="panel drop" action="/admin/media" method="post" enctype="multipart/form-data">@csrf
<input type="file" name="files[]" accept="image/png,image/jpeg,image/webp,image/gif" multiple required id="images">
<label for="images"><img src="/cms/image.svg" alt=""> <strong>Drop images here or browse files</strong><span>JPG, PNG, WebP or GIF · up to 10 files · 5 MB each, subject to PHP limits</span></label>
<div id="queue" hidden><p></p><button class="primary">Upload selected</button></div>
</form>
<section class="panel" data-filter-grid>
<div class="mediaTools"><input type="search" aria-label="Search media" placeholder="Search by title, alt text or file path">
<select aria-label="Image type"><option value="">All images</option><option value="upload">Uploads</option><option value="site">Site originals</option><option value="changed">Replaced</option></select><small data-count></small></div>
<p>Open a site original to change it everywhere or on one page.</p>
<div class="mediaGrid">
@foreach($items as $item)
@php($used=$links->get($item->id,collect()))
@php($override=$used->firstWhere('scope','all'))
<a class="mediaTile" href="/admin/media/{{$item->id}}" data-search="{{$item->title}} {{$item->alt}} {{$item->path}}" data-kind="{{$item->original?'site':'upload'}} {{$used->count()?'changed':''}}">
<img loading="lazy" src="{{$override?$items->firstWhere('id',$override->media_id)->path:$item->path}}" alt="{{$item->alt}}">
<b>{{$item->title}}</b><small>{{$used->count()?'Replaced':($item->original?'Site original':'Upload')}} · {{number_format($item->bytes/1024,1)}} KB</small><small style="display:block">{{$item->original?"Indexed":"Uploaded"}} · {{$item->created_at?->timezone("Asia/Kathmandu")->format("d M Y · H:i")??"Unknown"}} NPT</small></a>
@endforeach
</div></section>
@endsection
