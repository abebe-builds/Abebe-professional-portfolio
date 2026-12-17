<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#F5F4F0">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <title inertia>{{ config('app.name', 'Abebe Getachew') }}</title>
        <meta inertia="description" name="description" content="Abebe Getachew — Aspiring Software Engineer and Full-Stack Developer focused on PHP, Laravel, Vue.js, JavaScript, and MySQL.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ config('portfolio.owner.name', 'Abebe Getachew') }}">
        <meta inertia="og:title" property="og:title" content="{{ config('portfolio.owner.name', 'Abebe Getachew') }} — Software Engineer & Full-Stack Developer">
        <meta inertia="og:description" property="og:description" content="Aspiring Software Engineer and Full-Stack Developer at Wollo University (KIOT), building structured web applications with Laravel, Vue.js, PHP, JavaScript, and MySQL.">
        <meta property="og:image" content="{{ asset('images/abebe-portrait.jpg') }}">
        <meta name="twitter:card" content="summary_large_image">

        <script>
            (() => {
                try {
                    const stored = localStorage.getItem('abebe-theme');
                    if (stored === 'dark') {
                        document.documentElement.classList.add('dark');
                        const meta = document.querySelector('meta[name="theme-color"]');
                        if (meta) {
                            meta.setAttribute('content', '#111110');
                        }
                    }
                } catch {
                    // Ignore storage restrictions
                }
            })();
        </script>

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        @inertiaHead
    </head>
    <body class="min-h-screen bg-canvas font-sans text-ink antialiased selection:bg-signal/15 selection:text-ink">
        @inertia
    </body>
</html>
