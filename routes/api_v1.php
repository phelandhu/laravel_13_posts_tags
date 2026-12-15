<?php

use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\TagController;
use App\Http\Resources\Api\V1\PostResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
Route::apiResource('tags', TagController::class);

Route::get('/', function () {
    return "Hello API V1";
});

Route::get('/stories', function () {
    $post = new PostController;
    return $post->index();
});

Route::get('/stories/{id}', function ($id) {
    $post = Post::find($id);
    return $post;
});


Route::get('/tags/stories/{id}', function ($id) {
    // Get the ID of the tag, then get the posts associated with that tag
    // SELECT * FROM posts where id in (SELECT post_id FROM post_tag where tag_id = $id);
    return "Hello API - $id";

});

/*
Route::get('/stories', function () {
    return PostResource::collection(Post::with('tags:id,title,description')->where('is_active', true)->get());
});

Route::get('/stories/{id}', function ($id) {
    return new PostResource(Post::with('tags:id,title,description')->where('is_active', true)->findOrFail($id));
});
*/