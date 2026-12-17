<?php

use App\Http\Controllers\Api\V1\PostController;
use App\Http\Controllers\Api\V1\TagController;
use App\Http\Resources\Api\V1\PostResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
Route::apiResource('tags', TagController::class);
$page_ret_count = 10; // may change this up

Route::get('/hello', function () {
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

function getStoriesByTag($id, $page = 1) {
    // Get the ID of the tag, then get the posts associated with that tag
    // SELECT * FROM posts where id in (SELECT post_id FROM post_tag where tag_id = $id);
    $results = DB::query()
        ->select('posts.*', 'tags.title as tag_title', 'tags.description as tag_description')
        ->from('posts')
        ->join('post_tag', 'posts.id', '=', 'post_tag.post_id')
        ->join('tags', 'tags.id', '=', 'post_tag.tag_id')
        ->where('post_tag.tag_id', $id)
        ->where('posts.is_active', true)
        ->skip(($page - 1) * 10)
        ->take(10)
        ->get();
    return $results;
}

Route::get('/tags/stories/{id}', function ($id) {
    return getStoriesByTag($id, $page = 1);
});

Route::get('/tags/stories/{id}/{page}', function ($id, $page) {
    return getStoriesByTag($id, $page);
});
/*
Route::get('/stories', function () {
    return PostResource::collection(Post::with('tags:id,title,description')->where('is_active', true)->get());
});

Route::get('/stories/{id}', function ($id) {
    return new PostResource(Post::with('tags:id,title,description')->where('is_active', true)->findOrFail($id));
});
*/