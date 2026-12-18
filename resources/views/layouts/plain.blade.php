<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Neon Horizon Fest 2026</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;500&family=Imbue:opsz,wght@10..100,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
    <script>document.documentElement.classList.add('js')</script>
</head>
<body>
    <header class="site-head">
        <a class="brand" href="{{ route('home') }}">Neon Horizon</a>
        @include('layouts.nav')
    </header>
    @yield('content')
    <script>
        // Entrance on scroll; anything not observed (no JS) stays visible.
        const seen = new IntersectionObserver(es => es.forEach(e => e.isIntersecting && (e.target.classList.add('in'), seen.unobserve(e.target))));
        document.querySelectorAll('.rise').forEach(el => seen.observe(el));
    </script>
</body>
</html>
