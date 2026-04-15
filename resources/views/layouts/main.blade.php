<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Nebula Lab') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-[#02040f] text-slate-100 antialiased">
    <div class="fixed inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(56,189,248,0.18),_transparent_24%),radial-gradient(circle_at_bottom_right,_rgba(168,85,247,0.16),_transparent_20%),linear-gradient(180deg,#02040f_0%,#080a16_45%,#04050c_100%)] pointer-events-none"></div>
    <div class="fixed inset-0 pointer-events-none starfield"></div>
    <div class="fixed inset-0 pointer-events-none starfield-sm"></div>
    <div class="fixed inset-0 pointer-events-none starfield-lg"></div>
    <div class="relative z-10">
        @yield('content')
    </div>
</body>
</html>