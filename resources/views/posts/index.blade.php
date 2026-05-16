<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('All Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">    <div class="mb-6 flex justify-between items-center">
        <a href="{{ route('posts.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow">Create Post</a>
        <a href="{{ route('posts.trashed') }}" class="text-red-600 hover:text-red-800 font-semibold underline">View Trashed Posts</a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Posted By</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created At</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($posts as $post)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $post->id }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if ($post->image)
                                <img src="{{ $post->image }}" alt="Post Image" style="width: 40px; height: 40px; object-fit: cover;" class="rounded shadow">
                            @else
                                <span class="text-xs text-gray-400">No image</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-sm font-medium text-gray-900">
                            <div style="max-width: 200px;" class="truncate" title="{{ $post->title }}">{{ $post->title }}</div>
                        </td>
                        <td class="px-4 py-4 text-sm text-gray-500">
                            <div style="max-width: 150px;" class="truncate" title="{{ $post->slug }}">{{ $post->slug }}</div>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $post->author->name }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $post->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-4 whitespace-nowrap text-sm font-medium space-x-1">
                            <a href="{{ route('posts.show', $post->id) }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white py-1 px-3 rounded text-xs">View</a>
                            <a href="{{ route('posts.edit', $post->id) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white py-1 px-3 rounded text-xs">Edit</a>

                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-1 px-3 rounded text-xs" onclick="return confirm('Are you sure you want to delete this post?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $posts->links() }}
    </div>

        </div>
    </div>
</x-app-layout>