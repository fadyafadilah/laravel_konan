<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex items-center justify-center">

    <div class="bg-white w-[420px] rounded-xl shadow-xl border border-black/20 p-10 text-center">

        {{-- LOGO BPS --}}
        <img src="/images/bps-logo.png" alt="BPS Logo" class="w-40 mx-auto mb-3">

        <h2 class="text-sm font-semibold tracking-wide mb-8">
            BADAN PUSAT STATISTIK <br> KOTA SUKABUMI
        </h2>

        {{-- ERROR MESSAGE --}}
        @if ($errors->any())
            <div class="bg-red-500 text-white text-sm p-2 mb-3 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="space-y-4">
            @csrf

            {{-- INPUT EMAIL --}}
            <div class="relative">
                <input type="email" name="email"
                    class="w-full border rounded-lg px-4 py-2 bg-gray-100 placeholder-gray-500 focus:ring-2 focus:ring-yellow-600 outline-none"
                    placeholder="Admin@gmail.com" required>

                <span class="absolute right-3 top-2.5 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 12H8m8 0c1.657 0 3-1.343 3-3s-1.343-3-3-3m0 6c-1.657 0-3 1.343-3 3s1.343 3 3 3m-8-6c1.657 0 3-1.343 3-3S9.657 6 8 6m0 6c-1.657 0-3 1.343-3 3s1.343 3 3 3" />
                    </svg>
                </span>
            </div>

            {{-- INPUT PASSWORD --}}
            <div class="relative">
                <input type="password" name="password"
                    class="w-full border rounded-lg px-4 py-2 bg-gray-100 placeholder-gray-500 focus:ring-2 focus:ring-yellow-600 outline-none"
                    placeholder="********" required>

                <span class="absolute right-3 top-2.5 text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 15c1.657 0 3-1.343 3-3m-3 3c-1.657 0-3-1.343-3-3m3 3v3m0-6a3 3 0 100-6 3 3 0 000 6zm0 0V6m0 6h3m-3 0H9" />
                    </svg>
                </span>
            </div>

            {{-- BUTTON LOGIN --}}
            <button type="submit"
                class="w-full bg-yellow-700 hover:bg-yellow-800 text-white py-2 rounded-md font-medium shadow-md">
                Login
            </button>
        </form>

        {{-- TITLE KONAN --}}
        <div class="mt-6">
            <h3 class="text-lg font-bold text-yellow-800">KONAN</h3>
            <p class="text-xs tracking-wide text-gray-700">KONTRAK DAN SURAT PESANAN</p>
        </div>

    </div>

</body>
</html>
