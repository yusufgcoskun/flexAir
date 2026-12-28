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
        #alertContainer { z-index: 120; }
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

    {{-- SAĞ ÜST BİLDİRİM BİLEŞENİ (Admin users.blade ile birebir aynı) --}}
    @include('components.alert')

    <script>
    window.showAlert = function (type, message) {
        if (Array.isArray(message)) {
            message.forEach(msg => window.showAlert(type, msg));
            return;
        }

        const container = document.getElementById('alertContainer');
        if (!container) return;

        const options = {
            success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-700', icon: '✓' },
            error:   { bg: 'bg-red-50',   border: 'border-red-200',   text: 'text-red-700',   icon: '⚠' },
            info:    { bg: 'bg-blue-50',  border: 'border-blue-200',  text: 'text-blue-700',  icon: 'ℹ' },
        };

        const selected = options[type] || options.info;
        const alertBox = document.createElement('div');
        alertBox.className = `rounded-xl border p-4 shadow-lg ${selected.bg} ${selected.border} ${selected.text} flex items-start gap-3 opacity-0 transform transition-all duration-300`;

        const iconSpan = document.createElement('span');
        iconSpan.className = 'text-lg font-bold mt-0.5';
        iconSpan.textContent = selected.icon;

        const textDiv = document.createElement('div');
        textDiv.className = 'text-sm leading-relaxed';
        textDiv.textContent = message;

        alertBox.append(iconSpan, textDiv);

        container.classList.remove('hidden');
        container.appendChild(alertBox);
        requestAnimationFrame(() => alertBox.classList.remove('opacity-0'));

        let remaining = 4000;
        let startTime = Date.now();

        const removeAlert = () => {
            alertBox.classList.add('opacity-0');
            setTimeout(() => {
                alertBox.remove();
                if (!container.children.length) {
                    container.classList.add('hidden');
                }
            }, 200);
        };

        let timer = setTimeout(removeAlert, remaining);

        alertBox.addEventListener('mouseenter', () => {
            clearTimeout(timer);
            remaining -= Date.now() - startTime;
        });

        alertBox.addEventListener('mouseleave', () => {
            startTime = Date.now();
            timer = setTimeout(removeAlert, Math.max(remaining, 0));
        });
    };

    window.parseApiError = function (result, fallback = @json(__('An error occurred. Please try again later.'))) {
        if (!result) return [fallback];
        if (typeof result === 'string') return [result];
        if (result.errors) {
            return Object.values(result.errors).flat();
        }
        if (result.message) return [result.message];
        if (result.error) return [result.error];
        return [fallback];
    };
    </script>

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

        // All Categories Mega Menu Toggle
        const allCatsBtn   = document.getElementById('all-cats-btn');
        const allCatsPanel = document.getElementById('all-cats-panel');
        if (allCatsBtn && allCatsPanel) {
            allCatsBtn.addEventListener('click', e => {
                e.stopPropagation();
                allCatsPanel.classList.toggle('hidden');
            });
            document.addEventListener('click', e => {
                if (!allCatsPanel.contains(e.target) && !allCatsBtn.contains(e.target)) {
                    allCatsPanel.classList.add('hidden');
                }
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') allCatsPanel.classList.add('hidden');
            });
        }

        window.toggleMobileCatSub = function (id, btn) {
            const sub = document.getElementById(id);
            if (!sub) return;
            sub.classList.toggle('hidden');
            const svg = btn?.querySelector('svg');
            if (svg) svg.classList.toggle('rotate-180', !sub.classList.contains('hidden'));
        };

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
