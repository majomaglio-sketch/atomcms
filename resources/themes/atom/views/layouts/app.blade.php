<!DOCTYPE html>
<html class="w-full min-h-full app {{ $settings->get('cms_color_mode') }}" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ __('meta.description', ['name' => $settings->get('hotel_name')]) }}" />
    <meta name="keywords" content="{{ __('meta.keywords', ['name' => $settings->get('hotel_name'), 'url' => config('app.url')]) }}" />
    <meta name="robots" content="index, follow">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta http-equiv="x-dns-prefetch-control" content="on">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta itemprop="name" content="{{ $settings->get('hotel_name') }}">
    <meta itemprop="description" content="{{ __('meta.description', ['name' => $settings->get('hotel_name')]) }}">
    <meta itemprop="image" content="{{ asset('images/app_summary_image.png') }}">

    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings->get('hotel_name') }}">
    <meta property="og:title" content="{{ $settings->get('hotel_name') }}">
    <meta property="og:description" content="{{ __('meta.description', ['name' => $settings->get('hotel_name')]) }}">
    <meta property="og:image" content="{{ asset('images/app_summary_image.png') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="{{ url()->current() }}">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $settings->get('hotel_name') }}">
    <meta name="twitter:description" content="{{ __('meta.description', ['name' => $settings->get('hotel_name')]) }}">
    <meta name="twitter:image" content="{{ asset('images/app_summary_image.png') }}">
    <meta name="twitter:site" content="{{ __('meta.twitter') }}">

    <title>{{ $settings->get('hotel_name') }} - @stack('title')</title>

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    
    <link rel="icon" type="image/png" sizes="18x17" href="{{ asset('images/bobba/Icon24.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    
    @if (config('services.turnstile.enabled'))@turnstileScripts()@endif

    @if (config('sentry.dsn'))<script src="https://js.sentry-cdn.com/06998e4b6cace292c6d5ac3fb05698e7.min.js" crossorigin="anonymous"></script>@endif

    @stack('scripts')

    @vite(sprintf('resources/themes/%s/css/app.css', $settings->get('theme')))
    @vite(sprintf('resources/themes/%s/js/app.js', $settings->get('theme')))
</head>

<body class="overflow-x-hidden min-h-screen font-sans" style="background: linear-gradient(180deg, #2fbbfc00 0%, var(--theme-color) 100%), url('{{ asset('images/bobba/summerloading.png') }}'); background-size: cover;">
    <x-messages.debug-message />

    <x-messages.flash-messages />

    <main id="app">
        <x-header.base />

        @auth
            <x-navigation.base />
        @endauth

        <x-container>
            @yield('content')
        </x-container>
    </main>

    <x-footer />

    {{-- Bobba Theme Color Notification --}}
    <div id="slide-notification" class="bobba-card fixed left-6 bottom-6 text-white text-xs p-4 rounded-lg shadow-lg z-[1000] notif-anim" style="display:none;">
        {{ __('Theme color changed successfully!') }}
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@4.0/dist/fancybox.umd.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="//unpkg.com/@popperjs/core@2"></script>

    {{-- Bobba Theme Color Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const colorButtons = document.querySelectorAll('.color-btn');
            const root = document.documentElement;
            const slideNotif = document.getElementById('slide-notification');
            const avatarDiv = document.querySelector('.bobba-avatar[data-theme-bg]');
            const stickyYanis = document.getElementById('sticky-yanis');

            const hexToRgba = (hex, alpha) => {
                if (!hex || hex.length < 7) return '';
                const r = parseInt(hex.slice(1, 3), 16);
                const g = parseInt(hex.slice(3, 5), 16);
                const b = parseInt(hex.slice(5, 7), 16);
                return `rgba(${r}, ${g}, ${b}, ${alpha})`;
            };

            const showNotification = () => {
                if (!slideNotif) return;
                slideNotif.style.display = 'block';
                slideNotif.classList.remove('hide');
                slideNotif.classList.add('show');
            };

            const hideNotification = () => {
                if (!slideNotif) return;
                slideNotif.classList.remove('show');
                slideNotif.classList.add('hide');
            };

            const applyColor = (color) => {
                root.style.setProperty('--theme-color', color);
                document.body.style.background = `linear-gradient(180deg, #2fbbfc00 0%, ${color} 100%), url('{{ asset('images/bobba/summerloading.png') }}')`;
                document.body.style.backgroundSize = 'cover';
                localStorage.setItem('themeColor', color);
                if (avatarDiv) avatarDiv.style.backgroundColor = color;
                if (stickyYanis) stickyYanis.style.backgroundColor = hexToRgba(color, 0.62);
            };

            const savedColor = localStorage.getItem('themeColor');
            if (savedColor) applyColor(savedColor);

            colorButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const newColor = button.getAttribute('data-color');
                    if (newColor) {
                        applyColor(newColor);
                        showNotification();
                        setTimeout(hideNotification, 3000);
                    }
                });
            });
        });
    </script>
</body>
</html>
