<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostTagController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-tags', [PostTagController::class, 'test']);
Route::get('/sync-tags', [PostTagController::class, 'syncTags']);

Route::resource('tags', TagController::class);
Route::resource('posts', PostController::class);
