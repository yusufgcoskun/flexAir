{{-- resources/views/layouts/frontend.blade.php --}}
@php
    use App\Services\TranslationService;

    $currentLocale = $currentLocale ?? 'en';
    $pageForLocale = $pageForLocale ?? ($page ?? null);
    $originalPage  = $originalPage ?? ($page ?? null);

    // hreflang için: orijinal slug + her server-side dilin slug'ı
    $hreflangLinks = $hreflangLinks ?? [];
    if ($originalPage) {
        $hreflangLinks['x-default'] = '/' . ltrim($originalPage->slug, '/');
        $hreflangLinks['en']        = '/' . ltrim($originalPage->slug, '/');

        $translations = $originalPage->translations()
            ->where('status', 'done')
            ->get(['locale', 'slug']);

        foreach ($translations as $t) {
            $hreflangLinks[$t->locale] = '/' . $t->locale . '/' . ltrim($t->slug, '/');
        }
    } elseif (empty($hreflangLinks)) {
        $localeKeys = implode('|', array_keys(TranslationService::SERVER_LOCALES));
        $basePath = preg_replace('#^/(' . $localeKeys . ')(?=/|$)#', '', '/' . ltrim(request()->path(), '/')) ?: '/';

        $hreflangLinks['x-default'] = $basePath;
        $hreflangLinks['en']        = $basePath;

        foreach (array_keys(TranslationService::SERVER_LOCALES) as $loc) {
            $hreflangLinks[$loc] = '/' . $loc . ($basePath === '/' ? '' : $basePath);
        }
    }

    // Dil seçici için: locale kodu => görünen isim + bayrak emoji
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

    $homePage = \App\Models\Page::where('slug', 'home')
        ->orWhere('slug', '/')
        ->orWhere('template', 'home')
        ->first();

    if ($homePage && $currentLocale !== 'en') {
        $homeTranslation = $homePage->translations()
            ->where('locale', $currentLocale)
            ->where('status', 'done')
            ->first();
        $homeHref = $homeTranslation
            ? url('/' . $currentLocale . '/' . ltrim($homeTranslation->slug, '/'))
            : '/';
    } else {
        $homeHref = '/';
    }

    // Müşteri oturum kontrolü (hem /shop hem tüm diğer ön yüz sayfalarında çalışır)
    $loggedInCustomer = $customer ?? null;
    if (! $loggedInCustomer) {
        $customerToken = request()->bearerToken() ?: request()->cookie('customer_token');
        if ($customerToken) {
            try {
                $customerGuard = auth('customer');
                $customerGuard->setToken($customerToken);
                if ($customerGuard->getPayload()->get('role') === 'customer') {
                    $resolvedCustomer = $customerGuard->user();
                    if ($resolvedCustomer && $resolvedCustomer->is_active) {
                        $loggedInCustomer = $resolvedCustomer;
                    }
                }
            } catch (\Throwable $e) {
                $loggedInCustomer = null;
            }
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $currentLocale }}" @if(in_array($currentLocale, ['ar'])) dir="rtl" @endif data-original-slug="{{ $originalPage->slug ?? '' }}" data-current-locale="{{ $currentLocale }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    @stack('meta_tags')
    <title>@yield('title', $title ?? 'FlexAir Technology')</title>

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-VQV2V0LWY9"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-VQV2V0LWY9');
    </script>

    {{-- hreflang etiketleri --}}
    @foreach($hreflangLinks as $locale => $path)
    <link rel="alternate" hreflang="{{ $locale }}" href="{{ url($path) }}" />
    @endforeach

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')

    <style>

        /* Dil seçici dropdown */
        #lang-switcher { position: relative; }
        #lang-switcher-menu a, #lang-switcher-menu button {
            display: flex; align-items: center; gap: 8px; width: 100%;
            padding: 8px 10px; border-radius: 8px; font-size: 14px;
            color: #374151; text-decoration: none; text-align: left;
            background: none; border: none; cursor: pointer;
        }
        #lang-switcher-menu { display: none; }
        #lang-switcher-menu.open { display: block; }

        /* Menü içi özel ince kaydırma çubuğu (Premium görünüm için) */
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 8px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        #lang-switcher-menu a:hover, #lang-switcher-menu button:hover { background: #eff6ff; color: #2563eb; }
        #lang-switcher-menu .active-locale { background: #eff6ff; color: #2563eb; font-weight: 600; }
        #i18n-banner {
            display: none; background: #2563eb; color: #fff; text-align: center;
            font-size: 13px; padding: 8px 16px; position: relative; z-index: 90;
        }
        #i18n-banner a { text-decoration: underline; font-weight: 600; color: #fff; }
        #i18n-loading { display: none; }
        #i18n-loading.active { display: inline-flex; }
        /* Çarpıcı Shop Butonu */
        .flexair-shop-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 16px 8px 10px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 55%, #0284c7 100%);
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 600;
            border-radius: 12px; /* Dil seçici butonun rounded-xl yapısıyla tam uyumlu */
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.28), inset 0 1px 1px rgba(255, 255, 255, 0.35);
            overflow: hidden;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .flexair-shop-btn:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 55%, #0369a1 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(37, 99, 235, 0.38);
        }

        /* Üzerinden geçen hafif ışık efekti (shimmer) */
        .flexair-shop-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            animation: shopShimmer 4s infinite;
        }

        @keyframes shopShimmer {
            0%, 65% { left: -120%; }
            100% { left: 160%; }
        }

        /* İkon kutusu */
        .flexair-shop-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            backdrop-filter: blur(4px);
            transition: all 0.2s ease;
        }

        .flexair-shop-btn:hover .flexair-shop-icon {
            background: #ffffff;
            color: #2563eb;
        }

        /* Sağdaki canlı mavi/turkuaz nokta */
        .flexair-shop-dot {
            width: 6px;
            height: 6px;
            border-radius: 9999px;
            background: #bae6fd;
            box-shadow: 0 0 6px rgba(255, 255, 255, 0.9);
        }

        @keyframes shopPulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(1.35); }
        }
    </style>
