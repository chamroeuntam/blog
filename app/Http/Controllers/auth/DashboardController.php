<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        $posts = Post::where('user_id', Auth::id())->latest()->take(10)->get();
        return view('auth.dashboard', compact('posts'));
        
    }
    public function stats()
    {
        $user = Auth::user();

        $totalPosts = Post::where('user_id', $user->id)->count();
        $publishedPosts = Post::where('user_id', $user->id)->where('is_published', true)->count();

        return [
            'total' => $totalPosts,
            'published' => $publishedPosts,
        ];
    }

    public function posts()
    {
        $user = Auth::user();
        $posts = Post::where('user_id', $user->id)->latest()->take(10)->get();

        return view('auth.dashboard', compact('posts'));
    }



}
