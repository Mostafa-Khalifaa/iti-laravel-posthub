<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a paginated listing of all posts.
     */
    public function index(): AnonymousResourceCollection
    {
        $posts = Post::with('author')->latest()->paginate(10);

        return PostResource::collection($posts);
    }

    /**
     * Store a newly created post.
     */
    public function store(Request $request): PostResource
    {
        $validated = $request->validate([
            'title'   => ['required', 'min:3', 'unique:posts,title'],
            'content' => ['required', 'min:10'],
        ]);

        $validated['author_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('uploads', 'public');
        }

        $post = Post::create($validated);

        return new PostResource($post->load('author'));
    }

    /**
     * Display the specified post.
     */
    public function show(string $id): PostResource
    {
        $post = Post::with('author')->findOrFail($id);

        return new PostResource($post);
    }

    /**
     * Update the specified post.
     */
    public function update(Request $request, string $id): PostResource
    {
        $post = Post::findOrFail($id);

        $validated = $request->validate([
            'title'   => ['sometimes', 'required', 'min:3', 'unique:posts,title,' . $post->id],
            'content' => ['sometimes', 'required', 'min:10'],
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $post->getRawOriginal('image');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
            $validated['image'] = $request->file('image')->store('uploads', 'public');
        }

        $post->update($validated);

        return new PostResource($post->load('author'));
    }

    /**
     * Soft-delete the specified post.
     */
    public function destroy(string $id): JsonResponse
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully.',
        ]);
    }
}
