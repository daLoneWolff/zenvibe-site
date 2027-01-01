@extends('admin.shell')
@section('title','Add page')
@section('body')
<h1>Add page</h1>
<form class="panel" method="post">@csrf
<label>Title<input name="name" required value="{{old('name')}}"></label>
<label>URL slug<input name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" value="{{old('slug')}}"></label>
<label>Meta description<textarea name="description" maxlength="320" required>{{old('description')}}</textarea></label>
<h2>Content</h2><textarea name="rich_body" data-rich>{{old('rich_body')}}</textarea>
<button class="primary">Save draft</button></form>
@endsection
