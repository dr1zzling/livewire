<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('panel')->middleware('auth')->group(function (){
    Route::get('/dashboard', function() {
        return view('backend.dashboard.index');;
    });
});

Route::livewire('/post/create', 'pages::post.create');
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
