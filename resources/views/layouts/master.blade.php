<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'PostHub') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">

<nav class="bg-gray-800 p-4 shadow-md">
    <div class="max-w-7xl mx-auto flex items-center justify-start space-x-6">
        <strong class="text-white text-xl">Blog</strong>
        <a href="{{ route('posts.index') }}" class="text-gray-300 hover:text-white transition">All Posts</a>
    </div>
</nav>

<div class="max-w-7xl mx-auto p-6 mt-6">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

</div>

</body>
</html>