<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <title>FlexAir Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-br from-blue-100 to-white min-h-screen flex items-center justify-center">

    <div class="grid grid-cols-1 md:grid-cols-2 bg-white shadow-xl rounded-2xl overflow-hidden w-full max-w-4xl">

        <!-- SOL TARAF (MARKA) -->
        <div class="sm:flex justify-items-center p-0 content-center justify-center md:flex flex-col justify-center items-center text-black xl:w-full h-full">
            <img class="flex content-center w-70 h-70" src="{{ asset('assets/images/logo.png') }}" alt="FlexAir">
        </div>

        <!-- SAĞ TARAF (FORM) -->
        <div class="p-8 content-center">

            <form id="loginForm" class="space-y-4 content-center">
                @csrf
                <div>
                    <label class="block text-sm text-gray-600">Email</label>
                    <input type="email" id="email"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="admin@example.com" required>
                </div>

                <div>
                    <label class="block text-sm text-gray-600">Password</label>
                    <input type="password" id="password"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none"
                        placeholder="********" required>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-900 to-indigo-500 hover:from-blue-600 hover:to-indigo-900 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    Giriş Yap
                </button>

                <p id="error" class="text-red-500 text-sm text-center hidden"></p>
            </form>
        </div>

    </div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const errorBox = document.getElementById('error');

    try {
        const res = await fetch('/api/login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                
            },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (!res.ok) {
            errorBox.textContent = data.error || 'Giriş başarısız';
            errorBox.classList.remove('hidden');
            return;
        }

        // Token kaydet
        localStorage.setItem('token', data.token);
        document.cookie = `token=${data.token}; path=/`;

        if (data.user){
            window.location.href = '/admin/dashboard';
        }else{
            window.location.href = '/admin';
        }

        // Admin paneline yönlendir
        

    } catch (err) {
        errorBox.textContent = err.message || 'Sunucu hatası';
        errorBox.classList.remove('hidden');
    }
});
</script>

</body>
</html>