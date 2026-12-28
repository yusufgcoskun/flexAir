{{-- resources/views/layouts/shop.blade.php --}}
@php
    use App\Services\TranslationService;

    $currentLocale = $currentLocale ?? 'en';

    $localeDisplay = [
        'en' => ['name' => 'English',    'flag' => '🇬🇧'],
        'tr' => ['name' => 'Türkçe',     'flag' => '🇹🇷'],
        'de' => ['name' => 'Deutsch',    'flag' => '🇩🇪'],
        'fr' => ['name' => 'Français',   'flag' => '🇫🇷'],
        'es' => ['name' => 'Español',    'flag' => '🇪🇸'],
        'ar' => ['name' => 'العربية',     'flag' => '🇸🇦'],
        'zh' => ['name' => '中文',        'flag' => '🇨🇳'],
        'ja' => ['name' => '日本語',      'flag' => '🇯🇵'],
        'ko' => ['name' => '한국어',      'flag' => '🇰🇷'],
        'ru' => ['name' => 'Русский',    'flag' => '🇷🇺'],
        'pt' => ['name' => 'Português',  'flag' => '🇵🇹'],
        'it' => ['name' => 'Italiano',   'flag' => '🇮🇹'],
        'nl' => ['name' => 'Nederlands', 'flag' => '🇳🇱'],
        'hi' => ['name' => 'हिन्दी',       'flag' => '🇮🇳'],
        'id' => ['name' => 'Indonesia',  'flag' => '🇮🇩'],
        'pl' => ['name' => 'Polski',     'flag' => '🇵🇱'],
    ];

    $hreflangLinks = $hreflangLinks ?? [];
    if (empty($hreflangLinks)) {
        $localeKeys = implode('|', array_keys(TranslationService::SERVER_LOCALES));
        $basePath = preg_replace('#^/(' . $localeKeys . ')(?=/|$)#', '', '/' . ltrim(request()->path(), '/')) ?: '/shop';
        $queryString = request()->getQueryString();
        $suffix = $queryString ? '?' . $queryString : '';

        $hreflangLinks['x-default'] = $basePath . $suffix;
        $hreflangLinks['en']        = $basePath . $suffix;

        foreach (array_keys(TranslationService::SERVER_LOCALES) as $loc) {
            $hreflangLinks[$loc] = '/' . $loc . $basePath . $suffix;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}" @if(in_array($currentLocale, ['ar'])) dir="rtl" @endif data-current-locale="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    @stack('meta_tags')
    <title>@yield('title', 'FlexAir Shop')</title>

    @foreach($hreflangLinks as $locale => $path)
        <link rel="alternate" class="" hreflang="{{ $locale }}" href="{{ url($path) }}" />
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800">

    {{-- DEDICATED CUSTOMER SHOP NAVBAR --}}
    @include('shop.components.navbar')

    {{-- MAIN SHOP CONTENT --}}
    <div class="flex-1">
        @yield('content')
    </div>

    {{-- MINIMAL SHOP FOOTER --}}
    <footer class="border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>&copy; {{ date('Y') }} FlexAir Technology. All Rights Reserved.</span>
            <a href="{{ url('/') }}" class="font-semibold text-blue-600 hover:text-blue-800">&larr; {{ __('Back to Site') }}</a>
        </div>
    </footer>

    @stack('scripts')

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        // Desktop Language Dropdown
        const langBtn  = document.getElementById('shop-lang-btn');
        const langMenu = document.getElementById('shop-lang-menu');
        if (langBtn && langMenu) {
            langBtn.addEventListener('click', e => {
                e.stopPropagation();
                langMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', e => {
                if (!langMenu.contains(e.target) && e.target !== langBtn) {
                    langMenu.classList.add('hidden');
                }
            });
        }

        // Mobile Menu Toggle
        const mobileBtn  = document.getElementById('shop-mobile-btn');
        const mobileMenu = document.getElementById('shop-mobile-menu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Sign Out -> Automatically Redirects to Main Site Index (/)
        document.querySelectorAll('.shop-logout-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                btn.disabled = true;
                try {
                    await fetch('/api/customer/logout', {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json' }
                    });
                } finally {
                    window.location.assign(@json(url('/')));
                }
            });
        });
    });
    </script>
</body>
</html>
