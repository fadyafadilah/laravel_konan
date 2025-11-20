<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    @vite('resources/css/app.css')
    <style>
        .sidebar-bg {
            background: linear-gradient(135deg, #d19700, #b97a00);
        }
    </style>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->
        <div class="w-64 sidebar-bg text-white flex flex-col p-4">

            <!-- HEADER SIDEBAR -->
            <div class="flex items-start space-x-3 mb-10">
                <img src="/images/icon-doc.png" class="w-10">
                <div>
                    <h1 class="font-bold text-lg leading-tight">KONAN</h1>
                    <p class="text-sm opacity-90 -mt-1">Kontrak dan Surat Pesanan</p>
                </div>
            </div>

            <!-- MENU -->
            <nav class="flex-1 space-y-4">

                <a href="#" class="flex items-center space-x-3 text-white hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-home.png" class="w-5">
                    <span>Dashboard</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-user.png" class="w-5">
                    <span>Kelola Pengguna</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-sign.png" class="w-5">
                    <span>Penandatangan</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-dipa.png" class="w-5">
                    <span>DIPA</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-template.png" class="w-5">
                    <span>Kelola Template</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-create.png" class="w-5">
                    <span>Create Dokumen</span>
                </a>

                <a href="#" class="flex items-center space-x-3 hover:bg-black/20 p-2 rounded-md transition">
                    <img src="/images/icon-print.png" class="w-5">
                    <span>Cetak</span>
                </a>

            </nav>

            <!-- LOGO BAWAH -->
            <div class="mt-10">
                <img src="/images/bps.png" class="w-28 mx-auto">
                <p class="text-xs text-center mt-2">BADAN PUSAT STATISTIK<br>KOTA SUKABUMI</p>
            </div>

        </div>

        <!-- MAIN CONTENT -->
        <div class="flex-1 p-6">

            <!-- TOP BAR -->
            <div class="flex justify-between items-center mb-6">

                <h1 class="text-2xl font-bold">DASHBOARD</h1>

                <!-- PROFILE DROPDOWN -->
                <div class="flex items-center space-x-3 bg-white px-4 py-2 rounded-lg shadow">
                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M5.121 17.804A5 5 0 0112 15a5 5 0 016.879 2.804M12 7a4 4 0 110-8 4 4 0 010 8z" />
                        </svg>
                    </div>

                    <span class="font-medium">Admin</span>

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </div>

            </div>

            <!-- CARD CONTENT -->
            <div class="bg-white rounded-xl shadow p-5 max-w-xl flex items-center space-x-4">
                <img src="/images/chart.png" class="w-20">
                <p class="text-lg font-semibold">
                    Kelola Pengadaan Barang dan Jasa <br>
                    Secara Akuntabel
                </p>
            </div>

        </div>

    </div>

</body>
</html>
