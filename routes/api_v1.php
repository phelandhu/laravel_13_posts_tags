<?php

use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\TagController;
use App\Http\Resources\Api\V1\PostResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
Route::apiResource('tags', TagController::class);

Route::get('/stories', function () {
    $post = new PostController;
    return $post->index();
});

Route::get('/stories/{id}', function ($id) {
    dd($id);    
    $post = new PostController;
    return $post->show($id);
});
/*
Route::get('/stories', function () {
    return PostResource::collection(Post::with('tags:id,title,description')->where('is_active', true)->get());
});

Route::get('/stories/{id}', function ($id) {
    return new PostResource(Post::with('tags:id,title,description')->where('is_active', true)->findOrFail($id));
});
*/