<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;

class ApiPostController extends Controller
{

    public function index()
    {
        $posts = Post::with('author')->paginate(10);
        return PostResource::collection($posts);
    }

    public function store(Request $request)
    {
         $request->validate([
            'title'     => ['required', 'min:3', 'unique:posts,title'],
            'content'   => ['required', 'min:10'],
        ]);

        $post = Post::create([
            'title'     => $request->title,
            'content'   => $request->content,
            'author_id' => auth()->id(),
        ]);

        $postWithAuthor = Post::with('author')->find($post->id);
        return new PostResource($postWithAuthor);
    }


    public function show(string $id)
    {
        $post = Post::with('author')->findOrFail($id);
        return new PostResource($post);
    }

   
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
