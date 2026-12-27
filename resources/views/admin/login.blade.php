@extends('admin.shell')
@section('title','Sign in')
@section('body')
<h1>Welcome back</h1><p>Sign in to manage Vibezen Technology.</p>
<form method="post">@csrf
<label>Email address<input type="email" autocomplete="username" name="email" required autofocus></label>
<label>Password<input type="password" name="password" autocomplete="current-password" required></label>
<button class="primary">Sign in <img src="/cms/arrow-right.svg" alt=""></button>
</form><a href="/">Return to website</a>
@endsection
