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
    <link rel="stylesheet" href="{{ asset('/css/style.css') }}">
    {{-- <style>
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
    </style> --}}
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
                    <button onclick="openShareModal()"
                        class="bg-gradient-to-r from-soft-green to-soft-blue text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all flex items-center justify-center">
                        <span class="mr-2">📱</span>
                        Bagikan Link
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="bg-white rounded-2xl p-8 shadow-lg mb-8">
            <h3 class="text-xl font-bold text-gray-800 mb-6">Statistik Undangan</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Undangan -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-pastel-pink rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">📧</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">150</p>
                    <p class="text-gray-600 font-medium mb-2">Total Undangan</p>
                    <div class="text-sm space-y-1">
                        <p class="text-green-600">📈 +12 hari ini</p>
                        <p class="text-gray-500">89 terkirim, 61 draft</p>
                        <p class="text-blue-600">📊 Tingkat buka: 78%</p>
                    </div>
                </div>

                <!-- Total Pengunjung -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-pastel-blue rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">👥</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">1,247</p>
                    <p class="text-gray-600 font-medium mb-2">Total Pengunjung</p>
                    <div class="text-sm space-y-1">
                        <p class="text-blue-600">👁️ +89 hari ini</p>
                        <p class="text-gray-500">Rata-rata: 2.3 menit</p>
                        <p class="text-purple-600">🔄 67% kembali lagi</p>
                    </div>
                </div>

                <!-- Konfirmasi Kehadiran -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-pastel-purple rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">✅</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">89</p>
                    <p class="text-gray-600 font-medium mb-2">Konfirmasi Hadir</p>
                    <div class="text-sm space-y-1">
                        <p class="text-green-600">✅ 67 hadir (75%)</p>
                        <p class="text-red-600">❌ 22 tidak hadir</p>
                        <p class="text-gray-500">📝 61 belum konfirmasi</p>
                    </div>
                </div>

                <!-- Ucapan Tamu -->
                <div class="text-center">
                    <div class="w-16 h-16 bg-pastel-yellow rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-3xl">💬</span>
                    </div>
                    <p class="text-3xl font-bold text-gray-800 mb-1">45</p>
                    <p class="text-gray-600 font-medium mb-2">Ucapan Tamu</p>
                    <div class="text-sm space-y-1">
                        <p class="text-yellow-600">💬 +7 hari ini</p>
                        <p class="text-gray-500">⭐ Rating: 4.9/5</p>
                        <p class="text-pink-600">❤️ 38 dengan foto</p>
                    </div>
                </div>
            </div>
        </div>



        <!-- Recent Activity & Guest List -->
        <div class="grid lg:grid-cols-2 gap-8">
            <!-- Konfirmasi Kehadiran Terbaru -->
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Konfirmasi Terbaru</h3>
                    <button class="text-soft-pink hover:text-pink-600 text-sm font-medium">Lihat Semua</button>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-4 bg-pastel-green rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-soft-green rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-bold text-sm">R</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Rina Sari</p>
                                <p class="text-sm text-gray-600">2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-green-600 font-medium mr-2">Hadir</span>
                            <span class="text-green-600">✅</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-pastel-pink rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-soft-pink rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-bold text-sm">B</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Budi Santoso</p>
                                <p class="text-sm text-gray-600">3 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-red-600 font-medium mr-2">Tidak Hadir</span>
                            <span class="text-red-600">❌</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-pastel-green rounded-lg">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-soft-green rounded-full flex items-center justify-center mr-3">
                                <span class="text-white font-bold text-sm">A</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800">Ani Wijaya</p>
                                <p class="text-sm text-gray-600">5 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <span class="text-green-600 font-medium mr-2">Hadir</span>
                            <span class="text-green-600">✅</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ucapan Tamu Terbaru -->
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-gray-800">Ucapan Terbaru</h3>
                    <button class="text-soft-pink hover:text-pink-600 text-sm font-medium">Lihat Semua</button>
                </div>
                <div class="space-y-4">
                    <div class="p-4 bg-pastel-blue rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-soft-blue rounded-full flex items-center justify-center mr-2">
                                <span class="text-white font-bold text-xs">M</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">Maya Putri</p>
                                <p class="text-xs text-gray-600">1 jam yang lalu</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic">"Selamat untuk Sarah & Ahmad! Semoga langgeng sampai
                            maut memisahkan. Bahagia selalu! 💕"</p>
                    </div>

                    <div class="p-4 bg-pastel-purple rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-soft-purple rounded-full flex items-center justify-center mr-2">
                                <span class="text-white font-bold text-xs">D</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">Doni Pratama</p>
                                <p class="text-xs text-gray-600">2 jam yang lalu</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic">"Congratulations! Wishing you both a lifetime of love
                            and happiness! 🎉"</p>
                    </div>

                    <div class="p-4 bg-pastel-yellow rounded-lg">
                        <div class="flex items-center mb-2">
                            <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center mr-2">
                                <span class="text-white font-bold text-xs">L</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">Lisa Anggraini</p>
                                <p class="text-xs text-gray-600">4 jam yang lalu</p>
                            </div>
                        </div>
                        <p class="text-gray-700 text-sm italic">"So happy for you both! Can't wait to celebrate with
                            you! ✨"</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal"
        class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Upload Daftar Tamu</h3>
                <button onclick="closeUploadModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>

            <div class="mb-6">
                <p class="text-gray-600 mb-4">Upload file Excel (.xlsx) atau CSV dengan format:</p>
                <div class="bg-gray-50 rounded-lg p-4 text-sm">
                    <p class="font-medium mb-2">Format kolom:</p>
                    <ul class="text-gray-600 space-y-1">
                        <li>• Nama Lengkap</li>
                        <li>• Nomor WhatsApp</li>
                        <li>• Email (opsional)</li>
                        <li>• Kategori (Keluarga/Teman/Kerja)</li>
                    </ul>
                </div>
            </div>

            <div class="mb-6">
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-soft-pink transition-colors cursor-pointer"
                    onclick="document.getElementById('fileInput').click()">
                    <span class="text-4xl block mb-2">📁</span>
                    <p class="text-gray-600 mb-2">Klik untuk pilih file</p>
                    <p class="text-sm text-gray-500">atau drag & drop file di sini</p>
                    <input type="file" id="fileInput" class="hidden" accept=".xlsx,.csv"
                        onchange="handleFileSelect(this)">
                </div>
                <div id="selectedFile" class="hidden mt-4 p-3 bg-pastel-green rounded-lg">
                    <p class="text-sm text-gray-700">File terpilih: <span id="fileName" class="font-medium"></span>
                    </p>
                </div>
            </div>

            <div class="flex gap-4">
                <button onclick="closeUploadModal()"
                    class="flex-1 border border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button onclick="uploadFile()"
                    class="flex-1 bg-gradient-to-r from-soft-pink to-soft-purple text-white py-3 rounded-lg hover:shadow-lg transition-all">
                    Upload
                </button>
            </div>
        </div>
    </div>

    <!-- Share Modal -->
    <div id="shareModal"
        class="fixed inset-0 bg-black bg-opacity-50 modal hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-lg w-full mx-4">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Kirim ke WhatsApp</h3>
                <button onclick="closeShareModal()" class="text-gray-500 hover:text-gray-700 text-2xl">×</button>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Link Undangan</label>
                <div class="flex">
                    <input type="text" id="invitationLink" value="https://inviteme.com/sarah-ahmad-wedding"
                        class="flex-1 px-4 py-3 border border-gray-300 rounded-l-lg bg-gray-50" readonly>
                    <button onclick="copyLink()"
                        class="px-4 py-3 bg-soft-blue text-white rounded-r-lg hover:bg-blue-400 transition-colors">
                        📋
                    </button>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Pesan WhatsApp</label>
                <textarea id="whatsappMessage" rows="6"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">Assalamualaikum Wr. Wb.

