<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - InviteMe</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #FFE1E6 0%, #E1F0FF 50%, #F0E1FF 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .modal {
            backdrop-filter: blur(5px);
        }

        .animate-pulse-slow {
            animation: pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-2 text-2xl font-bold text-gray-800">InviteMe</span>
                    <span class="ml-4 px-3 py-1 bg-soft-pink text-white text-sm rounded-full">Admin</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-soft-purple rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-bold">A</span>
                        </div>
                        <span class="text-gray-700 font-medium">Admin User</span>
                    </div>
                    <button class="text-gray-600 hover:text-soft-pink transition-colors">
                        <span class="text-xl">⚙️</span>
                    </button>
                    <button class="text-gray-600 hover:text-red-500 transition-colors">
                        <span class="text-xl">🚪</span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:justify-between lg:items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Admin</h1>
                    <p class="text-gray-600">Kelola undangan Sarah & Ahmad - Wedding Classic</p>
                </div>

                <!-- Quick Actions -->
                <div class="flex flex-col sm:flex-row gap-4 mt-4 lg:mt-0">
                    <button onclick="openUploadModal()"
                        class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all flex items-center justify-center">
                        <span class="mr-2">📤</span>
                        Kelola Tamu
                    </button>
                    <button onclick="previewInvitation()"
                        class="bg-gradient-to-r from-soft-blue to-soft-green text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all flex items-center justify-center">
                        <span class="mr-2">👁️</span>
                        Preview Undangan
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Tamu</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">156</p>
                        <p class="text-green-600 text-sm mt-1">+12 hari ini</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-pink rounded-lg flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Konfirmasi Hadir</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">89</p>
                        <p class="text-blue-600 text-sm mt-1">57% dari total</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-blue rounded-lg flex items-center justify-center">
                        <span class="text-2xl">✅</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Tidak Hadir</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">23</p>
                        <p class="text-red-600 text-sm mt-1">15% dari total</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-yellow rounded-lg flex items-center justify-center">
                        <span class="text-2xl">❌</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Belum Konfirmasi</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">44</p>
                        <p class="text-orange-600 text-sm mt-1">28% dari total</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-purple rounded-lg flex items-center justify-center">
                        <span class="text-2xl">⏳</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Dashboard Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Guest List -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center">
                            <h2 class="text-xl font-bold text-gray-800 mb-4 sm:mb-0">Daftar Tamu Terbaru</h2>
                            <div class="flex gap-2">
                                <input type="text" placeholder="Cari tamu..."
                                    class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                                <button onclick="openAddGuestModal()"
                                    class="bg-soft-pink text-white px-4 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                                    <span class="text-sm">+ Tambah</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nama</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Kontak</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 bg-soft-pink rounded-full flex items-center justify-center">
                                                <span class="text-white text-sm font-bold">A</span>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">Andi Pratama</div>
                                                <div class="text-sm text-gray-500">Keluarga</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 812-3456-7890</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-soft-pink hover:text-soft-purple mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 bg-soft-blue rounded-full flex items-center justify-center">
                                                <span class="text-white text-sm font-bold">S</span>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">Siti Nurhaliza</div>
                                                <div class="text-sm text-gray-500">Teman</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 813-9876-5432
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-soft-pink hover:text-soft-purple mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-8 h-8 bg-soft-purple rounded-full flex items-center justify-center">
                                                <span class="text-white text-sm font-bold">B</span>
                                            </div>
                                            <div class="ml-3">
                                                <div class="text-sm font-medium text-gray-900">Budi Santoso</div>
                                                <div class="text-sm text-gray-500">Rekan Kerja</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">+62 814-5555-1234
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Tidak
                                            Hadir</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button class="text-soft-pink hover:text-soft-purple mr-3">Edit</button>
                                        <button class="text-red-600 hover:text-red-900">Hapus</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="px-6 py-4 border-t border-gray-100">
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-700">Menampilkan 1-3 dari 156 tamu</p>
                            <div class="flex space-x-2">
                                <button
                                    class="px-3 py-1 text-sm bg-gray-200 text-gray-600 rounded hover:bg-gray-300">Sebelumnya</button>
                                <button
                                    class="px-3 py-1 text-sm bg-soft-pink text-white rounded hover:bg-opacity-90">Selanjutnya</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                <!-- Quick Stats -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Cepat</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Undangan Terkirim</span>
                            <span class="font-bold text-gray-800">142</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Dibuka</span>
                            <span class="font-bold text-gray-800">98</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tingkat Buka</span>
                            <span class="font-bold text-green-600">69%</span>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                            <div>
                                <p class="text-sm text-gray-800">Andi Pratama konfirmasi hadir</p>
                                <p class="text-xs text-gray-500">2 menit yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                            <div>
                                <p class="text-sm text-gray-800">Undangan dibuka oleh Siti</p>
                                <p class="text-xs text-gray-500">15 menit yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                            <div>
                                <p class="text-sm text-gray-800">Budi tidak bisa hadir</p>
                                <p class="text-xs text-gray-500">1 jam yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wedding Info -->
                <div class="bg-gradient-to-br from-pastel-pink to-pastel-purple rounded-xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Info Pernikahan</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Tanggal</p>
                            <p class="font-semibold text-gray-800">15 Desember 2024</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Waktu</p>
                            <p class="font-semibold text-gray-800">10:00 - 14:00 WIB</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Lokasi</p>
                            <p class="font-semibold text-gray-800">Gedung Serbaguna Melati</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Kelola Tamu</h3>
                    <button onclick="closeUploadModal()" class="text-gray-400 hover:text-gray-600">
                        <span class="text-xl">×</span>
                    </button>
                </div>
                <div class="space-y-4">
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center">
                        <div class="text-4xl mb-2">📄</div>
                        <p class="text-gray-600 mb-2">Upload file Excel atau CSV</p>
                        <p class="text-sm text-gray-500">Maksimal 5MB</p>
                        <input type="file" class="hidden" id="fileInput" accept=".xlsx,.xls,.csv">
                        <button onclick="document.getElementById('fileInput').click()"
                            class="mt-4 bg-soft-pink text-white px-4 py-2 rounded-lg hover:bg-opacity-90">
                            Pilih File
                        </button>
                    </div>
                    <div class="flex space-x-3">
                        <button onclick="closeUploadModal()"
                            class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg hover:bg-gray-300">
                            Batal
                        </button>
                        <button class="flex-1 bg-soft-pink text-white py-2 rounded-lg hover:bg-opacity-90">
                            Upload
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Guest Modal -->
    <div id="addGuestModal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-xl max-w-md w-full p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Tambah Tamu Baru</h3>
                    <button onclick="closeAddGuestModal()" class="text-gray-400 hover:text-gray-600">
                        <span class="text-xl">×</span>
                    </button>
                </div>
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink"
                            placeholder="Masukkan nama lengkap">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                        <input type="tel"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink"
                            placeholder="+62 812-3456-7890">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                            <option>Keluarga</option>
                            <option>Teman</option>
                            <option>Rekan Kerja</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeAddGuestModal()"
                            class="flex-1 bg-gray-200 text-gray-800 py-2 rounded-lg hover:bg-gray-300">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-soft-pink text-white py-2 rounded-lg hover:bg-opacity-90">
                            Tambah Tamu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openUploadModal() {
            document.getElementById('uploadModal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
        }

        function openAddGuestModal() {
            document.getElementById('addGuestModal').classList.remove('hidden');
        }

        function closeAddGuestModal() {
            document.getElementById('addGuestModal').classList.add('hidden');
        }

        function previewInvitation() {
            // Create a simple preview modal
            const previewModal = document.createElement('div');
            previewModal.className = 'fixed inset-0 bg-black bg-opacity-50 modal z-50';
            previewModal.innerHTML = `
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white rounded-xl max-w-lg w-full p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Preview Undangan</h3>
                            <button onclick="this.closest('.modal').remove()" class="text-gray-400 hover:text-gray-600">
                                <span class="text-xl">×</span>
                            </button>
                        </div>
                        <div class="gradient-bg rounded-lg p-8 text-center">
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">Sarah & Ahmad</h2>
                            <p class="text-gray-600 mb-4">Wedding Classic</p>
                            <div class="bg-white bg-opacity-80 rounded-lg p-4 mb-4">
                                <p class="text-sm text-gray-700">15 Desember 2024</p>
                                <p class="text-sm text-gray-700">10:00 - 14:00 WIB</p>
                                <p class="text-sm text-gray-700">Gedung Serbaguna Melati</p>
                            </div>
                            <button class="bg-soft-pink text-white px-6 py-2 rounded-lg">
                                Konfirmasi Kehadiran
                            </button>
                        </div>
                        <div class="mt-4 text-center">
                            <button onclick="this.closest('.modal').remove()" class="bg-gray-200 text-gray-800 px-6 py-2 rounded-lg hover:bg-gray-300">
                                Tutup Preview
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(previewModal);
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.classList.add('hidden');
            }
        });

        // File input change handler
        document.getElementById('fileInput').addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const fileName = e.target.files[0].name;
                const fileSize = (e.target.files[0].size / 1024 / 1024).toFixed(2);

                // Show file info
                const fileInfo = document.createElement('div');
                fileInfo.className = 'mt-2 p-2 bg-green-50 border border-green-200 rounded text-sm text-green-700';
                fileInfo.textContent = `File terpilih: ${fileName} (${fileSize} MB)`;

                const container = e.target.closest('.border-dashed');
                const existingInfo = container.querySelector('.mt-2');
                if (existingInfo) {
                    existingInfo.remove();
                }
                container.appendChild(fileInfo);
            }
        });

        // Add guest form submission
        document.querySelector('#addGuestModal form').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const formData = new FormData(e.target);
            const name = e.target.querySelector('input[type="text"]').value;
            const phone = e.target.querySelector('input[type="tel"]').value;
            const category = e.target.querySelector('select').value;

            if (name && phone) {
                // Show success message
                const successModal = document.createElement('div');
                successModal.className = 'fixed inset-0 bg-black bg-opacity-50 modal z-50';
                successModal.innerHTML = `
                    <div class="flex items-center justify-center min-h-screen p-4">
                        <div class="bg-white rounded-xl max-w-sm w-full p-6 text-center">
                            <div class="text-4xl mb-4">✅</div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2">Berhasil!</h3>
                            <p class="text-gray-600 mb-4">Tamu "${name}" berhasil ditambahkan</p>
                            <button onclick="this.closest('.modal').remove()" class="bg-soft-pink text-white px-6 py-2 rounded-lg hover:bg-opacity-90">
                                OK
                            </button>
                        </div>
                    </div>
                `;
                document.body.appendChild(successModal);

                // Close add guest modal
                closeAddGuestModal();

                // Reset form
                e.target.reset();
            }
        });
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'96a6e368d0953fe0',t:'MTc1NDQwMzEzNS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                    b.getElementsByTagName('head')[0].appendChild(d)
                }
            }
            if (document.body) {
                var a = document.createElement('iframe');
                a.height = 1;
                a.width = 1;
                a.style.position = 'absolute';
                a.style.top = 0;
                a.style.left = 0;
                a.style.border = 'none';
                a.style.visibility = 'hidden';
                document.body.appendChild(a);
                if ('loading' !== document.readyState) c();
                else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
                else {
                    var e = document.onreadystatechange || function() {};
                    document.onreadystatechange = function(b) {
                        e(b);
                        'loading' !== document.readyState && (document.onreadystatechange = e, c())
                    }
                }
            }
        })();
    </script>
</body>

</html>
