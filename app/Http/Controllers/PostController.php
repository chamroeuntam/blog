<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by search term
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $posts = $query->latest()->paginate(9);

        // Example: Most viewed posts as popular (you can adjust this logic)
        $popularPosts = Post::orderByDesc('views')->take(3)->get();

        return view('posts.index', compact('posts', 'popularPosts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function show(Post $post)
    {
        return view('posts.detail', compact('post'));
    }

    public function store(Request $req)
    {
        $validated = $req->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|max:100',
            'featured_image' => 'nullable|image|max:2048',
        ]);

        // Generate base slug
        $baseSlug = Str::slug($validated['title'], '-');
        $slug = $baseSlug;
        $i = 1;

        // Ensure slug uniqueness
        while (Post::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $i++;
        }

        $data = [
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category' => $validated['category'] ?? null,
            'slug' => $slug,
            'user_id' => Auth::id() ?? null,
        ];

        if ($req->hasFile('featured_image') && $req->file('featured_image')->isValid()) {
            $path = $req->file('featured_image')->store('posts', 'public');
            $data['image'] = $path; // like "posts/filename.jpg"
        }

        Post::create($data);

        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }

    public function suggest(Request $request)
    {
        $search = $request->input('q');
        $suggestions = \App\Models\Post::where('title', 'like', '%' . $search . '%')
            ->where('title', '!=', $search)
            ->limit(5)
            ->get(['title', 'image']);

        $suggestions = $suggestions->map(function($post) {
            return [
                'title' => $post->title,
                'image' => $post->image 
                    ? asset('storage/' . $post->image)
                    : asset('storage/images/default-img.png'),
            ];
        });

        return response()->json($suggestions);
    }

    

}