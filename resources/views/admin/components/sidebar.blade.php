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
    <nav class="flex-1 mt-4">

        <a href="/admin/dashboard"
           class="block px-6 py-3 hover:bg-gray-800">
            Dashboard
        </a>

        <a href="/admin/users"
           class="block px-6 py-3 hover:bg-gray-800">
            Users
        </a>

        <a href="/admin/pages"
           class="block px-6 py-3 hover:bg-gray-800">
            Pages
        </a>

        <a href="/admin/menus"
           class="block px-6 py-3 hover:bg-gray-800">
            Menus
        </a>
        <a href="/admin/files"
           class="block px-6 py-3 hover:bg-gray-800">
            Files
        </a>

        <a href="/admin/products"
           class="block px-6 py-3 hover:bg-gray-800">
            Shop Products
        </a>
        <a href="/admin/shop-categories"
           class="block px-6 py-3 hover:bg-gray-800">
            Shop Categories
        </a>
        <a href="/admin/shop-coupons"
           class="block px-6 py-3 hover:bg-gray-800">
            Shop Coupons
        </a>

    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t border-gray-700">
        <button id="logout" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">
            Logout
        </button>
    </div>
</div>

<div id="sidebarDesktop" class="hidden md:flex w-64 bg-gray-900 text-white flex flex-col h-screen fixed top-0 left-0 z-10">
    <div class="p-6 text-2xl font-bold border-b border-gray-700">
        FlexAir
    </div>
    <div class="p-4 border-b border-gray-700">
        <p class="text-sm text-gray-400">User</p>
        <p class="font-semibold">{{ $user->email ?? 'Admin' }}</p>
    </div>
    <nav class="flex-1 mt-4">
        <a href="/admin/dashboard" class="block px-6 py-3 hover:bg-gray-800">Dashboard</a>
        <a href="/admin/users" class="block px-6 py-3 hover:bg-gray-800">Users</a>
        <a href="/admin/pages" class="block px-6 py-3 hover:bg-gray-800">Pages</a>
        <a href="/admin/menus" class="block px-6 py-3 hover:bg-gray-800">Menus</a>
        <a href="/admin/files" class="block px-6 py-3 hover:bg-gray-800">Files</a>
        <a href="/admin/products" class="block px-6 py-3 hover:bg-gray-800">Shop Products</a>
        <a href="/admin/shop-categories" class="block px-6 py-3 hover:bg-gray-800">Shop Categories</a>
        <a href="/admin/shop-coupons" class="block px-6 py-3 hover:bg-gray-800">Shop Coupons</a>
    </nav>
    <div class="p-4 border-t border-gray-700">
        <button id="logoutDesktop" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">Logout</button>
    </div>
</div>

<script>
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