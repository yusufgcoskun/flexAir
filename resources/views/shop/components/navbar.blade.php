{{-- resources/views/shop/components/navbar.blade.php --}}
@php
    use App\Models\Category;

    $shopHref    = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop') : url('/shop');
    $accountHref = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop/account') : url('/shop/account');
    $mainSiteUrl = url('/');

    $isShopCatalogPage = request()->is('shop') || request()->is('*/shop');
    $isAccountPage     = request()->is('shop/account') || request()->is('*/shop/account');
    $selectedCategory  = request()->query('category', 'all');
    $searchQuery       = trim((string) request()->query('search', ''));

    $translationFilter = fn ($q) => $q->where('locale', $currentLocale)->where('status', 'done');

    $navCategories = !empty($customer)
        ? Category::active()
            ->roots()
            ->with([
                'translations' => $translationFilter,
                'children'     => fn ($q) => $q->active()
                    ->with(['translations' => $translationFilter])
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (Category $c) use ($currentLocale) {
                $ct = $currentLocale !== 'en' ? $c->translations->first() : null;
                return [
                    'id'       => $c->id,
                    'slug'     => $c->slug,
                    'name'     => $ct?->name ?: $c->name,
                    'children' => $c->children->map(function (Category $sub) use ($currentLocale, $c) {
                        $st = $currentLocale !== 'en' ? $sub->translations->first() : null;
                        return [
                            'id'          => $sub->id,
                            'parent_slug' => $c->slug,
                            'slug'        => $sub->slug,
                            'name'        => $st?->name ?: $sub->name,
                        ];
                    })->values()->all(),
                ];
            })
        : collect();

    // Tek satırda çakışma olmaması için doğrudan barda en fazla 3 ana kategori gösterip kalanları "More" içine alıyoruz
    $visibleCategories = $navCategories->take(3);
    $extraCategories   = $navCategories->slice(3);
@endphp

<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex h-20 items-center justify-between gap-3">

            {{-- SOL BLOK: Logo + Sabit Genişlikli Arama Kutusu --}}
            <div class="flex items-center gap-4 flex-shrink-0">
                <a href="{{ $shopHref }}" class="flex items-center flex-shrink-0">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="FlexAir Logo" class="w-auto h-24 sm:h-28">
                </a>

                {{-- MASAÜSTÜ ÜRÜN ARAMA KUTUSU (İkon ve yazı asla üst üste binmez, menüyü itmez) --}}
                @if(!empty($customer))
                    <form action="{{ $shopHref }}" method="GET" id="shop-desktop-search-form"
                          class="hidden lg:flex items-center rounded-xl border border-slate-200 bg-white px-3 py-1.5 transition focus-within:border-blue-600"
                          style="width: 210px; flex-shrink: 0;">
                        <svg class="w-4 h-4 text-slate-400 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               name="search"
                               id="shop-search-input"
                               value="{{ $searchQuery }}"
                               placeholder="{{ __('Search products...') }}"
                               autocomplete="off"
                               class="w-full bg-transparent text-sm text-slate-700 placeholder-slate-400 focus:outline-none"
                               style="border: 0; padding: 0; min-width: 0;">
                        <button type="button"
                                id="shop-search-clear"
                                title="{{ __('Clear') }}"
                                class="{{ $searchQuery === '' ? 'hidden' : '' }} text-slate-400 hover:text-slate-600 flex-shrink-0 cursor-pointer"
                                style="margin-left: 6px;">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                @endif
            </div>

            {{-- SAĞ BLOK (MASAÜSTÜ - lg ve üzeri): Kategori Menüsü + Dil + Hesap + Çıkış --}}
            <div class="hidden lg:flex items-center justify-end gap-2 flex-shrink-0">

                {{-- KATEGORİ MENÜSÜ (Dil Seçeneğinin Hemen Öncesinde) --}}
                @if(!empty($customer))
                    <div class="flex items-center gap-1 flex-shrink-0">
                        {{-- 1. ALL PRODUCTS QUICK LINK --}}
                        <a href="{{ $shopHref }}"
                           data-category-slug="all"
                           data-nav-pill="all"
                           style="white-space: nowrap;"
                           class="shop-cat-link flex-shrink-0 rounded-lg px-3 py-1.5 text-sm font-semibold transition {{ ($isShopCatalogPage && $selectedCategory === 'all') ? 'bg-blue-100/80 text-blue-700' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600' }}">
                            {{ __('All Products') }}
                        </a>

                        {{-- 2. ANA KATEGORİLER (En fazla 3 adet doğrudan görünür, taşma yapmaz) --}}
                        <nav class="flex items-center gap-1 flex-shrink-0" aria-label="Main Categories">
                            @foreach($visibleCategories as $cat)
                                @php
                                    $childSlugs = array_column($cat['children'] ?? [], 'slug');
                                    $isCatActive = $isShopCatalogPage && ($selectedCategory === $cat['slug'] || in_array($selectedCategory, $childSlugs, true));
                                @endphp

                                <div class="relative group py-2 flex-shrink-0">
                                    <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                       data-category-slug="{{ $cat['slug'] }}"
                                       data-nav-pill="{{ $cat['slug'] }}"
                                       data-child-slugs="{{ implode(',', $childSlugs) }}"
                                       style="white-space: nowrap;"
                                       class="shop-cat-link inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-sm font-medium transition {{ $isCatActive ? 'bg-blue-100/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-50 hover:text-blue-600' }}">
                                        <span class="truncate" style="max-width: 115px;">{{ $cat['name'] }}</span>
                                        @if(!empty($cat['children']))
                                            <svg class="w-3.5 h-3.5 flex-shrink-0 text-slate-400 transition-transform duration-200 group-hover:rotate-180 group-hover:text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        @endif
                                    </a>

                                    @if(!empty($cat['children']))
                                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full w-56 pt-1 z-50">
                                            <div class="rounded-xl border border-slate-200 bg-white py-2 shadow-xl max-h-80 overflow-y-auto custom-scrollbar">
                                                <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                                   data-category-slug="{{ $cat['slug'] }}"
                                                   class="shop-cat-link block px-4 py-2 text-xs font-bold uppercase tracking-wider text-blue-600 hover:bg-blue-50 border-b border-slate-100">
                                                    {{ $cat['name'] }} ({{ __('All') }})
                                                </a>
                                                @foreach($cat['children'] as $sub)
                                                    <a href="{{ $shopHref }}?category={{ urlencode($sub['slug']) }}"
                                                       data-category-slug="{{ $sub['slug'] }}"
                                                       class="shop-cat-link block px-4 py-2 text-sm text-slate-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                                        {{ $sub['name'] }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach

                            {{-- 3. TAŞMA KORUMASI ("More ▾") - 3'ten fazla ana kategori varsa hepsi burada toplanır --}}
                            @if($extraCategories->isNotEmpty())
                                <div class="relative group py-2 flex-shrink-0">
                                    <button type="button"
                                        style="white-space: nowrap;"
                                        class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 hover:text-blue-600 transition cursor-pointer">
                                        <span>{{ __('More') }}</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute right-0 top-full w-64 pt-1 z-50">
                                        <div class="rounded-xl border border-slate-200 bg-white py-2 shadow-xl max-h-80 overflow-y-auto custom-scrollbar">
                                            @foreach($extraCategories as $cat)
                                                <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                                   data-category-slug="{{ $cat['slug'] }}"
                                                   class="shop-cat-link block px-4 py-2 text-sm font-bold text-slate-900 hover:bg-blue-50 hover:text-blue-700">
                                                    {{ $cat['name'] }}
                                                </a>
                                                @foreach($cat['children'] ?? [] as $sub)
                                                    <a href="{{ $shopHref }}?category={{ urlencode($sub['slug']) }}"
                                                       data-category-slug="{{ $sub['slug'] }}"
                                                       class="shop-cat-link block pl-7 pr-4 py-1.5 text-xs font-medium text-slate-600 hover:bg-blue-50 hover:text-blue-700">
                                                        ↳ {{ $sub['name'] }}
                                                    </a>
                                                @endforeach
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </nav>
                    </div>

                    {{-- İnce Dikey Ayırıcı --}}
                    <div class="h-6 w-px bg-slate-200 flex-shrink-0 mx-1"></div>
                @endif

                {{-- DİL SEÇİCİ + HESAP + ÇIKIŞ BLOĞU (Asla üstüne menü binmez) --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    {{-- Language Switcher --}}
                    <div id="shop-lang-switcher" class="relative flex-shrink-0">
                        <button id="shop-lang-btn" type="button"
                            style="white-space: nowrap;"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-blue-200 hover:text-blue-600 cursor-pointer">
                            <span class="text-base leading-none">{{ $localeDisplay[$currentLocale]['flag'] ?? '🌐' }}</span>
                            <span class="truncate" style="max-width: 85px;">{{ $localeDisplay[$currentLocale]['name'] ?? strtoupper($currentLocale) }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <a href="{{ $accountHref }}"
                           title="{{ __('My Account') }}"
                           style="white-space: nowrap;"
                           class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-sm font-semibold transition flex-shrink-0 {{ $isAccountPage ? 'border-blue-600 bg-blue-600 text-white shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700' }}">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="hidden xl:inline truncate" style="max-width: 115px;">{{ __('My Account') }}</span>
                        </a>

                        {{-- Sign Out --}}
                        <button type="button"
                            title="{{ __('Sign out') }}"
                            style="white-space: nowrap;"
                            class="shop-logout-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 cursor-pointer flex-shrink-0">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden xl:inline">{{ __('Sign out') }}</span>
                        </button>
                    @endif
                </div>

            </div>

            {{-- SAĞ (TABLET & MOBİL - Sadece üst menü gizlendiğinde, yani lg altında görünür) --}}
            <div class="flex lg:hidden items-center flex-shrink-0">
                <button id="shop-mobile-btn" type="button"
                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50 cursor-pointer"
                        aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- TABLET & MOBİL AÇILIR MENÜ (DRAWER - lg altında) --}}
    <div id="shop-mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg overflow-y-auto" style="max-height: calc(100vh - 80px);">
        @if(!empty($customer))
            {{-- Mobil Ürün Arama Kutusu --}}
            <form action="{{ $shopHref }}" method="GET" id="shop-mobile-search-form"
                  class="flex items-center rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 focus-within:border-blue-600 focus-within:bg-white">
                <svg class="w-4 h-4 text-slate-400 flex-shrink-0" style="margin-right: 8px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       id="shop-mobile-search-input"
                       value="{{ $searchQuery }}"
                       placeholder="{{ __('Search products...') }}"
                       autocomplete="off"
                       class="w-full bg-transparent text-sm text-slate-800 placeholder-slate-400 focus:outline-none"
                       style="border: 0; padding: 0; min-width: 0;">
                <button type="button"
                        id="shop-mobile-search-clear"
                        title="{{ __('Clear') }}"
                        class="{{ $searchQuery === '' ? 'hidden' : '' }} text-slate-400 hover:text-slate-600 flex-shrink-0 cursor-pointer"
                        style="margin-left: 6px;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>

            <div class="flex flex-col gap-1.5">
                <a href="{{ $shopHref }}" data-category-slug="all"
                   class="shop-cat-link flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ ($isShopCatalogPage && $selectedCategory === 'all') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>{{ __('All Products') }}</span>
                </a>

                {{-- Mobile Category Accordion --}}
                @if($navCategories->isNotEmpty())
                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2 space-y-1 overflow-y-auto custom-scrollbar" style="max-height: 45vh;">
                        <p class="px-2 py-1 text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Categories') }}</p>
                        @foreach($navCategories as $cat)
                            <div>
                                <div class="flex items-center justify-between rounded-lg hover:bg-white">
                                    <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                       data-category-slug="{{ $cat['slug'] }}"
                                       class="shop-cat-link flex-1 truncate px-2.5 py-2 text-sm font-semibold text-slate-800 hover:text-blue-600">
                                        {{ $cat['name'] }}
                                    </a>
                                    @if(!empty($cat['children']))
                                        <button type="button" onclick="toggleMobileCatSub('mcat-{{ $cat['id'] }}', this)"
                                            class="p-2 flex-shrink-0 text-slate-400 hover:text-blue-600 cursor-pointer"
                                            aria-label="{{ $cat['name'] }}">
                                            <svg class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                @if(!empty($cat['children']))
                                    <div id="mcat-{{ $cat['id'] }}" class="hidden pl-5 pr-2 pb-1 space-y-0.5">
                                        @foreach($cat['children'] as $sub)
                                            <a href="{{ $shopHref }}?category={{ urlencode($sub['slug']) }}"
                                               data-category-slug="{{ $sub['slug'] }}"
                                               class="shop-cat-link block truncate rounded-lg px-2.5 py-1.5 text-xs font-medium text-slate-600 hover:bg-white hover:text-blue-600">
                                                ↳ {{ $sub['name'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <a href="{{ $accountHref }}"
                   class="flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ $isAccountPage ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="truncate">{{ __('Account Settings') }} ({{ $customer->name }})</span>
                </a>

                <button type="button"
                    class="shop-logout-btn flex w-full items-center gap-2 rounded-xl border border-red-100 bg-red-50/60 px-3.5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-100 cursor-pointer">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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