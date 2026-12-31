{{-- resources/views/shop/components/navbar.blade.php --}}
@php
    use App\Models\Category;

    $shopHref    = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop') : url('/shop');
    $accountHref = $currentLocale !== 'en' ? url('/' . $currentLocale . '/shop/account') : url('/shop/account');
    $mainSiteUrl = url('/');

    $isShopCatalogPage = request()->is('shop') || request()->is('*/shop');
    $isAccountPage     = request()->is('shop/account') || request()->is('*/shop/account');
    $selectedCategory  = request()->query('category', 'all');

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

    $visibleCategories = $navCategories->take(6);
    $extraCategories   = $navCategories->slice(6);
@endphp

<header class="sticky top-0 z-50 w-full bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs">
    {{-- TEK SATIR: Logo (Sol) | Masaüstü Menü + Dil + Hesap + Çıkış VEYA Mobil/Tablet Hamburger (Sağ) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex h-20 items-center justify-between gap-3">

            {{-- SOL: Logo --}}
            <div class="flex items-center shrink-0 gap-3 sm:gap-5">
                <a href="{{ $shopHref }}" class="flex items-center flex-shrink-0">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="FlexAir Logo" class="w-auto h-24 sm:h-28">
                </a>
            </div>

            {{-- SAĞ (MASAÜSTÜ - lg: 1024px ve üzeri): Kategori Menüsü + Dil + Hesap + Çıkış --}}
            <div class="hidden lg:flex items-center justify-end gap-2 flex-1 min-w-0">

                {{-- KATEGORİ MENÜSÜ (Dil Seçeneğinin Hemen Öncesinde) --}}
                @if(!empty($customer))
                    @php
                        $visCount = $visibleCategories->count();
                        $hasExtra = $extraCategories->isNotEmpty();
                        // lg'de 2, xl'de 4, 2xl'de 5 ana kategori görünür; kalanlar otomatik More menüsüne girer
                        $showMoreBtn = $hasExtra || $visCount > 2;
                        $moreBtnVisibility = ($hasExtra || $visCount > 5)
                            ? 'block'
                            : ($visCount > 4 ? 'block 2xl:hidden' : 'block xl:hidden');
                    @endphp

                    <div class="flex items-center gap-1 min-w-0">
                        <!--
                        {{-- 1. ALL CATEGORIES MEGA-MENU BUTTON --}}
                        @if($navCategories->isNotEmpty())
                        <div class="shrink-0" id="all-cats-wrapper">
                            <button id="all-cats-btn" type="button"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 px-3 py-2 text-xs xl:text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700 cursor-pointer whitespace-nowrap">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                                <span>{{ __('All Categories') }}</span>
                                <svg class="w-3.5 h-3.5 opacity-80 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            {{-- Mega Menu Panel --}}
                            <div id="all-cats-panel"
                                class="hidden absolute left-4 right-4 sm:left-6 sm:right-6 lg:left-8 lg:right-8 top-full mt-1.5 max-w-4xl ml-auto rounded-2xl border border-slate-200 bg-white p-5 shadow-2xl z-50 max-h-[75vh] overflow-y-auto custom-scrollbar">
                                <div class="mb-3 pb-2.5 border-b border-slate-100 flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ __('Categories') }}</span>
                                    <a href="{{ $shopHref }}" data-category-slug="all"
                                       class="shop-cat-link text-xs font-semibold text-blue-600 hover:underline">
                                        {{ __('View All Products') }} &rarr;
                                    </a>
                                </div>

                                <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                                    @foreach($navCategories as $cat)
                                        <div class="min-w-0">
                                            <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                               data-category-slug="{{ $cat['slug'] }}"
                                               class="shop-cat-link inline-block font-bold text-sm text-slate-900 hover:text-blue-600 transition mb-1.5 break-words">
                                                {{ $cat['name'] }}
                                            </a>

                                            @if(!empty($cat['children']))
                                                <ul class="space-y-1 border-l-2 border-slate-100 pl-3">
                                                    @foreach($cat['children'] as $sub)
                                                        <li>
                                                            <a href="{{ $shopHref }}?category={{ urlencode($sub['slug']) }}"
                                                               data-category-slug="{{ $sub['slug'] }}"
                                                               class="shop-cat-link block py-0.5 text-xs font-medium text-slate-600 hover:text-blue-600 transition truncate">
                                                                {{ $sub['name'] }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        -->

                        {{-- 2. ALL PRODUCTS QUICK LINK --}}
                        <a href="{{ $shopHref }}"
                           data-category-slug="all"
                           data-nav-pill="all"
                           class="shop-cat-link shrink-0 whitespace-nowrap rounded-xl px-2.5 py-2 text-xs xl:text-sm font-semibold transition {{ ($isShopCatalogPage && $selectedCategory === 'all') ? 'bg-blue-100/80 text-blue-700' : 'text-slate-700 hover:bg-slate-100 hover:text-blue-600' }}">
                            {{ __('All Products') }}
                        </a>

                        {{-- 3. ANA KATEGORİLER (lg: 2 adet | xl: 4 adet | 2xl: 5 adet) --}}
                        <nav class="flex items-center gap-0.5 min-w-0" aria-label="Main Categories">
                            @foreach($visibleCategories as $cat)
                                @if($loop->index < 5)
                                    @php
                                        $childSlugs = array_column($cat['children'] ?? [], 'slug');
                                        $isCatActive = $isShopCatalogPage && ($selectedCategory === $cat['slug'] || in_array($selectedCategory, $childSlugs, true));

                                        $itemResponsiveClass = 'block';
                                        if ($loop->index >= 2 && $loop->index < 4) {
                                            $itemResponsiveClass = 'hidden xl:block';
                                        } elseif ($loop->index === 4) {
                                            $itemResponsiveClass = 'hidden 2xl:block';
                                        }
                                    @endphp

                                    <div class="relative group py-2 shrink-0 {{ $itemResponsiveClass }}">
                                        <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                           data-category-slug="{{ $cat['slug'] }}"
                                           data-nav-pill="{{ $cat['slug'] }}"
                                           data-child-slugs="{{ implode(',', $childSlugs) }}"
                                           class="shop-cat-link inline-flex items-center gap-1 rounded-xl px-2.5 py-2 text-xs xl:text-sm font-medium whitespace-nowrap transition {{ $isCatActive ? 'bg-blue-100/80 text-blue-700 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-blue-600' }}">
                                            <span class="max-w-[105px] xl:max-w-[130px] truncate">{{ $cat['name'] }}</span>
                                            @if(!empty($cat['children']))
                                                <svg class="w-3.5 h-3.5 shrink-0 text-slate-400 transition-transform duration-200 group-hover:rotate-180 group-hover:text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
                                @endif
                            @endforeach

                            {{-- 4. TAŞMA KORUMASI ("More ▾") --}}
                            @if($showMoreBtn)
                                <div class="relative group py-2 shrink-0 {{ $moreBtnVisibility }}">
                                    <button type="button"
                                        class="inline-flex items-center gap-1 rounded-xl px-2.5 py-2 text-xs xl:text-sm font-semibold text-slate-700 hover:bg-slate-100 hover:text-blue-600 transition cursor-pointer whitespace-nowrap">
                                        <span>{{ __('More') }}</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute right-0 top-full w-64 pt-1 z-50">
                                        <div class="rounded-xl border border-slate-200 bg-white py-2 shadow-xl max-h-80 overflow-y-auto custom-scrollbar">
                                            @foreach($visibleCategories as $cat)
                                                @if($loop->index >= 2)
                                                    @php
                                                        if ($loop->index < 4) {
                                                            $moreItemVis = 'block xl:hidden';
                                                        } elseif ($loop->index === 4) {
                                                            $moreItemVis = 'block 2xl:hidden';
                                                        } else {
                                                            $moreItemVis = 'block';
                                                        }
                                                    @endphp
                                                    <div class="{{ $moreItemVis }}">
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
                                                    </div>
                                                @endif
                                            @endforeach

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

                    {{-- Menü ile Dil Seçeneği Arasındaki İnce Dikey Ayırıcı --}}
                    <div class="h-6 w-px bg-slate-200 shrink-0 mx-1"></div>
                @endif

                {{-- DİL SEÇİCİ + HESAP + ÇIKIŞ BLOĞU --}}
                <div class="flex items-center gap-2 shrink-0">
                    {{-- Language Switcher --}}
                    <div id="shop-lang-switcher" class="relative">
                        <button id="shop-lang-btn" type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-2.5 xl:px-3 py-2 text-xs xl:text-sm font-medium text-slate-700 transition hover:border-blue-200 hover:text-blue-600 cursor-pointer whitespace-nowrap">
                            <span class="text-base leading-none">{{ $localeDisplay[$currentLocale]['flag'] ?? '🌐' }}</span>
                            <span class="max-w-[85px] truncate">{{ $localeDisplay[$currentLocale]['name'] ?? strtoupper($currentLocale) }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                           class="inline-flex items-center gap-1.5 rounded-xl border px-3 py-2 text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ $isAccountPage ? 'border-blue-600 bg-blue-600 text-white shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="hidden xl:inline max-w-[115px] truncate">{{ __('My Account') }}</span>
                        </a>

                        {{-- Sign Out --}}
                        <button type="button"
                            title="{{ __('Sign out') }}"
                            class="shop-logout-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs xl:text-sm font-semibold text-slate-700 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600 cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span class="hidden xl:inline">{{ __('Sign out') }}</span>
                        </button>
                    @endif
                </div>

            </div>

            {{-- SAĞ (TABLET & MOBİL - Sadece üst menü gizlendiğinde, yani lg altında görünür) --}}
            <div class="flex lg:hidden xl:hidden items-center shrink-0d">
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

    {{-- TABLET & MOBİL AÇILIR MENÜ (DRAWER - lg üzerinde açık kalsa bile otomatik gizlenir) --}}
    <div id="shop-mobile-menu" class="hidden lg:!hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg max-h-[calc(100dvh-4rem)] sm:max-h-[calc(100dvh-5rem)] overflow-y-auto">
        @if(!empty($customer))
            <div class="flex flex-col gap-1.5">
                <a href="{{ $shopHref }}" data-category-slug="all"
                   class="shop-cat-link flex items-center gap-2 rounded-xl px-3.5 py-2.5 text-sm font-semibold {{ ($isShopCatalogPage && $selectedCategory === 'all') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>{{ __('All Products') }}</span>
                </a>

                {{-- Mobile Category Accordion --}}
                @if($navCategories->isNotEmpty())
                    <div class="rounded-xl border border-slate-100 bg-slate-50/60 p-2 space-y-1 max-h-[45vh] overflow-y-auto custom-scrollbar">
                        <p class="px-2 py-1 text-[11px] font-bold uppercase tracking-wider text-slate-400">{{ __('Categories') }}</p>
                        @foreach($navCategories as $cat)
                            <div>
                                <div class="flex items-center justify-between rounded-lg hover:bg-white">
                                    <a href="{{ $shopHref }}?category={{ urlencode($cat['slug']) }}"
                                       data-category-slug="{{ $cat['slug'] }}"
                                       class="shop-cat-link flex-1 min-w-0 truncate px-2.5 py-2 text-sm font-semibold text-slate-800 hover:text-blue-600">
                                        {{ $cat['name'] }}
                                    </a>
                                    @if(!empty($cat['children']))
                                        <button type="button" onclick="toggleMobileCatSub('mcat-{{ $cat['id'] }}', this)"
                                            class="p-2 shrink-0 text-slate-400 hover:text-blue-600 cursor-pointer"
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
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="truncate">{{ __('Account Settings') }} ({{ $customer->name }})</span>
                </a>

                <button type="button"
                    class="shop-logout-btn flex w-full items-center gap-2 rounded-xl border border-red-100 bg-red-50/60 px-3.5 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-100 cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
