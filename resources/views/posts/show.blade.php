<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Post Info</h3>
            <p class="mb-2"><strong class="text-gray-700">Title:</strong> {{ $post->title }}</p>
            <p class="mb-1"><strong class="text-gray-700">Description:</strong></p>
            <p class="text-gray-600 bg-gray-50 p-4 rounded mb-4">{{ $post->content }}</p>
            <p class="text-sm text-gray-500"><strong class="text-gray-700">Created At:</strong> {{ $post->created_at->format('l \of F Y h:i:s A') }}</p>
            @if($post->image)
                <p class="text-sm text-gray-500"><strong class="text-gray-700">Post Image:</strong></p>
                <img src="{{ $post->image }}" alt="Current Image" style="max-height: 128px;" class="rounded shadow">
            @endif
        </div>

        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Post Creator Info</h3>
            <p class="mb-2"><strong class="text-gray-700">Name:</strong> {{ $post->author->name }}</p>
            <p class="mb-2"><strong class="text-gray-700">Email:</strong> {{ $post->author->email }}</p>
        </div>

        <!-- Comments Section -->
        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Comments ({{ $post->comments()->count() }})</h3>
            
            <div class="space-y-4 mb-6">
                @forelse($post->comments as $comment)
                    <div class="bg-gray-50 p-4 rounded border border-gray-100">
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-semibold text-gray-800">{{ $comment->user->name }}</span>
                            <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 text-sm mb-3">{{ $comment->body }}</p>
                        
                        <!-- Like for Comment -->
                        <form action="{{ route('comments.like', $comment->id) }}" method="POST">
                            @csrf
                            @php
                                $isCommentLiked = $comment->likes()->where('user_id', auth()->id())->exists();
                            @endphp
                            <button type="submit" class="flex items-center gap-1 text-xs {{ $isCommentLiked ? 'text-blue-600 font-bold' : 'text-gray-500' }} hover:text-blue-800 transition duration-150">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="{{ $isCommentLiked ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                                </svg>
                                <span>{{ $comment->likes()->count() }}</span>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">No comments yet. Be the first to comment!</p>
                @endforelse
            </div>

            <!-- Add Comment Form -->
            <form action="{{ route('comments.store', $post->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="body" class="block text-sm font-medium text-gray-700 mb-1">Add a Comment</label>
                    <textarea name="body" id="body" rows="3" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 mt-1 block w-full sm:text-sm border border-gray-300 rounded-md p-2" required placeholder="What are your thoughts?"></textarea>
                    @error('body')
                        <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                    @enderror
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm transition duration-150">
                        Post Comment
                    </button>
                </div>
            </form>
        </div>

    </div>
        </div>
    </div>
</x-app-layout>