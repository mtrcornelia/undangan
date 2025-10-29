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
                    <div
                        class="w-10 h-10 bg-gradient-to-r from-soft-pink to-soft-purple rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">I</span>
                    </div>
                    <span class="ml-2 text-xl md:text-2xl font-bold text-gray-800">InviteMe</span>
                </div>
                <a href="#" class="text-gray-600 text-sm md:text-base hover:text-soft-pink transition-colors">←
                    Kembali</a>
            </div>
        </div>
    </nav>


    <!-- Filters -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8">
        <!-- Category Filter -->
        <div class="mb-6 md:mb-8">
            <h3 class="text-base md:text-lg font-bold text-gray-800 mb-3 md:mb-4">Kategori Acara</h3>
            <div class="flex flex-wrap gap-2 md:gap-3">
                <button
                    class="filter-btn active px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="all">
                    Semua
                </button>
                <button
                    class="filter-btn px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="wedding">
                    💒 Wedding
                </button>
                <button
                    class="filter-btn px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="birthday">
                    🎂 Birthday
                </button>
                <button
                    class="filter-btn px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="graduation">
                    🎓 Graduation
                </button>
                <button
                    class="filter-btn px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="anniversary">
                    💕 Anniversary
                </button>
                <button
                    class="filter-btn px-4 md:px-6 py-1.5 md:py-2 rounded-full border border-gray-300 hover:border-soft-pink transition-colors text-sm md:text-base"
                    data-category="babyshower">
                    👶 Baby Shower
                </button>
            </div>
        </div>

        <!-- Theme Grid -->
        <div id="themeGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($tema as $t)
                <div
                    class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden theme-card flex flex-row sm:flex-col">

                    {{-- Gambar --}}
                    @if ($t->gambar)
                        <img src="{{ asset('storage/' . $t->gambar) }}" alt="{{ $t->nama_tema }}"
                            class="w-28 h-28 object-cover sm:w-full sm:h-40 md:h-48">
                    @else
                        <div
                            class="w-28 h-28 sm:w-full sm:h-40 md:h-48 bg-gradient-to-br from-pastel-pink to-pastel-purple">
                        </div>
                    @endif

                    {{-- Konten --}}
                    <div class="p-3 md:p-4 flex-1">
                        <h3 class="font-bold text-gray-800 text-base md:text-lg">{{ $t->nama_tema }}</h3>
                        <p class="text-xs md:text-sm text-gray-600 mb-2 md:mb-3">
                            {{ $t->deskripsi ?? 'Tidak ada deskripsi' }}
                        </p>

                        <div class="flex justify-between items-center mb-3 md:mb-4">
                            <span class="text-sm md:text-lg font-bold text-soft-pink">
                                Rp.{{ number_format($t->harga, 0, ',', '.') }}
                            </span>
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
</body>

</html>
