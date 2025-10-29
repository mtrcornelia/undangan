<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - InviteMe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pastel-pink': '#FFE1E6',
                        'pastel-blue': '#E1F0FF',
                        'pastel-purple': '#F0E1FF',
                        'pastel-green': '#E1FFE6',
                        'pastel-yellow': '#FFF9E1',
                        'soft-pink': '#FFB3C1',
                        'soft-blue': '#B3D9FF',
                        'soft-purple': '#D1B3FF',
                        'soft-green': '#B3FFB3'
                    }
                }
            }
        }
    </script>
    {{-- Optional local styles (kamu bisa aktifkan lagi kalau perlu) --}}
    {{-- <style> ... </style> --}}
</head>

<body class="font-sans bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <!-- tambahkan `relative` supaya elemen absolute di dalamnya bekerja dengan benar -->
        <div class="w-64 bg-white shadow-lg border-r border-gray-200 relative">
            <!-- Logo -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-3 text-xl font-bold text-gray-800">InviteMe</span>
                </div>
            </div>

            <!-- Navigation Menu -->
            {{-- jika kamu menggunakan partial sidebar blade, biarkan include.
                Partial harus menghasilkan elemen dengan class "sidebar-item" dan onclick "showSection('nama')"
            --}}
            @include('backend.layout.sidebar')

            <!-- User Profile (di bagian bawah sidebar) -->
            <div class="absolute bottom-0 left-0 w-full p-4 border-t border-gray-200 bg-white">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-bold">A</span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-700">Admin User</p>
                        <p class="text-xs text-gray-500">admin@inviteme.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-hidden">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="px-6 py-4">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 id="pageTitle" class="text-2xl font-bold text-gray-800">Dashboard</h1>
                            <p id="pageSubtitle" class="text-gray-600">Selamat datang di InviteMe Dashboard</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <button class="p-2 text-gray-400 hover:text-gray-600 relative">
                                <span class="text-xl">🔔</span>
                                <span class="absolute -top-1 -right-1 w-3 h-3 bg-red-500 rounded-full"></span>
                            </button>
                            <button class="text-gray-600 hover:text-red-500 transition-colors">
                                <span class="text-xl">🚪</span>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                {{-- Area konten utama: partial atau child view akan di-render di sini --}}
                @yield('content')

            </main>
        </div>
    </div>

    <script>
        /**
         * showSection(sectionName, evt)
         * - sectionName: string, mis: 'dashboard', 'tema', dsb
         * - evt: optional event (jika dipanggil dari onclick inline)
         *
         * Perbaikan: fungsi aman dipanggil tanpa event (mis. saat inisialisasi).
         */
        function showSection(sectionName, evt) {
            // Sembunyikan semua section yang memakai class .section
            const sections = document.querySelectorAll('.section');
            sections.forEach(section => {
                section.classList.add('hidden');
            });

            // Tampilkan section target jika ada
            const targetSection = document.getElementById(sectionName + '-section');
            if (targetSection) {
                targetSection.classList.remove('hidden');
            } else {
                // jika tidak ditemukan, tidak perlu throw error — mungkin konten ada di child view
                console.warn('Section not found:', sectionName + '-section');
            }

            // Update active sidebar item:
            // Jika pemanggil menyediakan event, gunakan elemen yang diklik.
            // Jika tidak, coba cari sidebar item yang memiliki onclick mengandung showSection('sectionName').
            const sidebarItems = document.querySelectorAll('.sidebar-item');
            sidebarItems.forEach(item => item.classList.remove('active'));

            let clickedItem = null;
            if (evt && evt.target) {
                clickedItem = evt.target.closest('.sidebar-item');
            }
            if (!clickedItem) {
                // Cari berdasarkan atribut onclick (partial sidebar biasanya pakai onclick="showSection('nama')")
                // Gunakan selector contains untuk menemukan yang cocok
                try {
                    clickedItem = document.querySelector(`.sidebar-item[onclick*="showSection('${sectionName}')"]`);
                } catch (e) {
                    // fallback: tidak apa-apa
                    clickedItem = null;
                }
            }
            if (clickedItem) {
                clickedItem.classList.add('active');
            }

            // Update judul & subtitle jika tersedia
            const titles = {
                'dashboard': {
                    title: 'Dashboard',
                    subtitle: 'Selamat datang di InviteMe Dashboard'
                },
                'tema': {
                    title: 'Kelola Tema',
                    subtitle: 'Atur dan kelola tema undangan'
                },
                'akun': {
                    title: 'Pengaturan Akun',
                    subtitle: 'Kelola informasi akun dan preferensi'
                },
                'pelanggan': {
                    title: 'Kelola Pelanggan',
                    subtitle: 'Daftar dan informasi pelanggan'
                },
                'vendor': {
                    title: 'Kelola Vendor',
                    subtitle: 'Partner vendor dan layanan'
                }
            };

            if (titles[sectionName]) {
                const pageTitle = document.getElementById('pageTitle');
                const pageSubtitle = document.getElementById('pageSubtitle');
                if (pageTitle) pageTitle.textContent = titles[sectionName].title;
                if (pageSubtitle) pageSubtitle.textContent = titles[sectionName].subtitle;
            }
        }

        // Inisialisasi: coba tampilkan dashboard jika ada section-nya
        document.addEventListener('DOMContentLoaded', function() {
            showSection('dashboard');
        });
    </script>

    <!-- Catatan: bagian script iframe/crypto/cf di bawah dihapus karena tidak relevan dan berpotensi berbahaya -->
</body>

</html>