Dengan penuh kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dalam acara pernikahan kami:

👰🤵 Sarah & Ahmad
📅 Sabtu, 15 Desember 2024
🕐 Pukul 08.00 WIB
📍 Gedung Serbaguna Jakarta

Kehadiran dan doa restu Bapak/Ibu/Saudara/i merupakan kebahagiaan bagi kami.

Untuk informasi lengkap dan konfirmasi kehadiran, silakan buka undangan digital kami:
https://inviteme.com/sarah-ahmad-wedding

Terima kasih 🙏
Sarah & Ahmad</textarea>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Pilih Tamu (opsional)</label>
                <select
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">
                    <option value="">Kirim ke semua tamu</option>
                    <option value="family">Hanya Keluarga</option>
                    <option value="friends">Hanya Teman</option>
                    <option value="work">Hanya Rekan Kerja</option>
                </select>
            </div>

            <div class="flex gap-4">
                <button onclick="closeShareModal()"
                    class="flex-1 border border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button onclick="sendToWhatsApp()"
                    class="flex-1 bg-gradient-to-r from-soft-green to-green-400 text-white py-3 rounded-lg hover:shadow-lg transition-all">
                    📱 Kirim WhatsApp
                </button>
            </div>
        </div>
    </div>

    <!-- Success Toast -->
    <div id="successToast"
        class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg hidden transform translate-x-full transition-transform">
        <div class="flex items-center">
            <span class="mr-2">✅</span>
            <span id="toastMessage">Berhasil!</span>
        </div>
    </div>

    <script>
        // Modal functions
        function openUploadModal() {
            document.getElementById('uploadModal').classList.remove('hidden');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.add('hidden');
            document.getElementById('selectedFile').classList.add('hidden');
            document.getElementById('fileInput').value = '';
        }

        function openShareModal() {
            document.getElementById('shareModal').classList.remove('hidden');
        }

        function closeShareModal() {
            document.getElementById('shareModal').classList.add('hidden');
        }

        // File handling
        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                document.getElementById('fileName').textContent = file.name;
                document.getElementById('selectedFile').classList.remove('hidden');
            }
        }

        function uploadFile() {
            const fileInput = document.getElementById('fileInput');
            if (!fileInput.files || !fileInput.files[0]) {
                alert('Mohon pilih file terlebih dahulu!');
                return;
            }

            // Simulate upload process
            showToast('File berhasil diupload! Memproses data tamu...');
            closeUploadModal();

            // Simulate processing
            setTimeout(() => {
                showToast('Data tamu berhasil diimpor! 25 tamu baru ditambahkan.');
            }, 2000);
        }

        // Link sharing
        function copyLink() {
            const linkInput = document.getElementById('invitationLink');
            linkInput.select();
            document.execCommand('copy');
            showToast('Link berhasil disalin!');
        }

        function sendToWhatsApp() {
            const message = document.getElementById('whatsappMessage').value;
            if (!message.trim()) {
                alert('Mohon isi pesan WhatsApp!');
                return;
            }

            // Encode message for WhatsApp URL
            const encodedMessage = encodeURIComponent(message);

            // In real implementation, this would send to multiple contacts
            // For demo, we'll open WhatsApp Web with the message
            const whatsappUrl = `https://wa.me/?text=${encodedMessage}`;

            showToast('Membuka WhatsApp untuk mengirim pesan...');
            closeShareModal();

            // Open WhatsApp in new tab
            setTimeout(() => {
                window.open(whatsappUrl, '_blank');
            }, 1000);
        }

        // Toast notification
        function showToast(message) {
            const toast = document.getElementById('successToast');
            const toastMessage = document.getElementById('toastMessage');

            toastMessage.textContent = message;
            toast.classList.remove('hidden', 'translate-x-full');

            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => {
                    toast.classList.add('hidden');
                }, 300);
            }, 3000);
        }

        // Close modals when clicking outside
        document.getElementById('uploadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUploadModal();
            }
        });

        document.getElementById('shareModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeShareModal();
            }
        });

        // Drag and drop functionality
        const dropZone = document.querySelector('.border-dashed');

        dropZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-soft-pink', 'bg-pastel-pink');
        });

        dropZone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-soft-pink', 'bg-pastel-pink');
        });

        dropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-soft-pink', 'bg-pastel-pink');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('fileInput').files = files;
                handleFileSelect(document.getElementById('fileInput'));
            }
        });

        // Simulate real-time updates
        function updateStats() {
            // This would normally fetch real data from server
            const stats = [{
                    id: 'total-undangan',
                    increment: Math.random() > 0.7 ? 1 : 0
                },
                {
                    id: 'total-pengunjung',
                    increment: Math.floor(Math.random() * 5)
                },
                {
                    id: 'konfirmasi',
                    increment: Math.random() > 0.8 ? 1 : 0
                },
                {
                    id: 'ucapan',
                    increment: Math.random() > 0.9 ? 1 : 0
                }
            ];

            // Update would happen here in real implementation
        }

        // Update stats every 30 seconds
        setInterval(updateStats, 30000);
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'967e976b2434f902',t:'MTc1Mzk4MDU5Mi4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
