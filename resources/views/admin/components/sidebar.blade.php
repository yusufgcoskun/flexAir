<div class="w-64 bg-gray-900 text-white flex flex-col min-h-screen">

    {{-- LOGO --}}
    <div class="p-6 text-2xl font-bold border-b border-gray-700">
        FlexAir
    </div>

    {{-- USER --}}
    <div class="p-4 border-b border-gray-700">
        <p class="text-sm text-gray-400">Giriş yapan</p>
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

    </nav>

    {{-- LOGOUT --}}
    <div class="p-4 border-t border-gray-700">
        <button id="logout" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">
            Çıkış Yap
        </button>
    </div>

</div>
<script>
document.getElementById('logout').addEventListener('click', function () {
document.cookie = 'token=; Max-Age=0; path=/;SameSite=Lax';
localStorage.removeItem('token');
    window.location.href = '{{ route('login') }}';
});
</script>