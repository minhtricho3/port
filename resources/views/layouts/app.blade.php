<!DOCTYPE html>
<html lang="vi" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio cá nhân của Đặng Minh Trí (Tri Dang) — Đam mê Code, Bảo mật và An ninh mạng.">
    <link rel="icon" type="image/x-icon" href="/favicon.ico?v=3">
    <link rel="shortcut icon" type="image/x-icon" href="/favicon.ico?v=3">
    <link rel="apple-touch-icon" href="/images/avt.jpg?v=3">
    <title>@yield('title', 'Tri Dang — Đặng Minh Trí | Code & Cybersecurity Portfolio')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#060a12] font-sans text-slate-200 antialiased selection:bg-emerald-500/30">
    {{-- Ambient background effects --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="cyber-grid absolute inset-0 opacity-70"></div>
        <div class="animate-pulse-slow absolute -top-32 left-1/4 h-96 w-96 rounded-full bg-emerald-500/15 blur-[120px]"></div>
        <div class="animate-pulse-slow absolute top-1/3 -right-24 h-[28rem] w-[28rem] rounded-full bg-cyan-500/12 blur-[130px]"></div>
        <div class="absolute bottom-0 left-1/3 h-80 w-80 rounded-full bg-indigo-500/10 blur-[120px]"></div>
    </div>

    {{-- Toast notification container --}}
    <div id="toast-container" class="pointer-events-none fixed right-5 bottom-5 z-50 flex flex-col gap-2.5"></div>

    @if (session('success'))
        <div id="flash-toast-data" data-message="{{ session('success') }}" data-type="success" class="hidden"></div>
    @elseif ($errors->any())
        <div id="flash-toast-data" data-message="{{ $errors->first() }}" data-type="error" class="hidden"></div>
    @endif

    @yield('content')
</body>
</html>
