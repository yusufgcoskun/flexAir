{{-- resources/views/layouts/frontend.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <title>@yield('title', 'FlexAir Technology')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-slate-50 text-gray-800">

    {{-- NAV --}}
    <header class="relative z-[100]">
        <nav id="navbar" class="fixed top-0 left-0 w-full bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-20 items-center">
                    <div class="flex-shrink-0">
                        <a href="/" class="flex items-center space-x-2">
                            <img src="{{ asset('assets/images/logo.png') }}" alt="FlexAir Logo" class="w-auto h-28 md:h-32">
                        </a>
                    </div>

                    {{-- DESKTOP MENU --}}
                    <div class="hidden md:flex space-x-8 items-center">
                        @php
                            $menus = \App\Models\Menu::whereNull('parent_id')
                                ->where('is_active', true)
                                ->with(['page', 'children.children.children'])
                                ->orderBy('order')
                                ->get();

                            $currentPath = request()->path() === '/' ? '/' : '/' . request()->path();

                            function menuLink($menu) {
                                if (!empty($menu->url)) return $menu->url;
                                if ($menu->page) return '/' . ltrim($menu->page->slug, '/');
                                return '#';
                            }

                            function isMenuActive($menu, $currentPath) {
                                $link = menuLink($menu);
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
                                        <span>{{ $menu->title }}</span>
                                        <svg class="w-3.5 h-3.5 mt-0.5 transition-transform duration-200 group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                    {{-- Dropdown --}}
                                    <div class="desktop-dropdown absolute right-0 top-full -mt-2 min-w-[200px] opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 translate-y-1 group-hover:translate-y-0 z-50">
                                        <div class="bg-white border border-gray-100 rounded-xl shadow-xl py-2">
                                            @foreach($menu->children->where('is_active', true)->sortBy('order') as $child)
                                                @include('layouts.desktop-menu-item', ['item' => $child, 'currentPath' => $currentPath, 'depth' => 1])
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @else
                                <a href="{{ menuLink($menu) }}" class="nav-link {{ $active ? 'active' : '' }}">
                                    {{ $menu->title }}
                                </a>
                            @endif
                        @endforeach
                    </div>

                    {{-- HAMBURGER --}}
                    <div class="md:hidden flex items-center">
                        <button id="mobile-menu-button" class="p-2 text-gray-600 focus:outline-none" aria-label="Menü">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- MOBILE MENU --}}
            <div id="mobile-menu" class="md:hidden bg-white border-t border-gray-100">
                <div class="px-4 py-4 space-y-1">
                    @foreach($menus as $menu)
                        @php $active = isMenuActive($menu, $currentPath); @endphp
                        @include('layouts.mobile-menu-item', ['item' => $menu, 'currentPath' => $currentPath, 'active' => $active, 'depth' => 0])
                    @endforeach
                </div>
            </div>
        </nav>
    </header>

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
                <p class="mb-4">Clean, washed, and filtered air for everyone. We are shaping the breath of the future, today.</p>
            </div>
            <div>
                <h4 class="text-white font-bold text-lg mb-4">Contact</h4>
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
                <h4 class="text-white font-bold text-lg mb-4">Quick Links</h4>
                <ul class="space-y-2">
                    @foreach($menus as $menu)
                        <li><a href="{{ menuLink($menu) }}" class="hover:text-blue-400 transition">{{ $menu->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="text-center mt-12 pt-8 border-t border-gray-800 text-sm">
            &copy; {{ date('Y') }} FlexAir Technology. All Rights Reserved.
        </div>
    </footer>

    @stack('scripts')
</body>
</html>