@extends('layouts.app')

@section('content')
<style>
.card-post {
    border: none;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    height: 100%;
    display: flex;
    flex-direction: column;
}

.card-post:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 16px rgba(30,64,175,0.15);
}

.card-post img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.card-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 1rem;
}

.card-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #1f2937;
}

.card-title:hover {
    color: #2563eb;
    text-decoration: underline;
}

.card-category {
    color: #3b82f6;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.card-meta {
    margin-top: auto;
    font-size: 0.85rem;
    color: #6b7280;
}
</style>

<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            @include('includes.sidebar')
            @include('includes.category')
        </div>
    </div>
    <div class="row">
        @forelse($posts as $post)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card card-post h-100">
                    <a href="{{ route('posts.detail', $post->id) }}">
                        <img src="{{ $post->image ? asset('storage/' . $post->image) : asset('storage/images/default-img.png') }}"
                             alt="{{ $post->title }}"
                             loading="lazy">
                    </a>
                    <div class="card-body">
                        <div class="card-category">
                            {{ $post->category ?? 'Uncategorized' }}
                        </div>
                        <a href="{{ route('posts.detail', $post->id) }}" class="card-title subtle-light text-decoration-none">
                            {{ \Illuminate\Support\Str::limit($post->title, 70) }}
                        </a>
                        <p class="subtle-light mb-2" style="font-size: 0.95rem;">
                            {{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 100) }}
                        </p>
                        <div class="card-meta">
                            By {{ Auth::user()->name ?? 'Unknown' }} •
                            {{ \Carbon\Carbon::parse($post->created_at)->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">No posts available.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
