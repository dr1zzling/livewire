<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('panel')->middleware('auth')->group(function (){
    Route::get('/dashboard', function() {
        return view('backend.dashboard.index');;
    })->name('dashboard.index');
    
    Route::get('/genre', function() {
        return view('backend.genre.index');;
    })->name('genre.index');
});

Route::livewire('/post/create', 'pages::post.create');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
