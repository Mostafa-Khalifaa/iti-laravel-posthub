<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'PostHub') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    <!-- Newsreader + DM Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400;1,6..72,600&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="min-height:100vh; display:flex; align-items:center; justify-content:center; background:#FAF3E0; padding:2rem 1rem;">

    <div style="width:100%; max-width:400px;">
        {{-- Brand --}}
        <div style="text-align:center; margin-bottom:2rem;">
            <a href="/" style="text-decoration:none; font-family:'Newsreader',serif; font-style:italic; font-size:1.8rem; color:#708090; font-weight:600;">
                PostHub
            </a>
        </div>

        {{-- Card --}}
        <div style="background:#fff; border:1px solid #dde8ee; border-radius:12px; padding:2rem 2rem 1.75rem; box-shadow:0 2px 12px rgba(30,40,48,0.07);">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
