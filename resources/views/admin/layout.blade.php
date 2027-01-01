@extends('admin.shell')
@section('title','Homepage sections')
@section('body')
<div class="row"><h1>Homepage sections</h1><a href="/admin/editor/{{$page->id}}">Edit text and images</a><a href="/admin/studio/hero">Hero settings</a></div>
<form method="post" class="panel">@csrf<input type="hidden" name="revision" value="{{$page->revision}}">
<p>Lower numbers come first. Hidden sections retain their content.</p>
@foreach($blocks as $key=>$name)
<div class="record"><b>{{$name}}</b><label>Order<input type="number" min="0" max="999" name="order[{{$key}}]" value="{{$page->custom['layout'][$key]['order']??$loop->iteration*10}}"></label>
@if($key!=='sky')<label><input style="width:auto" name="hide[{{$key}}]" type="checkbox" @checked($page->custom['layout'][$key]['hide']??false)> Hidden</label>@endif
</div>
@endforeach
<button class="primary">Save layout</button></form>
@endsection
