<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aplikasi</title>

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(to right, #667eea, #764ba2);
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="w-full max-w-lg bg-white/20 backdrop-blur-xl border border-white/30 rounded-2xl shadow-xl p-8 text-white">

        <h2 class="text-3xl font-bold mb-6 text-center drop-shadow">Register</h2>

        {{-- Error Alert --}}
        @if ($errors->any())
            <div class="bg-red-500/70 p-3 rounded mb-4 text-white">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/register') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-sm mb-1 font-medium">Nama Lengkap</label>
                <input type="text" name="name"
                    class="w-full px-3 py-2 rounded-lg bg-white/30 border border-white/40 text-white placeholder-white/60 focus:ring-2 focus:ring-purple-300 outline-none"
                    placeholder="masukkan nama lengkap..." required>
            </div>

            <div>
                <label class="block text-sm mb-1 font-medium">Email</label>
                <input type="email" name="email"
                    class="w-full px-3 py-2 rounded-lg bg-white/30 border border-white/40 text-white placeholder-white/60 focus:ring-2 focus:ring-purple-300 outline-none"
                    placeholder="masukkan email..." required>
            </div>

            <div>
                <label class="block text-sm mb-1 font-medium">Password</label>
                <input type="password" name="password"
                    class="w-full px-3 py-2 rounded-lg bg-white/30 border border-white/40 text-white placeholder-white/60 focus:ring-2 focus:ring-purple-300 outline-none"
                    placeholder="masukkan password..." required>
            </div>

            <div>
                <label class="block text-sm mb-1 font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full px-3 py-2 rounded-lg bg-white/30 border border-white/40 text-white placeholder-white/60 focus:ring-2 focus:ring-purple-300 outline-none"
                    placeholder="ulang password..." required>
            </div>

            <button type="submit"
                class="w-full py-2 rounded-lg bg-purple-600 hover:bg-purple-700 transition font-semibold shadow-lg">
                Register
            </button>

        </form>

        <p class="text-center mt-6 text-sm">
            Sudah punya akun?
            <a href="/login" class="underline font-semibold hover:text-purple-200">Login</a>
        </p>

    </div>

</body>

</html>
