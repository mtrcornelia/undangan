<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InviteMe - Jasa Undangan Online Terbaik</title>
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
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="font-sans">
    <!-- Navigation -->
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
                <div class="hidden md:flex space-x-8">
                    <a href="#home" class="text-gray-700 hover:text-soft-pink transition-colors">Home</a>
                    <a href="#keunggulan" class="text-gray-700 hover:text-soft-pink transition-colors">Keunggulan</a>
                    <a href="#tema" class="text-gray-700 hover:text-soft-pink transition-colors">Tema</a>
                    <a href="/vendor" class="text-gray-700 hover:text-soft-pink transition-colors">Vendor</a>
                    <a href="/mitra" class="text-gray-700 hover:text-soft-pink transition-colors">Mitra</a>
                    <a href="#harga" class="text-gray-700 hover:text-soft-pink transition-colors">Harga</a>
                    <a href="#testimoni" class="text-gray-700 hover:text-soft-pink transition-colors">Testimoni</a>
                    <a href="#kontak" class="text-gray-700 hover:text-soft-pink transition-colors">Kontak</a>
                </div>
                <button
                    class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-2 rounded-full hover:shadow-lg transition-all">
                    Buat Undangan
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="gradient-bg min-h-screen flex items-center pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold text-gray-800 mb-6">
                        Undangan Digital
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-soft-pink to-soft-purple">
                            Impian Anda
                        </span>
                    </h1>
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Ciptakan undangan online yang memukau dengan desain elegan dan fitur interaktif.
                        Mudah dibagikan, ramah lingkungan, dan berkesan untuk momen spesial Anda.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button
                            class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-4 rounded-full text-lg font-semibold hover:shadow-xl transition-all">
                            Mulai Buat Undangan
                        </button>
                        <button
                            class="border-2 border-soft-pink text-soft-pink px-8 py-4 rounded-full text-lg font-semibold hover:bg-soft-pink hover:text-white transition-all">
                            Lihat Preview
                        </button>
                    </div>
                </div>
                <div class="relative">
                    <div
                        class="w-80 h-96 bg-white rounded-3xl shadow-2xl mx-auto p-6 transform rotate-3 hover:rotate-0 transition-transform">
                        <div
                            class="h-full bg-gradient-to-br from-pastel-pink to-pastel-purple rounded-2xl flex flex-col items-center justify-center text-center p-6">
                            <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mb-4">
                                <span class="text-3xl">💕</span>
                            </div>
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Sarah & Ahmad</h3>
                            <p class="text-gray-600 mb-4">Mengundang Anda dalam acara pernikahan kami</p>
                            <div class="bg-white/50 rounded-lg p-3 mb-4">
                                <p class="text-sm text-gray-700">📅 15 Desember 2024</p>
                                <p class="text-sm text-gray-700">📍 Gedung Serbaguna</p>
                            </div>
                            <button class="bg-white text-soft-pink px-4 py-2 rounded-full text-sm font-semibold">
                                Buka Undangan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section id="keunggulan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Mengapa Memilih InviteMe?</h2>
                <p class="text-xl text-gray-600">Keunggulan yang membuat undangan Anda istimewa</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 rounded-2xl bg-pastel-pink card-hover">
                    <div class="w-16 h-16 bg-soft-pink rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Desain Elegan</h3>
                    <p class="text-gray-600">Template premium dengan desain modern dan elegan yang dapat disesuaikan
                        dengan tema acara Anda</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-pastel-blue card-hover">
                    <div class="w-16 h-16 bg-soft-blue rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl">📱</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Responsif</h3>
                    <p class="text-gray-600">Tampil sempurna di semua perangkat - smartphone, tablet, dan desktop dengan
                        loading yang cepat</p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-pastel-green card-hover">
                    <div class="w-16 h-16 bg-soft-green rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl">⚡</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Mudah Dibagikan</h3>
                    <p class="text-gray-600">Bagikan melalui WhatsApp, email, atau media sosial dengan satu klik. Hemat
                        waktu dan biaya cetak</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Tema Section -->
    <section id="tema" class="py-20 bg-gradient-to-br from-pastel-yellow to-pastel-pink">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Pilihan Tema Undangan</h2>
                <p class="text-xl text-gray-600">Berbagai tema cantik untuk setiap momen spesial</p>
            </div>
            <div id="themeGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($tema as $t)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden theme-card">
                        @if ($t->gambar)
                            <img src="{{ asset('storage/' . $t->gambar) }}" alt="{{ $t->nama_tema }}"
                                class="h-40 md:h-48 w-full object-cover">
                        @else
                            <div class="h-40 md:h-48 bg-gradient-to-br from-pastel-pink to-pastel-purple"></div>
                        @endif
                        <div class="p-3 md:p-4">
                            <h3 class="font-bold text-gray-800 text-base md:text-lg">{{ $t->nama_tema }}</h3>
                            <p class="text-xs md:text-sm text-gray-600 mb-2 md:mb-3">
                                {{ $t->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                            <div class="flex justify-between items-center mb-3 md:mb-4">
                                <span
                                    class="text-sm md:text-lg font-bold text-soft-pink">Rp.{{ number_format($t->harga, 0, ',', '.') }}</span>
                                <span class="text-xs bg-pastel-blue text-blue-700 px-2 py-1 rounded-full">Premium</span>
                            </div>

                            <div class="flex gap-2">
                                <a href="{{ $t->link }}"
                                    class="flex-1 bg-yellow-400 text-center text-white py-1.5 md:py-2 rounded-lg hover:bg-yellow-500 transition-colors text-xs md:text-sm">
                                    Preview
                                </a>
                                <a href="{{ route('undangan.create', ['id' => $t->id]) }}"
                                    class="flex-1 border border-yellow-400 text-yellow-600 py-1.5 md:py-2 rounded-lg hover:bg-yellow-400 hover:text-white transition-colors text-center text-xs md:text-sm">
                                    Buat
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <!-- Tombol Lihat Semua -->
        <div class="text-center mt-12">
            <a href="/tema"
                class="inline-flex items-center px-6 py-3 bg-soft-pink text-white font-semibold rounded-xl shadow-md hover:bg-pink-500 transition-all duration-300">
                Lihat Semua Tema
                <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path d="M9 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </section>

    <!-- Harga Section -->
    <section id="harga" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Paket Harga Terjangkau</h2>
                <p class="text-xl text-gray-600">Pilih paket yang sesuai dengan kebutuhan Anda</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Basic -->
                <div class="bg-white border-2 border-gray-200 rounded-2xl p-8 card-hover">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Basic</h3>
                        <div class="text-4xl font-bold text-soft-pink mb-2">Rp 50K</div>
                        <p class="text-gray-600 mb-8">Untuk acara sederhana</p>
                        <ul class="text-left space-y-3 mb-8">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> 1 Template
                                Premium</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Musik Background
                            </li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Gallery Foto (5
                                foto)</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> RSVP Form</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Share ke Sosmed
                            </li>
                        </ul>
                        <button
                            class="w-full bg-gray-200 text-gray-800 py-3 rounded-lg hover:bg-gray-300 transition-colors">
                            Pilih Paket
                        </button>
                    </div>
                </div>

                <!-- Premium -->
                <div
                    class="bg-gradient-to-br from-soft-pink to-soft-purple text-white rounded-2xl p-8 card-hover transform scale-105">
                    <div class="text-center">
                        <div
                            class="bg-white text-soft-pink px-3 py-1 rounded-full text-sm font-bold mb-4 inline-block">
                            TERPOPULER
                        </div>
                        <h3 class="text-2xl font-bold mb-4">Premium</h3>
                        <div class="text-4xl font-bold mb-2">Rp 100K</div>
                        <p class="text-pink-100 mb-8">Untuk acara istimewa</p>
                        <ul class="text-left space-y-3 mb-8">
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> 3 Template
                                Premium</li>
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Musik Background
                            </li>
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Gallery Foto (15
                                foto)</li>
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> RSVP Form +
                                Wishes</li>
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Live Streaming
                            </li>
                            <li class="flex items-center"><span class="text-green-300 mr-2">✓</span> Custom Domain
                            </li>
                        </ul>
                        <button
                            class="w-full bg-white text-soft-pink py-3 rounded-lg hover:bg-gray-100 transition-colors font-bold">
                            Pilih Paket
                        </button>
                    </div>
                </div>

                <!-- Exclusive -->
                <div class="bg-white border-2 border-soft-purple rounded-2xl p-8 card-hover">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">Exclusive</h3>
                        <div class="text-4xl font-bold text-soft-purple mb-2">Rp 200K</div>
                        <p class="text-gray-600 mb-8">Untuk acara mewah</p>
                        <ul class="text-left space-y-3 mb-8">
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited
                                Template</li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Custom Design
                            </li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Unlimited Gallery
                            </li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Advanced RSVP
                            </li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Video Background
                            </li>
                            <li class="flex items-center"><span class="text-green-500 mr-2">✓</span> Priority Support
                            </li>
                        </ul>
                        <button
                            class="w-full bg-soft-purple text-white py-3 rounded-lg hover:bg-purple-400 transition-colors">
                            Pilih Paket
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimoni" class="py-20 bg-gradient-to-br from-pastel-blue to-pastel-purple">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Kata Mereka Tentang Kami</h2>
                <p class="text-xl text-gray-600">Testimoni dari pelanggan yang puas</p>
            </div>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-soft-pink rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold">S</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Sarah Putri</h4>
                            <p class="text-gray-600 text-sm">Pengantin</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-600 italic">"Undangan digitalnya sangat cantik dan mudah dibagikan. Tamu-tamu
                        saya sangat terkesan dengan desainnya yang elegan!"</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-soft-blue rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold">A</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Ahmad Rizki</h4>
                            <p class="text-gray-600 text-sm">Ayah</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-600 italic">"Pelayanan sangat memuaskan dan hasilnya melebihi ekspektasi.
                        Undangan ulang tahun anak saya jadi sangat berkesan!"</p>
                </div>

                <div class="bg-white rounded-2xl p-8 shadow-lg card-hover">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-soft-green rounded-full flex items-center justify-center mr-4">
                            <span class="text-white font-bold">M</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Maya Sari</h4>
                            <p class="text-gray-600 text-sm">Mahasiswa</p>
                        </div>
                    </div>
                    <div class="text-yellow-400 mb-4">⭐⭐⭐⭐⭐</div>
                    <p class="text-gray-600 italic">"Harga terjangkau dengan kualitas premium. Undangan wisuda saya
                        tampil profesional dan mudah diakses semua orang!"</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Kontak Section -->
    <section id="kontak" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Hubungi Kami</h2>
                <p class="text-xl text-gray-600">Siap membantu mewujudkan undangan impian Anda</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Informasi Kontak</h3>
                    <div class="space-y-6">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-soft-pink rounded-full flex items-center justify-center mr-4">
                                <span class="text-white">📱</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">WhatsApp</h4>
                                <p class="text-gray-600">+62 812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-soft-blue rounded-full flex items-center justify-center mr-4">
                                <span class="text-white">📧</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Email</h4>
                                <p class="text-gray-600">hello@inviteme.com</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-soft-purple rounded-full flex items-center justify-center mr-4">
                                <span class="text-white">📍</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800">Alamat</h4>
                                <p class="text-gray-600">Jakarta, Indonesia</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-pastel-pink to-pastel-blue rounded-2xl p-8">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6">Kirim Pesan</h3>
                    <div class="bg-yellow-100 border border-yellow-400 rounded-lg p-4 mb-6">
                        <p class="text-yellow-800 text-sm">
                            <strong>Demo:</strong> Form ini hanya untuk tampilan. Untuk mengirim pesan sesungguhnya,
                            silakan hubungi kami melalui WhatsApp atau email.
                        </p>
                    </div>
                    <form class="space-y-4">
                        <div>
                            <input type="text" placeholder="Nama Lengkap"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-soft-pink">
                        </div>
                        <div>
                            <input type="email" placeholder="Email"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-soft-pink">
                        </div>
                        <div>
                            <textarea placeholder="Pesan Anda" rows="4"
                                class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:border-soft-pink"></textarea>
                        </div>
                        <button type="button"
                            class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-3 rounded-lg hover:shadow-lg transition-all"
                            onclick="alert('Demo: Silakan hubungi kami melalui WhatsApp untuk konsultasi langsung!')">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <div
                            class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">I</span>
                        </div>
                        <span class="ml-2 text-2xl font-bold">InviteMe</span>
                    </div>
                    <p class="text-gray-400">Menciptakan undangan digital yang berkesan untuk momen spesial Anda.</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">Undangan Pernikahan</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Undangan Ulang Tahun</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Undangan Wisuda</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Custom Design</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Bantuan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Tutorial</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Support</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-soft-pink rounded-full flex items-center justify-center hover:bg-pink-400 transition-colors">
                            <span class="text-white">📘</span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-soft-blue rounded-full flex items-center justify-center hover:bg-blue-400 transition-colors">
                            <span class="text-white">📷</span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-soft-green rounded-full flex items-center justify-center hover:bg-green-400 transition-colors">
                            <span class="text-white">💬</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 InviteMe. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Smooth scrolling untuk navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Mobile menu toggle (jika diperlukan)
        function toggleMobileMenu() {
            // Implementasi mobile menu jika diperlukan
        }
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'967e0633136340ef',t:'MTc1Mzk3NDY0NC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
