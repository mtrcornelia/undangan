<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mitra Vendor - InviteMe</title>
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
        .form-section {
            transition: all 0.3s ease;
        }
        .form-section.active {
            transform: translateX(0);
            opacity: 1;
        }
        .form-section.inactive {
            transform: translateX(100px);
            opacity: 0;
            display: none;
        }
        .step-indicator {
            transition: all 0.3s ease;
        }
        .step-indicator.completed {
            background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
            color: white;
        }
        .step-indicator.active {
            background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
            color: white;
            transform: scale(1.1);
        }
        .portfolio-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
        }
        .success-animation {
            animation: bounce 0.6s ease-in-out;
        }
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
    </style>
</head>
<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-2 text-2xl font-bold text-gray-800">InviteMe</span>
                </div>
                <a href="#" class="text-gray-600 hover:text-soft-pink transition-colors">← Kembali ke Beranda</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="gradient-bg py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Bergabung Sebagai Mitra Vendor</h1>
            <p class="text-xl text-gray-600 mb-8">Kembangkan bisnis Anda bersama ribuan calon pengantin di Indonesia</p>
            
            <!-- Benefits -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6">
                    <div class="text-3xl mb-3">📈</div>
                    <h3 class="font-bold text-gray-800 mb-2">Tingkatkan Penjualan</h3>
                    <p class="text-sm text-gray-600">Jangkau lebih banyak calon klien yang sedang merencanakan pernikahan</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6">
                    <div class="text-3xl mb-3">🎯</div>
                    <h3 class="font-bold text-gray-800 mb-2">Target Tepat</h3>
                    <p class="text-sm text-gray-600">Dapatkan klien yang sesuai dengan kategori dan lokasi layanan Anda</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm rounded-2xl p-6">
                    <div class="text-3xl mb-3">💼</div>
                    <h3 class="font-bold text-gray-800 mb-2">Kelola Mudah</h3>
                    <p class="text-sm text-gray-600">Dashboard khusus untuk mengelola pesanan dan portfolio Anda</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Form -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Progress Steps -->
        <div class="flex justify-center mb-12">
            <div class="flex items-center space-x-4">
                <div class="step-indicator active w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold" id="step1">1</div>
                <div class="w-16 h-1 bg-gray-300" id="line1"></div>
                <div class="step-indicator w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-sm font-bold" id="step2">2</div>
                <div class="w-16 h-1 bg-gray-300" id="line2"></div>
                <div class="step-indicator w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-sm font-bold" id="step3">3</div>
                <div class="w-16 h-1 bg-gray-300" id="line3"></div>
                <div class="step-indicator w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-sm font-bold" id="step4">4</div>
            </div>
        </div>

        <form id="registrationForm" class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Step 1: Basic Information -->
            <div class="form-section active p-8" id="section1">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Informasi Dasar</h2>
                    <p class="text-gray-600">Ceritakan tentang bisnis vendor Anda</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bisnis/Vendor *</label>
                        <input type="text" id="businessName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Contoh: Glam Studio">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori Vendor *</label>
                        <select id="category" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">
                            <option value="">Pilih Kategori</option>
                            <option value="mua">💄 Make Up Artist (MUA)</option>
                            <option value="photographer">📸 Fotografer</option>
                            <option value="catering">🍽️ Catering</option>
                            <option value="wo">💐 Wedding Organizer</option>
                            <option value="decoration">🎪 Dekorasi</option>
                            <option value="music">🎵 Musik & Entertainment</option>
                            <option value="venue">🏛️ Venue</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Pemilik *</label>
                        <input type="text" id="ownerName" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Nama lengkap pemilik">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor WhatsApp *</label>
                        <input type="tel" id="whatsapp" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="08123456789">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" id="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="email@domain.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                        <input type="tel" id="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="021-12345678">
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Bisnis *</label>
                    <textarea id="description" required rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Ceritakan tentang layanan dan keunggulan bisnis Anda..."></textarea>
                </div>

                <div class="flex justify-end mt-8">
                    <button type="button" onclick="nextStep(1)" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                        Lanjut →
                    </button>
                </div>
            </div>

            <!-- Step 2: Location & Service Area -->
            <div class="form-section inactive p-8" id="section2">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Lokasi & Area Layanan</h2>
                    <p class="text-gray-600">Tentukan wilayah operasional bisnis Anda</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Provinsi *</label>
                        <select id="province" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">
                            <option value="">Pilih Provinsi</option>
                            <option value="jakarta">DKI Jakarta</option>
                            <option value="jabar">Jawa Barat</option>
                            <option value="jateng">Jawa Tengah</option>
                            <option value="jatim">Jawa Timur</option>
                            <option value="bali">Bali</option>
                            <option value="sumut">Sumatera Utara</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kota/Kabupaten *</label>
                        <select id="city" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">
                            <option value="">Pilih Kota</option>
                            <option value="jakarta-selatan">Jakarta Selatan</option>
                            <option value="jakarta-pusat">Jakarta Pusat</option>
                            <option value="bandung">Bandung</option>
                            <option value="surabaya">Surabaya</option>
                            <option value="yogyakarta">Yogyakarta</option>
                            <option value="denpasar">Denpasar</option>
                        </select>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap *</label>
                    <textarea id="address" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Alamat lengkap studio/kantor..."></textarea>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Area Layanan *</label>
                    <p class="text-sm text-gray-500 mb-4">Pilih wilayah yang bisa Anda jangkau untuk memberikan layanan</p>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="jakarta" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Jakarta</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="bandung" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Bandung</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="surabaya" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Surabaya</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="yogyakarta" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Yogyakarta</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="bali" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Bali</span>
                        </label>
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" name="serviceArea" value="medan" class="rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                            <span class="text-sm">Medan</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-between mt-8">
                    <button type="button" onclick="prevStep(2)" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition-colors">
                        ← Kembali
                    </button>
                    <button type="button" onclick="nextStep(2)" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                        Lanjut →
                    </button>
                </div>
            </div>

            <!-- Step 3: Packages & Pricing -->
            <div class="form-section inactive p-8" id="section3">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Paket & Harga</h2>
                    <p class="text-gray-600">Atur paket layanan dan harga yang Anda tawarkan</p>
                </div>

                <div id="packagesContainer">
                    <!-- Package 1 -->
                    <div class="package-item bg-gray-50 rounded-lg p-6 mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-800">Paket 1</h3>
                            <button type="button" onclick="removePackage(this)" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket *</label>
                                <input type="text" name="packageName[]" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Contoh: Paket Basic">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) *</label>
                                <input type="number" name="packagePrice[]" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="5000000">
                            </div>
                        </div>
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Paket *</label>
                            <textarea name="packageDescription[]" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Jelaskan apa saja yang termasuk dalam paket ini..."></textarea>
                        </div>
                    </div>
                </div>

                <button type="button" onclick="addPackage()" class="w-full border-2 border-dashed border-gray-300 rounded-lg py-4 text-gray-500 hover:border-soft-pink hover:text-soft-pink transition-colors mb-6">
                    + Tambah Paket Lainnya
                </button>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pengalaman (Tahun) *</label>
                        <select id="experience" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink">
                            <option value="">Pilih Pengalaman</option>
                            <option value="1">< 1 Tahun</option>
                            <option value="2">1-2 Tahun</option>
                            <option value="5">3-5 Tahun</option>
                            <option value="10">5-10 Tahun</option>
                            <option value="10+">10+ Tahun</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kapasitas per Bulan</label>
                        <input type="number" id="capacity" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Berapa acara yang bisa ditangani per bulan">
                    </div>
                </div>

                <div class="flex justify-between mt-8">
                    <button type="button" onclick="prevStep(3)" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition-colors">
                        ← Kembali
                    </button>
                    <button type="button" onclick="nextStep(3)" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                        Lanjut →
                    </button>
                </div>
            </div>

            <!-- Step 4: Portfolio & Documents -->
            <div class="form-section inactive p-8" id="section4">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Portfolio & Dokumen</h2>
                    <p class="text-gray-600">Upload portfolio dan dokumen pendukung</p>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Portfolio Foto/Video *</label>
                    <p class="text-sm text-gray-500 mb-4">Upload minimal 5 foto terbaik dari hasil kerja Anda (Max 5MB per file)</p>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-soft-pink transition-colors">
                        <input type="file" id="portfolio" multiple accept="image/*,video/*" class="hidden" onchange="handlePortfolioUpload(this)">
                        <div class="text-4xl text-gray-400 mb-4">📸</div>
                        <p class="text-gray-600 mb-2">Klik untuk upload atau drag & drop</p>
                        <p class="text-sm text-gray-500">JPG, PNG, MP4 (Max 5MB)</p>
                        <button type="button" onclick="document.getElementById('portfolio').click()" class="mt-4 bg-soft-pink text-white px-6 py-2 rounded-lg hover:bg-pink-400 transition-colors">
                            Pilih File
                        </button>
                    </div>
                    <div id="portfolioPreview" class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4"></div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">KTP Pemilik *</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-soft-pink transition-colors">
                            <input type="file" id="ktp" accept="image/*" class="hidden" onchange="handleFileUpload(this, 'ktpPreview')">
                            <div class="text-2xl text-gray-400 mb-2">🆔</div>
                            <p class="text-sm text-gray-600 mb-2">Upload KTP</p>
                            <button type="button" onclick="document.getElementById('ktp').click()" class="bg-soft-pink text-white px-4 py-2 rounded text-sm hover:bg-pink-400 transition-colors">
                                Pilih File
                            </button>
                            <div id="ktpPreview" class="mt-2"></div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-3">SIUP/NIB (Opsional)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-soft-pink transition-colors">
                            <input type="file" id="siup" accept="image/*,application/pdf" class="hidden" onchange="handleFileUpload(this, 'siupPreview')">
                            <div class="text-2xl text-gray-400 mb-2">📄</div>
                            <p class="text-sm text-gray-600 mb-2">Upload SIUP/NIB</p>
                            <button type="button" onclick="document.getElementById('siup').click()" class="bg-soft-pink text-white px-4 py-2 rounded text-sm hover:bg-pink-400 transition-colors">
                                Pilih File
                            </button>
                            <div id="siupPreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Media Sosial</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Instagram</label>
                            <input type="url" id="instagram" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="https://instagram.com/username">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Facebook</label>
                            <input type="url" id="facebook" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="https://facebook.com/page">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Website</label>
                            <input type="url" id="website" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="https://website.com">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">TikTok</label>
                            <input type="url" id="tiktok" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="https://tiktok.com/@username">
                        </div>
                    </div>
                </div>

                <div class="bg-pastel-yellow rounded-lg p-6 mb-8">
                    <div class="flex items-start space-x-3">
                        <input type="checkbox" id="terms" required class="mt-1 rounded border-gray-300 text-soft-pink focus:ring-soft-pink">
                        <div class="text-sm">
                            <label for="terms" class="font-medium text-gray-800 cursor-pointer">Saya menyetujui syarat dan ketentuan *</label>
                            <p class="text-gray-600 mt-1">
                                Dengan mendaftar, saya menyetujui <a href="#" class="text-soft-pink hover:underline">Syarat & Ketentuan</a> 
                                dan <a href="#" class="text-soft-pink hover:underline">Kebijakan Privasi</a> InviteMe. 
                                Saya juga setuju untuk menerima komunikasi terkait layanan mitra vendor.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between">
                    <button type="button" onclick="prevStep(4)" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition-colors">
                        ← Kembali
                    </button>
                    <button type="submit" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                        Daftar Sekarang 🚀
                    </button>
                </div>
            </div>
        </form>

        <!-- Success Modal -->
        <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
                <div class="success-animation text-6xl mb-4">🎉</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-4">Pendaftaran Berhasil!</h3>
                <p class="text-gray-600 mb-6">
                    Terima kasih telah mendaftar sebagai mitra vendor InviteMe. 
                    Tim kami akan meninjau aplikasi Anda dalam 1-3 hari kerja.
                </p>
                <div class="bg-pastel-green rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700">
                        📧 Email konfirmasi telah dikirim ke alamat email Anda<br>
                        📱 Tim kami akan menghubungi Anda via WhatsApp
                    </p>
                </div>
                <button onclick="closeSuccessModal()" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        let packageCount = 1;

        function nextStep(step) {
            if (validateStep(step)) {
                // Hide current section
                document.getElementById(`section${step}`).classList.remove('active');
                document.getElementById(`section${step}`).classList.add('inactive');
                
                // Show next section
                const nextStep = step + 1;
                document.getElementById(`section${nextStep}`).classList.remove('inactive');
                document.getElementById(`section${nextStep}`).classList.add('active');
                
                // Update step indicators
                document.getElementById(`step${step}`).classList.remove('active');
                document.getElementById(`step${step}`).classList.add('completed');
                document.getElementById(`step${nextStep}`).classList.add('active');
                
                // Update progress lines
                if (step < 4) {
                    document.getElementById(`line${step}`).style.background = 'linear-gradient(135deg, #FFB3C1, #D1B3FF)';
                }
                
                currentStep = nextStep;
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function prevStep(step) {
            // Hide current section
            document.getElementById(`section${step}`).classList.remove('active');
            document.getElementById(`section${step}`).classList.add('inactive');
            
            // Show previous section
            const prevStep = step - 1;
            document.getElementById(`section${prevStep}`).classList.remove('inactive');
            document.getElementById(`section${prevStep}`).classList.add('active');
            
            // Update step indicators
            document.getElementById(`step${step}`).classList.remove('active');
            document.getElementById(`step${prevStep}`).classList.remove('completed');
            document.getElementById(`step${prevStep}`).classList.add('active');
            
            // Update progress lines
            if (prevStep < 4) {
                document.getElementById(`line${prevStep}`).style.background = '#d1d5db';
            }
            
            currentStep = prevStep;
            
            // Scroll to top
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function validateStep(step) {
            const section = document.getElementById(`section${step}`);
            const requiredFields = section.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#ef4444';
                    isValid = false;
                } else {
                    field.style.borderColor = '#d1d5db';
                }
            });

            // Special validation for step 2 (service area)
            if (step === 2) {
                const serviceAreas = document.querySelectorAll('input[name="serviceArea"]:checked');
                if (serviceAreas.length === 0) {
                    alert('Pilih minimal satu area layanan');
                    isValid = false;
                }
            }

            // Special validation for step 4 (terms)
            if (step === 4) {
                const terms = document.getElementById('terms');
                if (!terms.checked) {
                    alert('Anda harus menyetujui syarat dan ketentuan');
                    isValid = false;
                }
            }

            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi');
            }

            return isValid;
        }

        function addPackage() {
            packageCount++;
            const container = document.getElementById('packagesContainer');
            const packageHTML = `
                <div class="package-item bg-gray-50 rounded-lg p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-800">Paket ${packageCount}</h3>
                        <button type="button" onclick="removePackage(this)" class="text-red-500 hover:text-red-700 text-sm">Hapus</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket *</label>
                            <input type="text" name="packageName[]" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Contoh: Paket Premium">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) *</label>
                            <input type="number" name="packagePrice[]" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="15000000">
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Paket *</label>
                        <textarea name="packageDescription[]" required rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink" placeholder="Jelaskan apa saja yang termasuk dalam paket ini..."></textarea>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', packageHTML);
        }

        function removePackage(button) {
            if (document.querySelectorAll('.package-item').length > 1) {
                button.closest('.package-item').remove();
            } else {
                alert('Minimal harus ada satu paket');
            }
        }

        function handlePortfolioUpload(input) {
            const preview = document.getElementById('portfolioPreview');
            preview.innerHTML = '';
            
            Array.from(input.files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'relative';
                        div.innerHTML = `
                            <img src="${e.target.result}" alt="Portfolio ${index + 1}" class="portfolio-preview">
                            <button type="button" onclick="removePortfolioItem(this)" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 text-xs hover:bg-red-600">×</button>
                        `;
                        preview.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        function handleFileUpload(input, previewId) {
            const preview = document.getElementById(previewId);
            const file = input.files[0];
            
            if (file) {
                preview.innerHTML = `<p class="text-sm text-green-600 mt-2">✓ ${file.name}</p>`;
            }
        }

        function removePortfolioItem(button) {
            button.parentElement.remove();
        }

        // Form submission
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (validateStep(4)) {
                // Simulate form submission
                setTimeout(() => {
                    document.getElementById('successModal').classList.remove('hidden');
                }, 1000);
            }
        });

        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
            // Redirect to homepage or vendor dashboard
            window.location.href = '#';
        }

        // Auto-format phone numbers
        document.getElementById('whatsapp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.startsWith('0')) {
                value = '62' + value.substring(1);
            }
            e.target.value = value;
        });

        // Format currency input
        document.addEventListener('input', function(e) {
            if (e.target.name === 'packagePrice[]') {
                let value = e.target.value.replace(/\D/g, '');
                e.target.value = value;
            }
        });
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'967edd17852987f6',t:'MTc1Mzk4MzQ0NS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
