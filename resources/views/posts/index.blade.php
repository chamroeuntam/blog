@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Blog Posts</h1>
    @include('includes.blog-post', ['posts' => $posts])
</div>
@endsection