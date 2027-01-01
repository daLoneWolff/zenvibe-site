@extends('layouts.public')
@section('content')
<section class="intro"><div class="wrap"><nav class="crumb" aria-label="Breadcrumb"><a href="/">Home</a> › <span>{{$page->content[0]??$page->label}}</span></nav><h1>{{$page->content[0]??$page->label}}</h1></div></section>
@endsection
