@extends('backend.layout.layout')

@section('content')
    <div id="vendor-section" class="section hidden">
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Kelola Vendor</h2>
                    <p class="text-gray-600">Partner vendor dan layanan</p>
                </div>
                <button
                    class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                    + Tambah Vendor
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-soft-pink rounded-lg flex items-center justify-center">
                        <span class="text-2xl">🍰</span>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-bold text-gray-800">Sweet Bakery</h3>
                        <p class="text-sm text-gray-600">Kue & Dessert</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-600">📞 +62 21-1234-5678</p>
                    <p class="text-sm text-gray-600">📧 info@sweetbakery.com</p>
                    <p class="text-sm text-gray-600">📍 Jakarta Selatan</p>
                </div>
                <div class="flex justify-between items-center">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    <div class="flex space-x-2">
                        <button class="text-soft-pink hover:text-soft-purple">Detail</button>
                        <button class="text-gray-600 hover:text-gray-900">Edit</button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-soft-blue rounded-lg flex items-center justify-center">
                        <span class="text-2xl">📸</span>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-bold text-gray-800">Moment Photography</h3>
                        <p class="text-sm text-gray-600">Fotografi</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-600">📞 +62 21-8765-4321</p>
                    <p class="text-sm text-gray-600">📧 hello@momentphoto.com</p>
                    <p class="text-sm text-gray-600">📍 Jakarta Pusat</p>
                </div>
                <div class="flex justify-between items-center">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                    <div class="flex space-x-2">
                        <button class="text-soft-pink hover:text-soft-purple">Detail</button>
                        <button class="text-gray-600 hover:text-gray-900">Edit</button>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 card-hover">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-soft-purple rounded-lg flex items-center justify-center">
                        <span class="text-2xl">🎵</span>
                    </div>
                    <div class="ml-4">
                        <h3 class="font-bold text-gray-800">Harmony Music</h3>
                        <p class="text-sm text-gray-600">Musik & Entertainment</p>
                    </div>
                </div>
                <div class="space-y-2 mb-4">
                    <p class="text-sm text-gray-600">📞 +62 21-9999-8888</p>
                    <p class="text-sm text-gray-600">📧 booking@harmonymusic.com</p>
                    <p class="text-sm text-gray-600">📍 Jakarta Barat</p>
                </div>
                <div class="flex justify-between items-center">
                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Review</span>
                    <div class="flex space-x-2">
                        <button class="text-soft-pink hover:text-soft-purple">Detail</button>
                        <button class="text-gray-600 hover:text-gray-900">Edit</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
