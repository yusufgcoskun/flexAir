@php
    $isProductsPage   = request()->is('admin/products*');
    $isCategoriesPage = request()->is('admin/shop-categories*');
    $isCouponsPage    = request()->is('admin/shop-coupons*');
    $isShopSection    = $isProductsPage || $isCategoriesPage || $isCouponsPage;
@endphp

<div id="sidebarBackdrop" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

<div id="sidebarMobile" class="fixed inset-y-0 left-0 z-40 w-64 transform -translate-x-full overflow-y-auto bg-gray-900 text-white flex flex-col transition-transform duration-300 md:hidden">
    <div class="p-6 flex items-center justify-between border-b border-gray-700">
        <span class="text-2xl font-bold">FlexAir</span>
        <button onclick="toggleSidebar(false)" class="rounded-md bg-white/10 px-3 py-2 text-sm text-white hover:bg-white/20">X</button>
    </div>
    <div class="p-4 border-b border-gray-700">
        <p class="text-sm text-gray-400">User</p>
        <p class="font-semibold">
            {{ $user->email ?? 'Admin' }}
        </p>
    </div>

    {{-- MENU --}}
    <nav class="flex-1 mt-4 overflow-y-auto">
        <a href="/admin/dashboard"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/dashboard*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Dashboard
        </a>

        <a href="/admin/users"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/users*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Users
        </a>

        <a href="/admin/pages"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/pages*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Pages
        </a>

        <a href="/admin/menus"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/menus*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Menus
        </a>

        <a href="/admin/files"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/files*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Files
        </a>

        {{-- SHOP DROPDOWN --}}
        <div>
            <button type="button" onclick="toggleShopMenu('Mobile')"
                class="w-full flex items-center justify-between px-6 py-3 text-left hover:bg-gray-800 transition cursor-pointer {{ $isShopSection ? 'bg-gray-800/70 font-semibold text-white' : '' }}">
                <span>Shop System</span>
                <svg id="shopChevronMobile"
                     class="w-4 h-4 text-gray-400 transition-transform duration-200 {{ $isShopSection ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="shopSubmenuMobile" class="bg-gray-950/60 {{ $isShopSection ? '' : 'hidden' }}">
                <a href="/admin/products"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isProductsPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Shop Products
                </a>
                <a href="/admin/shop-categories"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isCategoriesPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Categories
                </a>
                <a href="/admin/shop-coupons"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isCouponsPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Coupons
                </a>
            </div>
        </div>
    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t border-gray-700">
        <button id="logout" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">
            Logout
        </button>
    </div>
</div>

<div id="sidebarDesktop" class="hidden md:flex w-64 bg-gray-900 text-white flex-col h-screen fixed top-0 left-0 z-10">
    <div class="p-6 text-2xl font-bold border-b border-gray-700">
        FlexAir
    </div>
    <div class="p-4 border-b border-gray-700">
        <p class="text-sm text-gray-400">User</p>
        <p class="font-semibold">{{ $user->email ?? 'Admin' }}</p>
    </div>
    <nav class="flex-1 mt-4 overflow-y-auto">
        <a href="/admin/dashboard"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/dashboard*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Dashboard
        </a>
        <a href="/admin/users"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/users*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Users
        </a>
        <a href="/admin/pages"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/pages*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Pages
        </a>
        <a href="/admin/menus"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/menus*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Menus
        </a>
        <a href="/admin/files"
           class="block px-6 py-3 hover:bg-gray-800 {{ request()->is('admin/files*') ? 'bg-gray-800 text-blue-400 font-semibold' : '' }}">
            Files
        </a>

        {{-- SHOP DROPDOWN --}}
        <div>
            <button type="button" onclick="toggleShopMenu('Desktop')"
                class="w-full flex items-center justify-between px-6 py-3 text-left hover:bg-gray-800 transition cursor-pointer {{ $isShopSection ? 'bg-gray-800/70 font-semibold text-white' : '' }}">
                <span>Shop</span>
                <svg id="shopChevronDesktop"
                     class="w-4 h-4 text-gray-400 transition-transform duration-200 {{ $isShopSection ? 'rotate-180' : '' }}"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div id="shopSubmenuDesktop" class="bg-gray-950/60 {{ $isShopSection ? '' : 'hidden' }}">
                <a href="/admin/products"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isProductsPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Shop Products
                </a>
                <a href="/admin/shop-categories"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isCategoriesPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Categories
                </a>
                <a href="/admin/shop-coupons"
                   class="block pl-10 pr-6 py-2.5 text-sm hover:bg-gray-800 transition {{ $isCouponsPage ? 'text-blue-400 font-semibold bg-gray-800/60' : 'text-gray-300' }}">
                    Coupons
                </a>
            </div>
        </div>
    </nav>
    <div class="p-4 border-t border-gray-700">
        <button id="logoutDesktop" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">Logout</button>
    </div>
</div>

<script>
function toggleShopMenu(target) {
    const submenu = document.getElementById('shopSubmenu' + target);
    const chevron = document.getElementById('shopChevron' + target);
    if (!submenu) return;

    submenu.classList.toggle('hidden');
    if (chevron) {
        chevron.classList.toggle('rotate-180', !submenu.classList.contains('hidden'));
    }
}

function toggleSidebar(open = true) {
    const drawer = document.getElementById('sidebarMobile');
    const backdrop = document.getElementById('sidebarBackdrop');
    const toggleButton = document.getElementById('sidebarToggle');

    if (open) {
        drawer.classList.remove('-translate-x-full');
        drawer.classList.add('translate-x-0');
        backdrop.classList.remove('hidden');
        if (toggleButton) {
            toggleButton.style.display = 'none';
        }
    } else {
        drawer.classList.add('-translate-x-full');
        drawer.classList.remove('translate-x-0');
        backdrop.classList.add('hidden');
        if (toggleButton) {
            toggleButton.style.display = '';
        }
    }
}

document.getElementById('sidebarBackdrop').addEventListener('click', function () {
    toggleSidebar(false);
});

document.getElementById('logout').addEventListener('click', function () {
    document.cookie = 'token=; Max-Age=0; path=/;SameSite=Lax';
    localStorage.removeItem('token');
    window.location.href = '{{ route('login') }}';
});

document.getElementById('logoutDesktop').addEventListener('click', function () {
    document.cookie = 'token=; Max-Age=0; path=/;SameSite=Lax';
    localStorage.removeItem('token');
    window.location.href = '{{ route('login') }}';
});
</script>
