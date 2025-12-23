<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\auth\DashboardController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/profile', function() {
    return view('auth.profile');
})->name('auth.profile')->middleware('auth');
Route::put('/profile', function() {
    $user = Auth::user();
    $user->name = request('name');
    if (request()->hasFile('avatar') && request()->file('avatar')->isValid()) {
        $user->avatar = request()->file('avatar')->store('avatars', 'public');
    }
    $user->save();
    return redirect()->route('auth.profile')->with('success', 'Profile updated successfully!');
})->name('auth.profile.update')->middleware('auth');


//prefix routes
Route::prefix('posts')->group(function(){
    Route::get('/suggest', [PostController::class, 'suggest'])->name('posts.suggest');
    Route::get('/', [PostController::class, 'index'])->name('posts.index');
    Route::get('/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/', [PostController::class, 'store'])->name('posts.store');
    Route::get('/{post}', [PostController::class, 'show'])->name('posts.detail');
});


//dashboard
Route::prefix('dashboard')->group(function(){
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::delete('/profile', [DashboardController::class, 'deleteAccount'])->name('dashboard.profile.delete');
});