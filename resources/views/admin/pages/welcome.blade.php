<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlexAir Admin Panel</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-blue-100 to-white min-h-screen flex items-center justify-center">
    <div class="bg-white shadow-xl rounded-2xl p-10 w-full max-w-4xl">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Admin Panel</h1>
                <p class="text-sm text-gray-600">JWT ile korunan admin ekranı.</p>
            </div>
            <button id="logout" class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-500 transition">Çıkış Yap</button>
        </div>

        <div class="bg-blue-50 p-6 rounded-xl">
            <h2 class="text-2xl font-semibold text-blue-900">Hoşgeldiniz</h2>
            <p class="mt-2 text-gray-700">{{ $user->name ?? $user->email ?? 'Admin' }}, başarıyla giriş yaptınız.</p>
        </div>

        <div class="mt-8 text-gray-700">
            <p>Bu sayfa yalnızca geçerli bir JWT ile gösterilir. Token yoksa otomatik olarak admin giriş sayfasına yönlendirileceksiniz.</p>
        </div>
    </div>

<script>
document.getElementById('logout').addEventListener('click', function () {
document.cookie = 'token=; Max-Age=0; path=/;SameSite=Lax';
localStorage.removeItem('token');
    window.location.href = '{{ route('login') }}';
});
</script>
</body>
</html>