<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Tema Undangan - InviteMe</title>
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
        .theme-card {
            transition: all 0.3s ease;
        }
        .theme-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -5px rgba(0, 0, 0, 0.15);
        }
        .theme-preview {
            height: 200px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .filter-btn {
            transition: all 0.3s ease;
        }
        .filter-btn.active {
            background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
            color: white;
            transform: scale(1.05);
        }
        .search-container {
            position: relative;
        }
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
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
                <a href="#" class="text-gray-600 hover:text-soft-pink transition-colors">← Kembali ke Dashboard</a>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="gradient-bg py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-gray-800 mb-4">Pilih Tema Undangan</h1>
            <p class="text-xl text-gray-600 mb-8">Temukan tema yang sempurna untuk acara spesial Anda</p>
            
            <!-- Search Bar -->
            <div class="max-w-md mx-auto search-container">
                <span class="search-icon">🔍</span>
                <input type="text" id="searchInput" placeholder="Cari tema..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:border-soft-pink bg-white shadow-sm">
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Category Filter -->
        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Kategori Acara</h3>
            <div class="flex flex-wrap gap-3">
                <button class="filter-btn active px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="all">
                    Semua
                </button>
                <button class="filter-btn px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="wedding">
                    💒 Wedding
                </button>
                <button class="filter-btn px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="birthday">
                    🎂 Birthday
                </button>
                <button class="filter-btn px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="graduation">
                    🎓 Graduation
                </button>
                <button class="filter-btn px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="anniversary">
                    💕 Anniversary
                </button>
                <button class="filter-btn px-6 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors" data-category="babyshower">
                    👶 Baby Shower
                </button>
            </div>
        </div>

        <!-- Style Filter -->
        <div class="mb-8">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Style</h3>
            <div class="flex flex-wrap gap-3">
                <button class="style-filter active px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="all">
                    Semua Style
                </button>
                <button class="style-filter px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="classic">
                    Classic
                </button>
                <button class="style-filter px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="modern">
                    Modern
                </button>
                <button class="style-filter px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="elegant">
                    Elegant
                </button>
                <button class="style-filter px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="fun">
                    Fun
                </button>
                <button class="style-filter px-4 py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm" data-style="minimalist">
                    Minimalist
                </button>
            </div>
        </div>

        <!-- Theme Grid -->
        <div id="themeGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <!-- Wedding Themes -->
            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="wedding" data-style="classic" data-name="Classic Rose">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #FFE1E6, #FFF0F5);">
                    <span class="text-6xl mb-2">💒</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Sarah & Ahmad</h4>
                        <p class="text-sm text-gray-600">Wedding Invitation</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.9
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Classic Rose</h3>
                <p class="text-sm text-gray-600 mb-3">Tema wedding klasik dengan nuansa pink rose yang romantis</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 150.000</span>
                    <span class="text-xs bg-pastel-pink text-pink-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Gallery Foto ✓ RSVP ✓ Music ✓ Maps
                </div>
                <button onclick="selectTheme('Classic Rose')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="wedding" data-style="modern" data-name="Modern Gold">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #FFF9E1, #FFFBEB);">
                    <span class="text-6xl mb-2">💍</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">John & Jane</h4>
                        <p class="text-sm text-gray-600">Modern Wedding</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.8
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Modern Gold</h3>
                <p class="text-sm text-gray-600 mb-3">Desain modern dengan aksen emas yang mewah</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 200.000</span>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Exclusive</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Animation ✓ Video ✓ RSVP ✓ Gift Registry
                </div>
                <button onclick="selectTheme('Modern Gold')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="wedding" data-style="elegant" data-name="Elegant Purple">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #F0E1FF, #FAF5FF);">
                    <span class="text-6xl mb-2">👑</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Royal Wedding</h4>
                        <p class="text-sm text-gray-600">Elegant Style</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.7
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Elegant Purple</h3>
                <p class="text-sm text-gray-600 mb-3">Tema elegan dengan nuansa ungu royal</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 175.000</span>
                    <span class="text-xs bg-pastel-purple text-purple-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Luxury Design ✓ RSVP ✓ Gallery ✓ Music
                </div>
                <button onclick="selectTheme('Elegant Purple')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="wedding" data-style="minimalist" data-name="Simple White">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #F9FAFB, #FFFFFF);">
                    <span class="text-6xl mb-2">🤍</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Minimalist</h4>
                        <p class="text-sm text-gray-600">Clean & Simple</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.6
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Simple White</h3>
                <p class="text-sm text-gray-600 mb-3">Desain minimalis yang bersih dan elegan</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 100.000</span>
                    <span class="text-xs bg-pastel-green text-green-700 px-2 py-1 rounded-full">Basic</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Clean Design ✓ RSVP ✓ Maps ✓ Contact
                </div>
                <button onclick="selectTheme('Simple White')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <!-- Birthday Themes -->
            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="birthday" data-style="fun" data-name="Fun Rainbow">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #FEF3C7, #FDE68A, #F59E0B);">
                    <span class="text-6xl mb-2">🎂</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Happy Birthday!</h4>
                        <p class="text-sm text-gray-600">Let's Celebrate</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.8
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Fun Rainbow</h3>
                <p class="text-sm text-gray-600 mb-3">Tema birthday yang ceria dengan warna-warni</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 125.000</span>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Popular</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Animation ✓ RSVP ✓ Wish List ✓ Games
                </div>
                <button onclick="selectTheme('Fun Rainbow')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="birthday" data-style="classic" data-name="Sweet Pink">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #FCE7F3, #FDF2F8);">
                    <span class="text-6xl mb-2">🎀</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Sweet 17</h4>
                        <p class="text-sm text-gray-600">Birthday Party</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.7
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Sweet Pink</h3>
                <p class="text-sm text-gray-600 mb-3">Tema manis dengan nuansa pink untuk birthday</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 110.000</span>
                    <span class="text-xs bg-pastel-pink text-pink-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Sweet Design ✓ RSVP ✓ Photo Booth ✓ Music
                </div>
                <button onclick="selectTheme('Sweet Pink')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="birthday" data-style="modern" data-name="Cool Blue">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #DBEAFE, #EBF8FF);">
                    <span class="text-6xl mb-2">🎮</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Gaming Party</h4>
                        <p class="text-sm text-gray-600">Level Up!</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.9
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Cool Blue</h3>
                <p class="text-sm text-gray-600 mb-3">Tema modern dengan nuansa biru untuk birthday</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 135.000</span>
                    <span class="text-xs bg-pastel-blue text-blue-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Modern Design ✓ RSVP ✓ Games ✓ Countdown
                </div>
                <button onclick="selectTheme('Cool Blue')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <!-- Graduation Themes -->
            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="graduation" data-style="classic" data-name="Academic Blue">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #1E3A8A, #3B82F6);">
                    <span class="text-6xl mb-2 text-white">🎓</span>
                    <div class="text-center text-white">
                        <h4 class="font-bold">Graduation Day</h4>
                        <p class="text-sm">Class of 2024</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.8
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Academic Blue</h3>
                <p class="text-sm text-gray-600 mb-3">Tema wisuda klasik dengan nuansa akademis</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 120.000</span>
                    <span class="text-xs bg-pastel-blue text-blue-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Academic Design ✓ RSVP ✓ Achievement ✓ Gallery
                </div>
                <button onclick="selectTheme('Academic Blue')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="graduation" data-style="elegant" data-name="Success Gold">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #F59E0B, #FCD34D);">
                    <span class="text-6xl mb-2 text-white">🏆</span>
                    <div class="text-center text-white">
                        <h4 class="font-bold">Success Story</h4>
                        <p class="text-sm">Achievement</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.9
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Success Gold</h3>
                <p class="text-sm text-gray-600 mb-3">Tema wisuda mewah dengan aksen emas</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 160.000</span>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Exclusive</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Luxury Design ✓ RSVP ✓ Timeline ✓ Quotes
                </div>
                <button onclick="selectTheme('Success Gold')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <!-- Anniversary Themes -->
            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="anniversary" data-style="elegant" data-name="Romantic Red">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #DC2626, #EF4444);">
                    <span class="text-6xl mb-2 text-white">💕</span>
                    <div class="text-center text-white">
                        <h4 class="font-bold">Anniversary</h4>
                        <p class="text-sm">Love Story</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.8
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Romantic Red</h3>
                <p class="text-sm text-gray-600 mb-3">Tema anniversary romantis dengan nuansa merah</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 140.000</span>
                    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Romantic Design ✓ RSVP ✓ Love Story ✓ Music
                </div>
                <button onclick="selectTheme('Romantic Red')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="anniversary" data-style="classic" data-name="Golden Years">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #F59E0B, #FCD34D);">
                    <span class="text-6xl mb-2 text-white">💛</span>
                    <div class="text-center text-white">
                        <h4 class="font-bold">50th Anniversary</h4>
                        <p class="text-sm">Golden Wedding</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.7
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Golden Years</h3>
                <p class="text-sm text-gray-600 mb-3">Tema anniversary emas untuk perayaan istimewa</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 180.000</span>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Exclusive</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Golden Design ✓ RSVP ✓ Memory Lane ✓ Family Tree
                </div>
                <button onclick="selectTheme('Golden Years')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <!-- Baby Shower Themes -->
            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="babyshower" data-style="fun" data-name="Little Prince">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #DBEAFE, #BFDBFE);">
                    <span class="text-6xl mb-2">👶</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Baby Shower</h4>
                        <p class="text-sm text-gray-600">Little Prince</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.8
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Little Prince</h3>
                <p class="text-sm text-gray-600 mb-3">Tema baby shower untuk calon pangeran kecil</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 115.000</span>
                    <span class="text-xs bg-pastel-blue text-blue-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Cute Design ✓ RSVP ✓ Wish List ✓ Games
                </div>
                <button onclick="selectTheme('Little Prince')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>

            <div class="theme-card bg-white rounded-2xl p-6 shadow-lg" data-category="babyshower" data-style="fun" data-name="Sweet Princess">
                <div class="theme-preview mb-4" style="background: linear-gradient(135deg, #FCE7F3, #FDF2F8);">
                    <span class="text-6xl mb-2">👸</span>
                    <div class="text-center">
                        <h4 class="font-bold text-gray-800">Baby Shower</h4>
                        <p class="text-sm text-gray-600">Sweet Princess</p>
                    </div>
                    <div class="absolute bottom-2 right-2 bg-white rounded-full px-2 py-1 text-xs">
                        ⭐ 4.9
                    </div>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Sweet Princess</h3>
                <p class="text-sm text-gray-600 mb-3">Tema baby shower untuk calon putri kecil</p>
                <div class="flex justify-between items-center mb-4">
                    <span class="text-lg font-bold text-soft-pink">Rp 115.000</span>
                    <span class="text-xs bg-pastel-pink text-pink-700 px-2 py-1 rounded-full">Premium</span>
                </div>
                <div class="text-xs text-gray-500 mb-4">
                    ✓ Princess Design ✓ RSVP ✓ Wish List ✓ Games
                </div>
                <button onclick="selectTheme('Sweet Princess')" class="w-full bg-gradient-to-r from-soft-pink to-soft-purple text-white py-2 rounded-lg hover:shadow-lg transition-all">
                    Pilih Tema
                </button>
            </div>
        </div>

        <!-- No Results -->
        <div id="noResults" class="hidden text-center py-16">
            <span class="text-6xl block mb-4">🔍</span>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Tema tidak ditemukan</h3>
            <p class="text-gray-600">Coba ubah filter atau kata kunci pencarian</p>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 text-center">
            <span class="text-6xl block mb-4">🎉</span>
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Tema Berhasil Dipilih!</h3>
            <p class="text-gray-600 mb-6">Tema "<span id="selectedThemeName"></span>" telah dipilih. Anda akan diarahkan ke halaman editor.</p>
            <button onclick="closeSuccessModal()" class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-8 py-3 rounded-lg hover:shadow-lg transition-all">
                Lanjut ke Editor
            </button>
        </div>
    </div>

    <script>
        let currentCategory = 'all';
        let currentStyle = 'all';

        // Filter functionality
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                filterThemes();
            });
        });

        document.querySelectorAll('.style-filter').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.style-filter').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentStyle = this.dataset.style;
                filterThemes();
            });
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            filterThemes();
        });

        function filterThemes() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const themeCards = document.querySelectorAll('.theme-card');
            let visibleCount = 0;

            themeCards.forEach(card => {
                const category = card.dataset.category;
                const style = card.dataset.style;
                const name = card.dataset.name.toLowerCase();

                const categoryMatch = currentCategory === 'all' || category === currentCategory;
                const styleMatch = currentStyle === 'all' || style === currentStyle;
                const searchMatch = searchTerm === '' || name.includes(searchTerm);

                if (categoryMatch && styleMatch && searchMatch) {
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

        function selectTheme(themeName) {
            document.getElementById('selectedThemeName').textContent = themeName;
            document.getElementById('successModal').classList.remove('hidden');
        }

        function closeSuccessModal() {
            document.getElementById('successModal').classList.add('hidden');
            // In real implementation, redirect to editor page
            // window.location.href = '/editor?theme=' + encodeURIComponent(themeName);
        }

        // Close modal when clicking outside
        document.getElementById('successModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSuccessModal();
            }
        });

        // Initialize
        filterThemes();
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'967ea5ee02cbfd3f',t:'MTc1Mzk4MTE4Ni4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
