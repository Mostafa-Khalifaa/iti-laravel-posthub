@extends('layouts.master')

@section('content')

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Post Info</h3>
            <p class="mb-2"><strong class="text-gray-700">Title:</strong> {{ $post->title }}</p>
            <p class="mb-1"><strong class="text-gray-700">Description:</strong></p>
            <p class="text-gray-600 bg-gray-50 p-4 rounded mb-4">{{ $post->content }}</p>
            <p class="text-sm text-gray-500"><strong class="text-gray-700">Created At:</strong> {{ $post->created_at->format('l \of F Y h:i:s A') }}</p>
        </div>

        <div class="bg-white p-6 rounded shadow border border-gray-200">
            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Post Creator Info</h3>
            <p class="mb-2"><strong class="text-gray-700">Name:</strong> {{ $post->author->name }}</p>
            <p class="mb-2"><strong class="text-gray-700">Email:</strong> {{ $post->author->email }}</p>
        </div>
    </div>

@endsection