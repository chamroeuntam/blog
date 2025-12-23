@extends('layouts.app')

@section('content')
<div class="min-vh-100">
    <main class="container py-5">
        <article>
            <!-- Featured Image -->
            <div class="w-100 rounded-3 overflow-hidden shadow mb-4" style="height: auto;">
                <img
                    alt="Featured image for the blog post"
                    class="w-100 h-100 object-fit-cover transition"
                    style="transition: transform .3s;"
                    onmouseover="this.style.transform='scale(1.05)';"
                    onmouseout="this.style.transform='scale(1)';"
                    src="{{ $post->image ? asset('storage/' . $post->image) : asset('storage/images/default-img.png') }}"
                />
            </div>

            <!-- Title, Category, Meta -->
            <div class="mb-4">
                <span class="badge bg-primary bg-opacity-10 text-primary fw-medium rounded-pill px-3 py-2">
                    {{ $post->category ?? 'Uncategorized' }}
                </span>
                <h1 class="display-4 fw-bold text-dark mt-3 mb-2">
                    {{ $post->title }}
                </h1>

                <!-- Author and Meta -->
                <div class="d-flex align-items-center text-muted small mb-2">
                    <div class="d-flex align-items-center me-3">
                        <img
                            alt="{{ $post->user->name ?? 'Unknown' }}'s avatar"
                            class="rounded-circle me-2 object-fit-cover"
                            width="40" height="40"
                            src="{{ $post->user?->avatar ? asset('storage/' . $post->user->avatar) : asset('storage/images/default-avt.png') }}"
                        />
                        <span class="fw-medium text-dark">
                            {{ $post->user->name ?? 'Unknown' }}
                        </span>
                    </div>
                    <span class="mx-2">·</span>
                    <time datetime="{{ $post->created_at }}">
                        {{ \Carbon\Carbon::parse($post->created_at ?? $post->date)->toFormattedDateString() }}
                    </time>
                </div>
            </div>

            <!-- Post Content -->
            <div class="mt-4 mb-5">
                <div class="lh-lg fs-5 text-dark">
                    {!! $post->content !!}
                </div>
            </div>
        </article>

        <!-- Comments Section -->
        {{-- 
        <section class="mt-5">
            <h2 class="h4 fw-bold mb-4">Comments ({{ $post->comments->count() }})</h2>
            <div class="mb-3">
                @forelse ($post->comments as $comment)
                    <div class="d-flex mb-4">
                        <img
                            alt="{{ $comment->user->name ?? 'User' }}'s avatar"
                            class="rounded-circle me-3"
                            width="40" height="40"
                            src="{{ $comment->user?->avatar ? asset('storage/' . $comment->user->avatar) : asset('storage/images/default-avt.png') }}"
                        />
                        <div>
                            <div class="d-flex align-items-baseline mb-1">
                                <h5 class="fw-bold mb-0 me-2 text-dark">
                                    {{ $comment->user->name ?? 'User' }}
                                </h5>
                                <span class="text-muted small">
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="mb-0">{{ $comment->body }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">No comments yet.</p>
                @endforelse
            </div>
        </section>
        --}}

        <!-- Leave a Comment -->
        <section class="mt-5">
            <h2 class="h4 fw-bold mb-4">Leave a Comment</h2>

            @auth
                <div class="d-flex align-items-start mb-4">
                    <img
                        alt="{{ Auth::user()->name }}'s avatar"
                        class="rounded-circle me-3 object-fit-cover"
                        width="32" height="32"
                        src="{{ Auth::user()?->avatar ? asset('storage/' . Auth::user()->avatar) : asset('storage/images/default-avt.png') }}"
                    />
                    <div class="flex-grow-1">
                        {{-- Change route to your actual comment store route --}}
                        {{-- <form action="{{ route('comments.store', $post->id) }}" method="POST"> --}}
                        <form action="#" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea
                                    class="form-control"
                                    id="comment"
                                    name="comment"
                                    placeholder="Write your comment here..."
                                    rows="4"
                                    required
                                ></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary px-4" type="submit">
                                    Post Comment
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <p class="text-muted">
                    Please <a href="{{ route('login') }}">log in</a> to post a comment.
                </p>
            @endauth
        </section>
    </main>
</div>
@endsection
