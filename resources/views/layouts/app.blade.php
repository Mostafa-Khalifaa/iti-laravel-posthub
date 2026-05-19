<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="PostHub — A place for your writing">

    <title>{{ config('app.name', 'PostHub') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <!-- Fonts: Newsreader (editorial serif) + DM Sans (clean UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400;1,6..72,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height:100vh; display:flex; flex-direction:column;">

    @include('layouts.navigation')

    @isset($header)
        <div class="page-header">
            <div class="max-w-7xl mx-auto px-5 sm:px-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    {{-- Flash messages --}}
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-5 sm:px-8 pt-4">
            @if(session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    {{ session('error') }}
                </div>
            @endif
        </div>
    @endif

    <main class="max-w-7xl mx-auto px-5 sm:px-8 pb-16 flex-1 w-full">
        {{ $slot }}
    </main>

    <footer style="border-top: 1px solid #dde8ee; padding: 1.25rem 2rem; display:flex; justify-content:space-between; align-items:center; font-size:0.8rem; color:#8a9aaa;">
        <span style="font-family:'Newsreader',serif; font-style:italic; font-size:0.95rem; color:#708090;">PostHub</span>
        <span>&copy; {{ date('Y') }} — All rights reserved</span>
    </footer>

</body>
</html>
