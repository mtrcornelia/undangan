@extends('backend.layout.layout')

@section('content')
    <div id="dashboard-section" class="section">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Undangan</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">1,234</p>
                        <p class="text-green-600 text-sm mt-1">+15% bulan ini</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-pink rounded-lg flex items-center justify-center">
                        <span class="text-2xl">💌</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pelanggan Aktif</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">856</p>
                        <p class="text-blue-600 text-sm mt-1">+8% bulan ini</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-blue rounded-lg flex items-center justify-center">
                        <span class="text-2xl">👥</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Vendor Partner</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">42</p>
                        <p class="text-purple-600 text-sm mt-1">+3 vendor baru</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-purple rounded-lg flex items-center justify-center">
                        <span class="text-2xl">🏪</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm card-hover border border-gray-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Pendapatan</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">Rp 45M</p>
                        <p class="text-green-600 text-sm mt-1">+22% bulan ini</p>
                    </div>
                    <div class="w-12 h-12 bg-pastel-green rounded-lg flex items-center justify-center">
                        <span class="text-2xl">💰</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Grafik Penjualan</h3>
                <div class="h-64 gradient-bg rounded-lg flex items-center justify-center">
                    <p class="text-gray-600">Grafik akan ditampilkan di sini</p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-800">Undangan baru dibuat oleh Sarah</p>
                            <p class="text-xs text-gray-500">5 menit yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-800">Vendor baru bergabung: Catering Delicious</p>
                            <p class="text-xs text-gray-500">1 jam yang lalu</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm text-gray-800">Tema baru ditambahkan: Modern Minimalist</p>
                            <p class="text-xs text-gray-500">3 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
