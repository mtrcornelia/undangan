<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi Vendor - InviteMe</title>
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

        .vendor-card {
            transition: all 0.3s ease;
        }

        .vendor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.15);
        }

        .portfolio-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .filter-btn {
            transition: all 0.3s ease;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
            color: white;
            transform: scale(1.05);
        }

        .modal {
            backdrop-filter: blur(5px);
        }

        .portfolio-modal-img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
        }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-2 text-2xl font-bold text-gray-800">InviteMe</span>
                </div>
                <a href="#" class="text-gray-600 hover:text-soft-pink transition-colors">← Kembali ke
                    Dashboard</a>
            </div>
        </div>
    </nav>


    <!-- Filters -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl p-6 shadow-lg mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">🔍 Filter & Pencarian</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Bar -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 ">Cari</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">🔍</span>
                        <input type="text" id="searchInput" placeholder="Cari vendor..."
                            class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink bg-white">
                    </div>
                </div>
                <!-- Location Dropdown -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">📍 Pilih Wilayah</label>
                    <select id="locationSelect"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink bg-white">
                        <option value="all">Semua Wilayah</option>
                        <option value="jakarta">Jakarta</option>
                        <option value="bandung">Bandung</option>
                        <option value="surabaya">Surabaya</option>
                        <option value="yogyakarta">Yogyakarta</option>
                        <option value="bali">Bali</option>
                        <option value="medan">Medan</option>
                    </select>
                </div>

                <!-- Category Dropdown -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">🎯 Kategori Vendor</label>
                    <select id="categorySelect"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink bg-white">
                        <option value="all">Semua Kategori</option>
                        <option value="mua">💄 MUA</option>
                        <option value="photographer">📸 Fotografer</option>
                        <option value="catering">🍽️ Catering</option>
                        <option value="wo">💐 Wedding Organizer</option>
                    </select>
                </div>

                <!-- Price Dropdown -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">💰 Range Harga</label>
                    <select id="priceSelect"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-soft-pink bg-white">
                        <option value="all">Semua Harga</option>
                        <option value="budget">
                            < 5 Juta</option>
                        <option value="medium">5 - 15 Juta</option>
                        <option value="premium">> 15 Juta</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Vendor Grid -->
        <div id="vendorGrid" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- MUA Vendors -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="mua" data-location="jakarta"
                data-price="medium" data-name="Glam Studio">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Glam Studio</h3>
                                <p class="text-gray-600">💄 Make Up Artist</p>
                                <p class="text-sm text-gray-500">📍 Jakarta Selatan</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.9)</span>
                                </div>
                                <p class="text-xs text-gray-500">127 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 8.500.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket Wedding Complete</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Makeup Akad & Resepsi</p>
                                <p>✓ Makeup Keluarga (4 orang)</p>
                                <p>✓ Hair Do & Accessories</p>
                                <p>✓ Touch Up selama acara</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Glam Studio', '081234567890')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567890')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFE1E6'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='12' fill='%23666'%3EMakeup%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='12' fill='%23666'%3EBride 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer"
                                onclick="openPortfolio(['data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 300\'%3E%3Crect width=\'400\' height=\'300\' fill=\'%23FFE1E6\'/%3E%3Ctext x=\'200\' y=\'140\' text-anchor=\'middle\' font-size=\'24\' fill=\'%23666\'%3EBridal Makeup%3C/text%3E%3Ctext x=\'200\' y=\'170\' text-anchor=\'middle\' font-size=\'16\' fill=\'%23666\'%3EGlam Studio Portfolio%3C/text%3E%3C/svg%3E'], 0)">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23F0E1FF'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='12' fill='%23666'%3EMakeup%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='12' fill='%23666'%3EBride 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer"
                                onclick="openPortfolio(['data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 300\'%3E%3Crect width=\'400\' height=\'300\' fill=\'%23F0E1FF\'/%3E%3Ctext x=\'200\' y=\'140\' text-anchor=\'middle\' font-size=\'24\' fill=\'%23666\'%3EElegant Look%3C/text%3E%3Ctext x=\'200\' y=\'170\' text-anchor=\'middle\' font-size=\'16\' fill=\'%23666\'%3EGlam Studio Portfolio%3C/text%3E%3C/svg%3E'], 0)">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1FFE6'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='12' fill='%23666'%3EMakeup%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='12' fill='%23666'%3EBride 3%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer"
                                onclick="openPortfolio(['data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 300\'%3E%3Crect width=\'400\' height=\'300\' fill=\'%23E1FFE6\'/%3E%3Ctext x=\'200\' y=\'140\' text-anchor=\'middle\' font-size=\'24\' fill=\'%23666\'%3ENatural Glow%3C/text%3E%3Ctext x=\'200\' y=\'170\' text-anchor=\'middle\' font-size=\'16\' fill=\'%23666\'%3EGlam Studio Portfolio%3C/text%3E%3C/svg%3E'], 0)">
                        </div>
                        <button
                            onclick="openPortfolio(['data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 300\'%3E%3Crect width=\'400\' height=\'300\' fill=\'%23FFE1E6\'/%3E%3Ctext x=\'200\' y=\'140\' text-anchor=\'middle\' font-size=\'24\' fill=\'%23666\'%3EBridal Makeup%3C/text%3E%3Ctext x=\'200\' y=\'170\' text-anchor=\'middle\' font-size=\'16\' fill=\'%23666\'%3EGlam Studio Portfolio%3C/text%3E%3C/svg%3E', 'data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 400 300\'%3E%3Crect width=\'400\' height=\'300\' fill=\'%23F0E1FF\'/%3E%3Ctext x=\'200\' y=\'140\' text-anchor=\'middle\' font-size=\'24\' fill=\'%23666\'%3EElegant Look%3C/text%3E%3Ctext x=\'200\' y=\'170\' text-anchor=\'middle\' font-size=\'16\' fill=\'%23666\'%3EGlam Studio Portfolio%3C/text%3E%3C/svg%3E'], 0)"
                            class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Semua Portfolio →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Photographer Vendor -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="photographer"
                data-location="jakarta" data-price="premium" data-name="Moment Capture">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Moment Capture</h3>
                                <p class="text-gray-600">📸 Wedding Photographer</p>
                                <p class="text-sm text-gray-500">📍 Jakarta Pusat</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.8)</span>
                                </div>
                                <p class="text-xs text-gray-500">89 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 18.000.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket Premium Wedding</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Foto Akad & Resepsi</p>
                                <p>✓ Pre-wedding Session</p>
                                <p>✓ 500+ Edited Photos</p>
                                <p>✓ Wedding Album Premium</p>
                                <p>✓ Video Highlight</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Moment Capture', '081234567891')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567891')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1F0FF'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EWedding%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFF9E1'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EWedding%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFE1E6'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EWedding%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 3%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer">
                        </div>
                        <button class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Semua Portfolio →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Catering Vendor -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="catering"
                data-location="bandung" data-price="medium" data-name="Royal Taste">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Royal Taste</h3>
                                <p class="text-gray-600">🍽️ Wedding Catering</p>
                                <p class="text-sm text-gray-500">📍 Bandung</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.7)</span>
                                </div>
                                <p class="text-xs text-gray-500">156 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 12.500.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket 500 Pax</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Menu Prasmanan Lengkap</p>
                                <p>✓ Live Cooking Station</p>
                                <p>✓ Dekorasi Buffet</p>
                                <p>✓ Peralatan Makan</p>
                                <p>✓ Service Team</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Royal Taste', '081234567892')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567892')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFF9E1'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E🍽️%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EMenu 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1FFE6'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E🥘%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EMenu 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFE1E6'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E🍰%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EDessert%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer">
                        </div>
                        <button class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Menu Lengkap →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Wedding Organizer -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="wo" data-location="surabaya"
                data-price="premium" data-name="Perfect Wedding">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Perfect Wedding</h3>
                                <p class="text-gray-600">💐 Wedding Organizer</p>
                                <p class="text-sm text-gray-500">📍 Surabaya</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.9)</span>
                                </div>
                                <p class="text-xs text-gray-500">203 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 25.000.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket Full Service</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Konsep & Dekorasi</p>
                                <p>✓ Koordinasi Vendor</p>
                                <p>✓ Rundown Acara</p>
                                <p>✓ Day Coordinator</p>
                                <p>✓ After Service</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Perfect Wedding', '081234567893')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567893')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23F0E1FF'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E💐%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EDecor 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1F0FF'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E🎪%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EDecor 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1FFE6'/%3E%3Ctext x='50' y='40' text-anchor='middle' font-size='12' fill='%23666'%3E🌸%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EDecor 3%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer">
                        </div>
                        <button class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Semua Dekorasi →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional MUA -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="mua" data-location="bali"
                data-price="budget" data-name="Natural Beauty">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Natural Beauty</h3>
                                <p class="text-gray-600">💄 Make Up Artist</p>
                                <p class="text-sm text-gray-500">📍 Bali</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.6)</span>
                                </div>
                                <p class="text-xs text-gray-500">78 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 4.500.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket Basic Wedding</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Makeup Akad</p>
                                <p>✓ Makeup Resepsi</p>
                                <p>✓ Hair Do Simple</p>
                                <p>✓ Touch Up 2x</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Natural Beauty', '081234567894')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567894')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1FFE6'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3ENatural%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3ELook 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFF9E1'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3ENatural%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3ELook 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1F0FF'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3ENatural%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3ELook 3%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer">
                        </div>
                        <button class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Semua Portfolio →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Additional Photographer -->
            <div class="vendor-card bg-white rounded-2xl p-6 shadow-lg" data-category="photographer"
                data-location="yogyakarta" data-price="budget" data-name="Wedding Story">
                <div class="flex flex-col lg:flex-row gap-6">
                    <div class="lg:w-1/2">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-gray-800">Wedding Story</h3>
                                <p class="text-gray-600">📸 Wedding Photographer</p>
                                <p class="text-sm text-gray-500">📍 Yogyakarta</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center mb-1">
                                    <span class="text-yellow-400">⭐⭐⭐⭐⭐</span>
                                    <span class="text-sm text-gray-600 ml-1">(4.5)</span>
                                </div>
                                <p class="text-xs text-gray-500">67 reviews</p>
                            </div>
                        </div>

                        <div class="mb-4">
                            <p class="text-2xl font-bold text-soft-pink mb-2">Rp 7.500.000</p>
                            <p class="text-sm text-gray-600 mb-3">Paket Standard Wedding</p>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p>✓ Foto Akad & Resepsi</p>
                                <p>✓ 200+ Edited Photos</p>
                                <p>✓ USB Flashdisk</p>
                                <p>✓ Online Gallery</p>
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button onclick="contactVendor('Wedding Story', '081234567895')"
                                class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg hover:bg-green-600 transition-colors text-sm">
                                📱 WhatsApp
                            </button>
                            <button onclick="callVendor('081234567895')"
                                class="flex-1 bg-blue-500 text-white py-2 px-4 rounded-lg hover:bg-blue-600 transition-colors text-sm">
                                📞 Telepon
                            </button>
                        </div>
                    </div>

                    <div class="lg:w-1/2">
                        <h4 class="font-bold text-gray-800 mb-3">Portfolio</h4>
                        <div class="grid grid-cols-3 gap-2 mb-4">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23F0E1FF'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EStory%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 1%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 1" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23FFE1E6'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EStory%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 2%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 2" class="portfolio-img cursor-pointer">
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Crect width='100' height='100' fill='%23E1F0FF'/%3E%3Ctext x='50' y='45' text-anchor='middle' font-size='10' fill='%23666'%3EStory%3C/text%3E%3Ctext x='50' y='60' text-anchor='middle' font-size='10' fill='%23666'%3EPhoto 3%3C/text%3E%3C/svg%3E"
                                alt="Portfolio 3" class="portfolio-img cursor-pointer">
                        </div>
                        <button class="w-full text-soft-pink hover:text-pink-600 text-sm font-medium">
                            Lihat Semua Portfolio →
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- No Results -->
        <div id="noResults" class="hidden text-center py-16">
            <span class="text-6xl block mb-4">🔍</span>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Vendor tidak ditemukan</h3>
            <p class="text-gray-600">Coba ubah filter wilayah, kategori, atau kata kunci pencarian</p>
        </div>
    </div>

    <!-- Portfolio Modal -->
    <div id="portfolioModal"
        class="fixed inset-0 bg-black bg-opacity-75 modal hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-6 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-2xl font-bold text-gray-800">Portfolio</h3>
                <button onclick="closePortfolio()" class="text-gray-500 hover:text-gray-700 text-3xl">×</button>
            </div>

            <div class="text-center">
                <img id="portfolioImage" src="" alt="Portfolio"
                    class="portfolio-modal-img mx-auto rounded-lg shadow-lg">
                <div class="flex justify-center gap-4 mt-6">
                    <button onclick="prevImage()" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">←
                        Prev</button>
                    <button onclick="nextImage()" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">Next
                        →</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentLocation = 'all';
        let currentCategory = 'all';
        let currentPrice = 'all';
        let portfolioImages = [];
        let currentImageIndex = 0;

        // Filter functionality
        document.getElementById('locationSelect').addEventListener('change', function() {
            currentLocation = this.value;
            filterVendors();
        });

        document.getElementById('categorySelect').addEventListener('change', function() {
            currentCategory = this.value;
            filterVendors();
        });

        document.getElementById('priceSelect').addEventListener('change', function() {
            currentPrice = this.value;
            filterVendors();
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            filterVendors();
        });

        function filterVendors() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const vendorCards = document.querySelectorAll('.vendor-card');
            let visibleCount = 0;

            vendorCards.forEach(card => {
                const location = card.dataset.location;
                const category = card.dataset.category;
                const price = card.dataset.price;
                const name = card.dataset.name.toLowerCase();

                const locationMatch = currentLocation === 'all' || location === currentLocation;
                const categoryMatch = currentCategory === 'all' || category === currentCategory;
                const priceMatch = currentPrice === 'all' || price === currentPrice;
                const searchMatch = searchTerm === '' || name.includes(searchTerm);

                if (locationMatch && categoryMatch && priceMatch && searchMatch) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Show/hide no results message
            const noResults = document.getElementById('noResults');
            if (visibleCount === 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Contact functions
        function contactVendor(vendorName, phoneNumber) {
            const message =
                `Halo, saya tertarik dengan layanan ${vendorName}. Bisa tolong berikan informasi lebih detail tentang paket dan ketersediaan?`;
            const whatsappUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
            window.open(whatsappUrl, '_blank');
        }

        function callVendor(phoneNumber) {
            window.open(`tel:${phoneNumber}`, '_self');
        }

        // Portfolio functions
        function openPortfolio(images, startIndex = 0) {
            portfolioImages = images;
            currentImageIndex = startIndex;
            document.getElementById('portfolioImage').src = portfolioImages[currentImageIndex];
            document.getElementById('portfolioModal').classList.remove('hidden');
        }

        function closePortfolio() {
            document.getElementById('portfolioModal').classList.add('hidden');
        }

        function prevImage() {
            currentImageIndex = (currentImageIndex - 1 + portfolioImages.length) % portfolioImages.length;
            document.getElementById('portfolioImage').src = portfolioImages[currentImageIndex];
        }

        function nextImage() {
            currentImageIndex = (currentImageIndex + 1) % portfolioImages.length;
            document.getElementById('portfolioImage').src = portfolioImages[currentImageIndex];
        }

        // Close modal when clicking outside
        document.getElementById('portfolioModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePortfolio();
            }
        });

        // Initialize
        filterVendors();
    </script>
    <script>
        (function() {
            function c() {
                var b = a.contentDocument || a.contentWindow.document;
                if (b) {
                    var d = b.createElement('script');
                    d.innerHTML =
                        "window.__CF$cv$params={r:'967eca62960093d2',t:'MTc1Mzk4MjY3OS4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
