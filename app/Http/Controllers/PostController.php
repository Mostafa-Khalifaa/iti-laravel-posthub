<?php

namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\User;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Support\Facades\Storage;
class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('author')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users= User::all();
        return view('posts.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('uploads','public');
        }

        $post = Post::create($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Post created');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::with('author')->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $post = Post::findOrFail($id);
        $users = User::all();
        return view('posts.edit', compact('post', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, string $id)
    {
       $post = Post::findOrFail($id);
       
        $validated = $request->validated();

        if ($request->hasFile('image')) {
            $oldImage = $post->getRawOriginal('image');
            if ($oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
            $validated['image'] = $request->file('image')->store('uploads', 'public');
        }

        $post->update($validated);

        return redirect()->route('posts.show', $post)->with('success', 'Post updated');
    }

    /**
     * Remove the specified resource from storage.
     */
     public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Post deleted');
    }

    /**
     * Display a listing of the trashed resources.
     */
    public function trashed()
    {
        $posts = Post::onlyTrashed()->with('author')->paginate(10);
        return view('posts.trashed', compact('posts'));
    }

    /**
     * Restore the specified resource from storage.
     */
    public function restore(string $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return redirect()->route('posts.trashed')->with('success', 'Post restored successfully.');
    }

    /**
     * Permanently remove the specified resource from storage.
     */
    public function forceDelete(string $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        //تجاهل الـ Accessor خالص
        $imagePath = $post->getRawOriginal('image');
        if($imagePath){
            Storage::disk('public')->delete($imagePath);
        }

        $post->forceDelete();

        return redirect()->route('posts.trashed')->with('success', 'Post permanently deleted.');
    }
}
