<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="Jatin Rathod — Laravel Developer + AI Product Builder. A portfolio explored like an operating system: boot sequence, draggable apps, terminal, projects and ORBIT assistant.">
        <meta name="theme-color" content="#030812">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Jatin OS">
        <meta property="og:title" content="Jatin Rathod — Laravel Developer + AI Product Builder">
        <meta property="og:description" content="A portfolio explored like an operating system: terminal, projects, analytics and an AI guide, built with Laravel, Inertia and React.">
        <meta property="og:url" content="{{ config('app.url') }}">
        <meta property="og:image" content="{{ rtrim(config('app.url'), '/') }}/images/jatin.jpg">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="Jatin Rathod — Laravel Developer + AI Product Builder">
        <meta name="twitter:description" content="A portfolio explored like an operating system, built with Laravel, Inertia and React.">
        <meta name="twitter:image" content="{{ rtrim(config('app.url'), '/') }}/images/jatin.jpg">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: #030812;
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        <x-inertia::head>
            <title>{{ config('app.name', 'Jatin OS') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
