{{-- resources/views/shop/components/navbar.blade.php --}}
@php
    use App\Models\Category;

    $shopHref    = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop') : url('/shop');
    $accountHref = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop/account') : url('/shop/account');
    $mainSiteUrl = url('/');

    $isShopCatalogPage = request()->is('shop') || request()->is('*/shop');
    $isAccountPage     = request()->is('shop/account') || request()->is('*/shop/account');
    $selectedCategory  = request()->query('category', 'all');

    $navCategories = Category::active()
        ->with(['translations' => fn ($q) => $q->where('locale', $currentLocale)->where('status', 'done')])
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get()
        ->map(function (Category $c) use ($currentLocale) {
            $ct = $currentLocale !== 'en' ? $c->translations->first() : null;
            return [
                'id'   => $c->id,
                'slug' => $c->slug,
                'name' => $ct?->name ?: $c->name,
            ];
        });
@endphp

<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
    {{-- TOP ROW: Back to Site + Logo + Language + Account + Sign Out --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-20 items-center justify-between gap-4">

            {{-- LEFT: Logo + Back to Main Site --}}
            <div class="flex items-center gap-3 sm:gap-5">
                <div class="flex items-center space-x-2 sm:space-x-4 md:space-x-6 flex-shrink-0">
                    {{-- Ana FlexAir Logosu --}}
                    <a href="{{ $shopHref }}" class="flex items-center">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="FlexAir Logo" class="w-auto h-28 md:h-32">
                    </a>
                    
                    {{-- Seperatör Çizgisi (Mobilde daha şeffaf ve ince) --}}
                    <div class="h-6 bg-gray-200 opacity-60 sm:opacity-100" style="width: 1px;"></div>
                    
                    {{-- Made in Britain Logosu (Artık mobilde de görünür) --}}
                    <img src="{{ asset('assets/images/madeinbritainlogo.webp') }}" alt="Made in Britain" class="h-5 w-auto object-contain opacity-90 hover:opacity-100 transition-opacity">
                </div>

                <div class="h-6 w-px bg-slate-200"></div>

                <a href="{{ $mainSiteUrl }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs sm:text-sm font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>{{ __('Back to Site') }}</span>
                </a>
            </div>

            {{-- RIGHT (DESKTOP): Language + Account Settings + Sign Out --}}
            <div class="hidden md:flex items-center gap-2.5">

                {{-- Language Switcher --}}
                <div id="shop-lang-switcher" class="relative">
                    <button id="shop-lang-btn" type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-blue-200 hover:text-blue-600 cursor-pointer">
                        <span class="text-base leading-none">{{ $localeDisplay[$currentLocale]['flag'] ?? '🌐' }}</span>
                        <span>{{ $localeDisplay[$currentLocale]['name'] ?? strtoupper($currentLocale) }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div id="shop-lang-menu" class="hidden absolute right-0 mt-2 w-80 rounded-xl border border-slate-100 bg-white p-2 shadow-xl z-50">
                        <div class="grid grid-cols-2 gap-1 max-h-64 overflow-y-auto custom-scrollbar p-1">
                            @foreach($hreflangLinks as $locale => $path)
                                @if($locale !== 'x-default')
                                <a href="{{ url($path) }}"
                                   class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium transition {{ $locale === $currentLocale ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <span class="text-base leading-none">{{ $localeDisplay[$locale]['flag'] ?? '🌐' }}</span>
                                    <span class="truncate">{{ $localeDisplay[$locale]['name'] ?? strtoupper($locale) }}</span>
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                @if(!empty($customer))
                    {{-- Account Settings --}}
                    @php
                        $fullName = trim($customer->name ?? '');

                        if ($fullName === '') {
                            $displayName = __('Account');
                        } else {
                            $parts = preg_split('/\s+/', $fullName);
                            $first = $parts[0] ?? '';
                            $last  = count($parts) > 1 ? end($parts) : '';

                            $shortFirst = mb_strlen($first) > 4 ? mb_substr($first, 0, 4) . '...' : $first;
                            $shortLast  = $last !== ''
                                ? (mb_strlen($last) > 4 ? mb_substr($last, 0, 4) . '...' : $last)
                                : '';

                            $displayName = trim($shortFirst . ' ' . $shortLast);
                        }
                    @endphp

                    <a href="{{ $accountHref }}"
                    title="{{ $fullName ?: __('Account') }}"
                    class="group inline-flex shrink-0 items-center gap-2.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold transition focus:outline-none {{ $isAccountPage
                        ? 'text-blue-600 bg-blue-50/50 border-blue-200'
                        : 'text-slate-700 hover:border-blue-200 hover:bg-blue-50/50 hover:text-blue-600' }}">

                        {{-- Avatar / İkon Rozeti --}}
                        <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full transition-colors {{ $isAccountPage
                            ? 'bg-blue-100 text-blue-600'
                            : 'bg-slate-100 text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-600' }}">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </span>

                        {{-- Kısaltılmış İsim --}}
                        <span class="whitespace-nowrap">{{ $displayName }}</span>
                    </a>

                    {{-- Sign Out -> Redirects to Main Site Index --}}
                    <button type="button"
                        class="shop-logout-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>{{ __('Sign out') }}</span>
                    </button>
                @endif
            </div>

            {{-- MOBILE MENU TOGGLE --}}
            <div class="flex md:hidden items-center gap-2">
                <button id="shop-mobile-btn" type="button" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- SECOND ROW: SHOP CATEGORIES BAR (Visible when customer is logged in) --}}
    @if(!empty($customer))
    <div class="border-t border-slate-100 bg-slate-50/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav id="shop-category-nav" class="flex items-center gap-2 overflow-x-auto py-2.5 custom-scrollbar" aria-label="Shop Categories">
                <a href="{{ $shopHref }}"
                   data-category-slug="all"
                   class="shop-cat-link flex-shrink-0 rounded-full px-4 py-1.5 text-xs sm:text-sm font-semibold transition {{ ($isShopCatalogPage && $selectedCategory === 'all') ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-200 hover:text-blue-700' }}">
                    {{ __('All Products') }}
                </a>

                @foreach($navCategories as $cat)
                    <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                       data-category-slug="{{ $cat['slug'] }}"
                       class="shop-cat-link flex-shrink-0 rounded-full px-4 py-1.5 text-xs sm:text-sm font-semibold transition {{ ($isShopCatalogPage && $selectedCategory === $cat['slug']) ? 'bg-blue-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:border-blue-200 hover:text-blue-700' }}">
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </div>
    @endif

    {{-- MOBILE DRAWER --}}
    <div id="shop-mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg">
        @if(!empty($customer))
            <div class="flex flex-col gap-2">
                <a href="{{ $shopHref }}"
                   class="flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ $isShopCatalogPage ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>{{ __('Shop') }}</span>
                </a>

                <a href="{{ $accountHref }}"
                   class="flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ $isAccountPage ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>{{ __('Account Settings') }} ({{ $customer->name }})</span>
                </a>

                <button type="button"
                    class="shop-logout-btn flex w-full items-center gap-2 rounded-xl border border-red-100 bg-red-50/60 px-3.5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-100 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>{{ __('Sign out') }}</span>
                </button>
            </div>
        @endif

        <div class="pt-3 border-t border-slate-100">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400 px-1 mb-2">{{ __('Language') }}</p>
            <div class="grid grid-cols-2 gap-1 max-h-48 overflow-y-auto custom-scrollbar">
                @foreach($hreflangLinks as $locale => $path)
                    @if($locale !== 'x-default')
                    <a href="{{ url($path) }}"
                       class="flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium {{ $locale === $currentLocale ? 'bg-blue-50 text-blue-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <span>{{ $localeDisplay[$locale]['flag'] ?? '🌐' }}</span>
                        <span class="truncate">{{ $localeDisplay[$locale]['name'] ?? strtoupper($locale) }}</span>
                    </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</header>
