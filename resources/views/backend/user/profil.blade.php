@extends('backend.layout.layout')

@section('content')
    <div id="akun-section">
        <div class="max-w-4xl">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-800">Pengaturan Akun</h2>
                <p class="text-gray-600">Kelola informasi akun dan preferensi</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Informasi Pribadi</h3>
                        <form class="space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama
                                        Depan</label>
                                    <input type="text" value="Admin"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama
                                        Belakang</label>
                                    <input type="text" value="User"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" value="admin@inviteme.com"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    Telepon</label>
                                <input type="tel" value="+62 812-3456-7890"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-soft-pink">
                            </div>
                            <button type="submit"
                                class="bg-soft-pink text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Foto Profil</h3>
                        <div class="text-center">
                            <div
                                class="w-20 h-20 bg-soft-purple rounded-full flex items-center justify-center mx-auto mb-4">
                                <span class="text-white text-2xl font-bold">A</span>
                            </div>
                            <button class="text-soft-pink hover:text-soft-purple text-sm">
                                Ubah Foto
                            </button>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Keamanan</h3>
                        <div class="space-y-3">
                            <button class="w-full text-left text-sm text-gray-700 hover:text-soft-pink">
                                Ubah Password
                            </button>
                            <button class="w-full text-left text-sm text-gray-700 hover:text-soft-pink">
                                Autentikasi 2 Faktor
                            </button>
                            <button class="w-full text-left text-sm text-gray-700 hover:text-soft-pink">
                                Riwayat Login
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
