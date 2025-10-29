<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Bawah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pastel-pink': '#FFE1E6',
                        'pastel-blue': '#E1F0FF',
                        'pastel-purple': '#F0E1FF',
                        'soft-pink': '#FFB3C1',
                        'soft-purple': '#D1B3FF',
                        'soft-blue': '#B3D9FF'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <nav class="bg-white/80 backdrop-blur-md fixed w-full z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-2 text-2xl font-bold text-gray-800">InviteMe</span>
                </div>
                <button class="p-2 text-gray-400 hover:text-gray-600 relative">
                    <span class="text-xl">🔔</span>
                    <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                </button>
            </div>
        </div>
    </nav>
    <!-- Konten Utama -->
    <main class="flex-1 p-4 mt-16">
        <h1 class="text-xl font-bold mb-4">Halaman Undangan</h1>
        <p class="text-gray-600">Konten utama di sini...</p>
    </main>

    <!-- Menu Bawah -->
    <nav class="fixed bottom-0 left-0 right-0 bg-white shadow-t border-t border-gray-200">
        <div class="flex justify-around items-center py-2 bg-gradient-to-r from-soft-pink to-soft-purple">


            <!-- beranda -->
            <a href="#beranda" class="flex flex-col items-center text-gray-600 hover:text-soft-blue transition">
                <p>🎨</p>
                <span class="text-xs">Beranda</span>
            </a>
            <!-- Riwayat -->
            <a href="#riwayat" class="flex flex-col items-center text-gray-600 hover:text-soft-blue transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mb-1" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-xs">Riwayat</span>
            </a>

            <!-- Undangan Saya -->
            <a href="#undangan" class="flex flex-col items-center text-gray-600 hover:text-soft-purple transition">
                <p>💌</p>
                <span class="text-xs">Undangan Saya</span>
            </a>
            <!-- Akun -->
            <a href="#akun" class="flex flex-col items-center text-gray-600 hover:text-soft-pink transition">
                <p>👥</p>
                <span class="text-xs">Akun</span>
            </a>
        </div>

    </nav>

</body>

</html>
