<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AmanahZis — ZISWAF Privacy-First')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-full flex flex-col bg-surface text-ink font-sans antialiased selection:bg-primary selection:text-white">
    @hasSection('navbar')
    @yield('navbar')
    @else
    <x-navbar-donatur />
    @endif

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    @hasSection('footer')
    @yield('footer')
    @else
    <x-footer />
    @endif
</body>

</html>