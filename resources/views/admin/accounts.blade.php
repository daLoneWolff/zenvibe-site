@extends('admin.shell')
@section('title','Users')
@section('body')
<div class="row"><h1>Users</h1><a class="primary" href="/admin/users?add=1">＋ Add user</a></div>
@if($record->exists||request('add'))
<form method="post" class="panel">@csrf
<h2>{{$record->exists?'Edit user':'New user'}}</h2>
<label>Name<input name="name" required value="{{old('name',$record->name)}}"></label>
<label>Email<input type="email" required name="email" value="{{old('email',$record->email)}}"></label>
<label>Role<select name="role">@foreach($roles as $role)<option @selected($role===($record->role??'Viewer'))>{{$role}}</option>@endforeach</select></label>
<p>Administrators manage the site and private records. Editors manage website content. Authors manage all posts and tags. Viewers have read-only content access.</p>
<label>Password {{$record->exists?'· leave blank to keep current password':''}}<input type="password" name="password" minlength="12" autocomplete="new-password"></label>
<label>Repeat password<input type="password" name="password_confirmation" autocomplete="new-password"></label>
<label><input type="checkbox" style="width:auto" name="active" value="1" @checked($record->active??true)> Active</label>
<div class="row"><button class="primary">Save user</button><a href="/admin/users">Back</a></div>
</form>
@else
<section class="panel">
@foreach($users as $u)
<form class="record" action="/admin/users/{{$u->id}}" method="post" onsubmit="return confirm('Delete this user account?')">@csrf @method('DELETE')
<b>{{$u->name}} · {{$u->active?'Active':'Suspended'}}</b><span>{{$u->role}}</span><a href="/admin/users/{{$u->id}}">View / edit</a>@if($u->id!==auth()->id())<button>Delete</button>@endif</form>
@endforeach
{{$users->links('pagination::simple-bootstrap-5')}}</section>
@endif
@endsection