</head>
<body class="bg-slate-50 text-gray-800">

    {{-- AD-HOC ÇEVİRİ BİLDİRİM ÇUBUĞU (client-side çeviri yapıldıysa görünür) --}}
    <div id="i18n-banner">
        <span id="i18n-banner-text"></span>
        &nbsp;·&nbsp;
        <a href="#" id="i18n-revert-btn">Back to English</a>
    </div>

    {{-- NAV --}}
    <header class="relative z-[100]">
        <nav id="navbar" class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    
                    {{-- LOGO GRUBU --}}
                    <div class="flex items-center space-x-2 sm:space-x-4 md:space-x-6 flex-shrink-0">
                        {{-- Ana FlexAir Logosu --}}
                        <a href="{{ $homeHref }}" class="flex items-center">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="FlexAir Logo" class="w-auto h-28 md:h-32">
                        </a>
                        
                        {{-- Seperatör Çizgisi (Mobilde daha şeffaf ve ince) --}}
                        <div class="h-6 bg-gray-200 opacity-60 sm:opacity-100" style="width: 1px;"></div>
                        
                        {{-- Made in Britain Logosu (Artık mobilde de görünür) --}}
                        <img src="{{ asset('assets/images/madeinbritainlogo.webp') }}" alt="Made in Britain" class="h-5 w-auto object-contain opacity-90 hover:opacity-100 transition-opacity">
                    </div>

                    {{-- DESKTOP MENU --}}
                    <div class="hidden md:flex space-x-8 items-center">
                        @php
                            $menus = \App\Models\Menu::whereNull('parent_id')
                                ->where('is_active', true)
                                ->with([
                                    'page', 
                                    'translations', 
                                    'children.children.children',
                                    'children.translations', 
                                    'children.children.translations', 
                                    'children.children.children.translations'
                                ])
                                ->orderBy('order')
                                ->get();

                            $currentPath = request()->path() === '/' ? '/' : '/' . request()->path();

                            function menuLink($menu, $locale = 'en') {
                                if (!empty($menu->url)) return $menu->url;
                                if ($menu->page) {
                                    if ($locale === 'en') {
                                        return '/' . ltrim($menu->page->slug, '/');
                                    }
                                    $t = $menu->page->translations()
                                        ->where('locale', $locale)
                                        ->where('status', 'done')
                                        ->first();
                                    if ($t) {
                                        return '/' . $locale . '/' . ltrim($t->slug, '/');
                                    }
                                    return '/' . ltrim($menu->page->slug, '/');
                                }
                                return '#';
                            }

                            function isMenuActive($menu, $currentPath) {
                                $link = menuLink($menu, request()->route('locale') ?? 'en');
                                if (rtrim($link, '/') === rtrim($currentPath, '/')) return true;
                                foreach ($menu->children ?? [] as $child) {
                                    if (isMenuActive($child, $currentPath)) return true;
                                }
                                return false;
                            }
                        @endphp

                        @foreach($menus as $menu)
                            @php $active = isMenuActive($menu, $currentPath); @endphp
                            @if($menu->children->count() > 0)
                                <div class="relative group py-6">
                                    <button class="nav-link flex items-center gap-1 {{ $active ? 'active' : '' }}">
                                        <span>{{ $menu->translations->firstWhere('locale', $currentLocale)->title ?? $menu->title }}</span>
                                        <svg class="w-3.5 h-3.5 mt-0.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    {{-- Dropdown --}}
                                    <div class="desktop-dropdown absolute right-0 top-full -mt-2 min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 translate-y-1 group-hover:translate-y-0 z-50">
                                        <div class="bg-white border border-gray-100 rounded-xl shadow-xl py-2">
                                            @foreach($menu->children->where('is_active', true)->sortBy('order') as $child)
                                                @include('layouts.desktop-menu-item', ['item' => $child, 'currentPath' => $currentPath, 'depth' => 1, 'currentLocale' => $currentLocale])
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @else
                                <a href="{{ menuLink($menu, $currentLocale) }}" class="nav-link {{ $active ? 'active' : '' }}">
                                    {{ $menu->translations->firstWhere('locale', $currentLocale)->title ?? $menu->title }}
                                </a>
                            @endif
                        @endforeach

                        {{-- DİL SEÇİCİ --}}
                        <div id="lang-switcher" class="relative">
                            {{-- Tetikleyici Buton --}}
                            <button id="lang-switcher-btn" type="button" class="flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-slate-50 border border-transparent hover:border-gray-100 transition-all duration-200">
                                <span class="text-base leading-none">{{ $localeDisplay[$currentLocale]['flag'] ?? '🌐' }}</span>
                                <span>{{ $localeDisplay[$currentLocale]['name'] ?? strtoupper($currentLocale) }}</span>
                                <svg class="w-3.5 h-3.5 text-gray-400 group-hover:text-blue-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                                <svg id="i18n-loading" class="i18n-spin w-3.5 h-3.5 animate-spin hidden text-blue-600" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/>
                                </svg>
                            </button>

                            {{-- Dropdown Menü --}}
                            <div id="lang-switcher-menu" class="absolute right-0 mt-2 w-80 bg-white border border-gray-100 rounded-xl shadow-xl p-2 z-50 origin-top-right transition-all duration-200">
                                <div class="grid grid-cols-2 gap-1 max-h-64 overflow-y-auto custom-scrollbar p-1">
                                    @foreach($hreflangLinks as $locale => $path)
                                        @if($locale !== 'x-default')
                                        <a href="{{ url($path) }}" class="flex items-center gap-2 px-2.5 py-2 rounded-lg text-xs font-medium transition-colors duration-150 {{ $locale === $currentLocale ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-gray-600 hover:bg-slate-50 hover:text-gray-900' }}">
                                            <span class="text-base leading-none">{{ $localeDisplay[$locale]['flag'] ?? '🌐' }}</span>
                                            <span class="truncate">{{ $localeDisplay[$locale]['name'] ?? strtoupper($locale) }}</span>
                                        </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- SHOP BUTONU & ÇIKIŞ --}}
                        @php
                            $shopHref      = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop') : url('/shop');
                            $shopLoginHref = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop/login') : url('/shop/login');
                        @endphp
                        <div class="flex items-center gap-2">
                            <a href="{{ $shopHref }}" class="flexair-shop-btn">
                                <span class="flexair-shop-icon">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                </span>
                                <span>{{ __('Shop') }}</span>
                                <span class="flexair-shop-dot"></span>
                            </a>

                            @if($loggedInCustomer)
                                <button type="button"
                                        class="customer-logout-btn group inline-flex items-center gap-2 rounded-full border border-slate-200/80 bg-white/90 px-4 py-2 text-sm font-medium text-slate-600 shadow-sm backdrop-blur-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-red-200 hover:bg-red-50 hover:text-red-600 hover:shadow-md hover:shadow-red-500/10 active:translate-y-0 active:scale-95 cursor-pointer">
                                    <svg class="h-4 w-4 text-slate-400 transition-all duration-200 group-hover:translate-x-0.5 group-hover:text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>{{ __('Sign out') }}</span>
                                </button>
                                @endif
                        </div>
                    </div>

                    {{-- HAMBURGER --}}
                    <div class="md:hidden flex items-center gap-2">
                        <button id="lang-switcher-btn-mobile" type="button" class="p-2 text-gray-600 focus:outline-none" aria-label="Language">
                            <span class="text-xl">{{ $localeDisplay[$currentLocale]['flag'] ?? '🌐' }}</span>
                        </button>
                        <button id="mobile-menu-button" class="p-2 text-gray-600 focus:outline-none" aria-label="Menü">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- MOBILE MENU --}}
            <div id="mobile-menu" class="md:hidden fixed top-[80px] left-0 w-full h-[calc(100dvh-80px)] bg-white border-t border-gray-100 overflow-y-auto overscroll-y-contain z-50">
                <div class="px-4 py-4 space-y-1">
                    {{-- MOBİL SHOP & ÇIKIŞ BUTONLARI --}}
                    <div class="flex flex-col gap-2 mb-3">
                        <a href="{{ $shopHref }}" class="flexair-shop-btn flex-1" style="justify-content: center; padding: 12px 18px;">
                            <span class="flexair-shop-icon">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </span>
                            <span>{{ __('Shop') }}</span>
                            <span class="flexair-shop-dot"></span>
                        </a>

                        @if($loggedInCustomer)
                            <button type="button" class="customer-logout-btn inline-flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>{{ __('Sign out') }}</span>
                            </button>
                        @endif
                    </div>
                    @foreach($menus as $menu)
                        @php $active = isMenuActive($menu, $currentPath); @endphp
                        @include('layouts.mobile-menu-item', ['item' => $menu, 'currentPath' => $currentPath, 'active' => $active, 'depth' => 0, 'currentLocale' => $currentLocale])
                    @endforeach

                    <div class="pt-3 mt-2 border-t border-gray-100">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider px-2 mb-1">{{ __('Language') }}</p>
                        <div class="grid grid-cols-2 gap-1">
                            @foreach($hreflangLinks as $locale => $path)
                                @if($locale !== 'x-default')
                                <a href="{{ url($path) }}" class="flex items-center gap-2 px-2 py-2 rounded-lg text-sm {{ $locale === $currentLocale ? 'text-blue-600 font-semibold bg-blue-50' : 'text-gray-600' }}">
                                    <span>{{ $localeDisplay[$locale]['flag'] ?? '🌐' }}</span>
                                    <span>{{ $localeDisplay[$locale]['name'] ?? strtoupper($locale) }}</span>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </header>
    
    @if(!empty($isUntranslated) && $isUntranslated)
    <div id="translation-banner" class="bg-amber-50 border-b border-amber-200 text-amber-800 text-sm text-center py-2.5 px-4">
        ⚠️ This page has not yet been translated into {{ $untranslatedLangName ?? 'this language' }}.
        Showing the original version.
    </div>
    @endif

    {{-- CONTENT --}}
    @yield('content')
    {{-- FOOTER --}}
    @php
        $contactPage = \App\Models\Page::where('template','contact')->where('is_active',true)->first();
        $contactData = $contactPage?->data['contact'] ?? [];
    @endphp
    <footer class="bg-gray-900 text-gray-400 py-16 border-t-4 border-blue-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-10 grid grid-cols-1 md:grid-cols-3 gap-10">
            <div>
                <span class="text-2xl font-bold text-white tracking-tight mb-4 block">FlexAir</span>
                <p class="mb-4">{{ __('Clean, washed, and filtered air for everyone. We are shaping the breath of the future, today.') }}</p>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('Contact') }}</h4>
                <ul class="space-y-3">
                    @if(!empty($contactData['address']))
                    <li class="flex items-start">
                        <svg class="w-6 h-6 mr-3 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>{{ $contactData['address'] }}</span>
                    </li>
                    @endif
                    @if(!empty($contactData['phone']))
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>{{ $contactData['phone'] }}</span>
                    </li>
                    @endif
                    @if(!empty($contactData['email']))
                    <li class="flex items-center">
                        <svg class="w-6 h-6 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>{{ $contactData['email'] }}</span>
                    </li>
                    @endif
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg mb-4">{{ __('Quick Links') }}</h4>
                <ul class="space-y-2">
                    @foreach($menus as $menu)
                        <li><a href="{{ menuLink($menu, $currentLocale) }}" class="hover:text-blue-400 transition">{{ $menu->translations->firstWhere('locale', $currentLocale)->title ?? $menu->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="text-center mt-12 pt-8 border-t border-gray-800 text-sm">
            &copy; {{ date('Y') }} FlexAir Technology. All Rights Reserved.
        </div>
    </footer>

    @stack('scripts')

    {{-- ══════════════════════════════════════════════
         i18n CLIENT-SIDE: dropdown toggle + ad-hoc çeviri
         ══════════════════════════════════════════════ --}}
    <script>
        (function () {
            const SERVER_LOCALES = @json(array_keys($localeDisplay));
            const LOCALE_NAMES   = @json(array_map(fn($l) => $l['name'], $localeDisplay));
            const CURRENT_LOCALE = @json($currentLocale);
            const ORIGINAL_SLUG  = @json($originalPage->slug ?? '');
            const TRANSLATE_URL  = @json(url('/api/translate-adhoc'));
            const IS_PREVIEW = @json(request()->has('preview_lang'));
            // locale => path haritası (örn. {"tr": "/tr/ana-sayfa", "en": "/home"})
            // Her dilin KENDİ doğru slug'ını içerir, ORIGINAL_SLUG'ı asla varsayma.
            const LOCALE_PATHS   = @json($hreflangLinks);

            // Hedef dil için doğru path'i bulur. Server-side çevirisi yoksa null döner.
            function getLocalizedPath(locale) {
                return LOCALE_PATHS[locale] || null;
            }

            // Path'i origin ile birleştirir (path zaten '/' ile başlar)
            function url(path) {
                return window.location.origin + path;
            }

            // ── Dropdown toggle ─────────────────────────
            const btn   = document.getElementById('lang-switcher-btn');
            const menu  = document.getElementById('lang-switcher-menu');
            if (btn && menu) {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    menu.classList.toggle('open');
                });
                document.addEventListener('click', (e) => {
                    if (!menu.contains(e.target) && e.target !== btn) menu.classList.remove('open');
                });
            }

            // ── Ad-hoc çeviri: localStorage cache key ───
            function cacheKey(locale, slug) {
                return `flexair_i18n_${locale}_${slug}`;
            }

            function getBrowserLocale() {
                const lang = (navigator.language || navigator.userLanguage || 'en').toLowerCase();
                return lang.split('-')[0]; // 'pt-BR' -> 'pt'
            }

            function applyTranslation(data, title) {
                // data ve title sayfa içeriğini günceller.
                // Basit yaklaşım: [data-i18n-key] attribute'lu elementleri eşler.
                // Bu projede her template farklı yapıda olduğundan,
                // burada sayfa <title> ve genel metinleri güncelliyoruz.
                if (title) document.title = title;

                // window.__I18N_DATA__ global olarak erişilebilir kılınır;
                // template'ler isterse buradan okuyup kendini güncelleyebilir.
                window.__I18N_DATA__ = data;
                window.dispatchEvent(new CustomEvent('flexair:i18n-applied', { detail: { data, title } }));
            }

            function showBanner(localeName) {
                const banner = document.getElementById('i18n-banner');
                const text   = document.getElementById('i18n-banner-text');
                if (!banner || !text) return;
                text.textContent = `This page was automatically translated to ${localeName}.`;
                banner.style.display = 'block';
            }

            function setLoading(isLoading) {
                const loader = document.getElementById('i18n-loading');
                if (loader) loader.classList.toggle('active', isLoading);
            }

            async function adhocTranslate(locale) {
                if (!ORIGINAL_SLUG) return;

                const key = cacheKey(locale, ORIGINAL_SLUG);
                const cached = localStorage.getItem(key);

                if (cached) {
                    try {
                        const parsed = JSON.parse(cached);
                        applyTranslation(parsed.data, parsed.title);
                        showBanner(LOCALE_NAMES[locale] || locale);
                        return;
                    } catch (e) { /* cache bozuksa devam et, yeniden çevir */ }
                }

                setLoading(true);
                try {
                    const res = await fetch(TRANSLATE_URL, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                        body: JSON.stringify({
                            slug: ORIGINAL_SLUG,
                            locale: locale,
                            language_name: LOCALE_NAMES[locale] || locale,
                        }),
                    });

                    if (!res.ok) throw new Error('Translation request failed');

                    const result = await res.json();
                    localStorage.setItem(key, JSON.stringify(result));
                    applyTranslation(result.data, result.title);
                    showBanner(LOCALE_NAMES[locale] || locale);
                } catch (e) {
                    console.error('i18n adhoc translate failed:', e);
                } finally {
                    setLoading(false);
                }
            }

            // ── "Diğer diller" tıklanınca: tarayıcı dilini algıla ──
            function handleOtherLanguages() {
                const browserLocale = getBrowserLocale();

                if (browserLocale === 'en' || browserLocale === CURRENT_LOCALE) {
                    return; // zaten doğru dildeyiz
                }

                if (SERVER_LOCALES.includes(browserLocale)) {
                    const path = getLocalizedPath(browserLocale);
                    if (path) {
                        window.location.href = url(path);
                    } else {
                        // Bu dil için henüz çeviri yapılmamış, ad-hoc'a düş
                        adhocTranslate(browserLocale);
                    }
                    return;
                }

                // Egzotik dil → client-side ad-hoc çeviri
                adhocTranslate(browserLocale);
                if (menu) menu.classList.remove('open');
            }

            document.getElementById('lang-switcher-other')?.addEventListener('click', handleOtherLanguages);
            document.getElementById('lang-switcher-other-mobile')?.addEventListener('click', handleOtherLanguages);
            document.getElementById('lang-switcher-btn-mobile')?.addEventListener('click', handleOtherLanguages);

            // ── İngilizce'ye geri dön ───────────────────
            document.getElementById('i18n-revert-btn')?.addEventListener('click', function (e) {
                e.preventDefault();
                const key = cacheKey(getBrowserLocale(), ORIGINAL_SLUG);
                localStorage.removeItem(key);

                if (CURRENT_LOCALE === 'en') {
                    // Aynı sayfadaydık, ad-hoc çeviri geri alınıyor: sayfayı yenile
                    window.location.reload();
                } else {
                    window.location.href = `/${ORIGINAL_SLUG}`;
                }
            });

            // ── Sayfa yüklenince otomatik kontrol ───────
            // Eğer kullanıcı EN sayfadaysa VE server-side çevirisi yoksa VE
            // tarayıcı dili farklıysa → otomatik öneri/çeviri yap.
            document.addEventListener('DOMContentLoaded', function () {
                const browserLocale = getBrowserLocale();

                if (CURRENT_LOCALE !== 'en') return; // zaten çevrili bir sayfadayız
                if (browserLocale === 'en') return;

                if (SERVER_LOCALES.includes(browserLocale)) {
                    // Server-side versiyon mevcut, sessizce yönlendir
                    // (yalnızca kullanıcı ilk kez geliyorsa — localStorage flag ile tekrar yönlendirmeyi önle)
                    const redirFlag = `flexair_i18n_redirected_${browserLocale}`;
                    if (!IS_PREVIEW && !sessionStorage.getItem(redirFlag)) {  // ← sadece buraya ekle
                        sessionStorage.setItem(redirFlag, '1');
                        const path = getLocalizedPath(browserLocale);
                        if (path) window.location.href = url(path);
                    }
                    return;
                }
            });
        })();
        document.addEventListener('DOMContentLoaded', function () {
            const header = document.getElementById('navbar');
            const banner = document.getElementById('translation-banner');

            function adjustBannerOffset() {
                if (header && banner) {
                    banner.style.marginTop = header.offsetHeight + 'px';
                }
            }

            adjustBannerOffset();
            window.addEventListener('resize', adjustBannerOffset);

            // Logo/font gibi geç yüklenen içerikler yüzünden yükseklik sonradan değişebilir,
            // bir de load event'inde tekrar hesapla (görseller tam yüklenince kesinleşsin)
            window.addEventListener('load', adjustBannerOffset);

            // Müşteri Çıkış (Sign out) butonları
            document.querySelectorAll('.customer-logout-btn').forEach(btn => {
                btn.addEventListener('click', async () => {
                    btn.disabled = true;
                    try {
                        const response = await fetch('/api/customer/logout', {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: { 'Accept': 'application/json' }
                        });
                        if (response.ok) {
                            const isOnShop = /^\/(?:[a-z]{2}\/)?shop(\/|$)/.test(window.location.pathname);
                            if (isOnShop) {
                                window.location.assign(@json($shopLoginHref));
                            } else {
                                window.location.reload();
                            }
                        } else {
                            btn.disabled = false;
                        }
                    } catch (_) {
                        btn.disabled = false;
                    }
                });
            });
        });
    </script>
</body>
</html>