@extends('admin.shell')
@section('title','Global colors')
@section('body')
<h1>Global colors</h1><p>Light theme tokens for the public site. Custom illustrations, fixed colors and dark mode keep their original styles.</p>
<form method="post" class="panel">@csrf @method('PUT')
@foreach($colors as $k=>$v)
<label class="swatch">{{ucfirst($k)}} <input type="color" name="{{$k}}" value="{{$v}}"><output>{{$v}}</output></label>
@endforeach
<div class="row"><button class="primary">Save palette</button><button name="reset" value="1">Restore original</button></div>
</form>
@endsection
