@extends('frontend2.tema1.create_invitation')

@section('isi_data')
    <form action="{{ isset($pelanggan) ? route('pelanggan.update', $pelanggan->id) : route('pelanggan.store') }}"
        method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if (isset($pelanggan))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
            <!-- Bagian Form -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-lg flex flex-col h-full">
                <div class="space-y-6 overflow-y-auto pr-1 sm:pr-2" style="max-height: 80vh;">

                    <!-- Data Mempelai -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Data Mempelai</h3>
                        <input type="hidden" name="id_tema"
                            value="{{ isset($pelanggan) ? $pelanggan->id_tema : $tema->id }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Nama Mempelai Pria</label>
                                <input type="text" id="nama_suami" name="nama_suami"
                                    value="{{ old('nama_suami', $pelanggan->nama_suami ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:outline-none focus:border-soft-pink text-sm sm:text-base"
                                    placeholder="Nama lengkap">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Nama Mempelai Wanita</label>
                                <input type="text" id="nama_istri" name="nama_istri"
                                    value="{{ old('nama_istri', $pelanggan->nama_istri ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:outline-none focus:border-soft-pink text-sm sm:text-base"
                                    placeholder="Nama lengkap">
                            </div>
                        </div>
                    </div>

                    <!-- Data Orang Tua -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Data Orang Tua</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6">
                            <div>
                                <h4 class="font-medium text-gray-700 mb-2">Orang Tua Mempelai Pria</h4>
                                <div class="space-y-2 sm:space-y-3">
                                    <input type="text" name="ayah_suami" placeholder="Nama Ayah"
                                        value="{{ old('ayah_suami', $pelanggan->ayah_suami ?? '') }}"
                                        class="w-full px-3 py-2 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                                    <input type="text" name="ibu_suami" placeholder="Nama Ibu"
                                        value="{{ old('ibu_suami', $pelanggan->ibu_suami ?? '') }}"
                                        class="w-full px-3 py-2 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                                </div>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-700 mb-2">Orang Tua Mempelai Wanita</h4>
                                <div class="space-y-2 sm:space-y-3">
                                    <input type="text" name="ayah_istri" placeholder="Nama Ayah"
                                        value="{{ old('ayah_istri', $pelanggan->ayah_istri ?? '') }}"
                                        class="w-full px-3 py-2 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                                    <input type="text" name="ibu_istri" placeholder="Nama Ibu"
                                        value="{{ old('ibu_istri', $pelanggan->ibu_istri ?? '') }}"
                                        class="w-full px-3 py-2 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Acara -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Detail Acara</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Tanggal Acara</label>
                                <input type="date" name="tanggal_akad"
                                    value="{{ old('tanggal_akad', $pelanggan->tanggal_akad ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Waktu Acara</label>
                                <input type="time" name="waktu_akad"
                                    value="{{ old('waktu_akad', $pelanggan->waktu_akad ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-gray-700 text-sm font-medium mb-1">Lokasi Akad</label>
                                <input type="text" name="tempat_akad" placeholder="Alamat lengkap lokasi acara"
                                    value="{{ old('tempat_akad', $pelanggan->tempat_akad ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                        </div>
                    </div>

                    <!-- Detail Resepsi -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Detail Resepsi</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Tanggal Resepsi</label>
                                <input type="date" name="tanggal_resepsi"
                                    value="{{ old('tanggal_resepsi', $pelanggan->tanggal_resepsi ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-medium mb-1">Waktu Resepsi</label>
                                <input type="time" name="waktu_resepsi"
                                    value="{{ old('waktu_resepsi', $pelanggan->waktu_resepsi ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-gray-700 text-sm font-medium mb-1">Lokasi Resepsi</label>
                                <input type="text" name="tempat_resepsi" placeholder="Alamat lengkap lokasi resepsi"
                                    value="{{ old('tempat_resepsi', $pelanggan->tempat_resepsi ?? '') }}"
                                    class="w-full px-3 py-2 sm:px-4 sm:py-3 border rounded-lg focus:border-soft-pink text-sm sm:text-base">
                            </div>
                        </div>
                    </div>

                    <!-- Upload Foto -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Upload Foto</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- Foto Utama -->
                            <div class="flex flex-col items-center">
                                <label for="foto_utama"
                                    class="w-full border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-soft-pink cursor-pointer">
                                    📷 <br> Foto Utama
                                </label>
                                <input type="file" class="hidden" id="foto_utama" name="foto_utama" accept="image/*"
                                    onchange="previewImage(this, 'preview_foto_utama')">

                                <div class="w-24 h-24 sm:w-32 sm:h-32 mt-2">
                                    <img id="preview_foto_utama"
                                        src="{{ isset($pelanggan) && $pelanggan->foto_utama ? asset('uploads/foto/' . $pelanggan->foto_utama) : '' }}"
                                        class="w-full h-full object-cover rounded-lg shadow {{ isset($pelanggan) && $pelanggan->foto_utama ? '' : 'hidden' }}"
                                        alt="Preview Foto Utama">
                                </div>
                            </div>

                            <!-- Foto Suami -->
                            <div class="flex flex-col items-center">
                                <label for="foto_suami"
                                    class="w-full border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-soft-pink cursor-pointer">
                                    📷 <br> Mempelai Pria
                                </label>
                                <input type="file" class="hidden" id="foto_suami" name="foto_suami" accept="image/*"
                                    onchange="previewImage(this, 'preview_foto_suami')">

                                <div class="w-24 h-24 sm:w-32 sm:h-32 mt-2">
                                    <img id="preview_foto_suami"
                                        src="{{ isset($pelanggan) && $pelanggan->foto_suami ? asset('uploads/foto/' . $pelanggan->foto_suami) : '' }}"
                                        class="w-full h-full object-cover rounded-lg shadow {{ isset($pelanggan) && $pelanggan->foto_suami ? '' : 'hidden' }}"
                                        alt="Preview Foto Suami">
                                </div>
                            </div>

                            <!-- Foto Istri -->
                            <div class="flex flex-col items-center">
                                <label for="foto_istri"
                                    class="w-full border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-soft-pink cursor-pointer">
                                    📷 <br> Mempelai Wanita
                                </label>
                                <input type="file" class="hidden" id="foto_istri" name="foto_istri" accept="image/*"
                                    onchange="previewImage(this, 'preview_foto_istri')">

                                <div class="w-24 h-24 sm:w-32 sm:h-32 mt-2">
                                    <img id="preview_foto_istri"
                                        src="{{ isset($pelanggan) && $pelanggan->foto_istri ? asset('uploads/foto/' . $pelanggan->foto_istri) : '' }}"
                                        class="w-full h-full object-cover rounded-lg shadow {{ isset($pelanggan) && $pelanggan->foto_istri ? '' : 'hidden' }}"
                                        alt="Preview Foto Istri">
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Bagian Preview -->
            <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-lg flex flex-col h-full">
                <div class="space-y-6 overflow-y-auto pr-1 sm:pr-2" style="max-height: 80vh;">

                    <!-- Pilih Lagu -->
                    <div>
                        <label class="block mb-2 font-semibold">Pilih Lagu</label>
                        <button type="button" onclick="openMusicModal()"
                            class="bg-soft-blue text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg text-sm sm:text-base">
                            🎵 Pilih Lagu
                        </button>
                        <input type="hidden" name="id_musik" id="selectedMusic">
                        <p id="selectedMusicName" class="mt-2 text-gray-600 italic text-sm"></p>
                    </div>

                    <!-- Upload Gallery -->
                    <div>
                        <h4 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Upload Foto Gallery</h4>
                        <div
                            class="border-2 border-dashed border-gray-300 rounded-lg p-4 sm:p-6 text-center hover:border-soft-pink cursor-pointer">
                            <span class="text-3xl sm:text-4xl block mb-2">📷</span>
                            <span class="text-gray-600 text-sm sm:text-base">Klik untuk upload foto</span>
                            <input type="file" id="galleryInput" name="gallery[]" multiple accept="image/*"
                                class="mt-3 mb-4">

                            <!-- Preview untuk gambar baru -->
                            <div id="galleryPreview" class="grid grid-cols-3 gap-2 sm:gap-4"></div>

                            <!-- Gallery lama dari database -->
                            <div class="grid grid-cols-3 sm:grid-cols-4 gap-2 sm:gap-3">
                                @if ($pelanggan && $pelanggan->galleries && $pelanggan->galleries->count())
                                    @foreach ($pelanggan->galleries as $gallery)
                                        <div class="relative w-20 h-20 sm:w-24 sm:h-24">
                                            <img src="{{ asset('storage/' . $gallery->file) }}"
                                                class="w-full h-full object-cover rounded-lg shadow">
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Story -->
                    <div>
                        <h4 class="text-lg sm:text-xl font-bold text-gray-800 mb-3 sm:mb-4">Story Mempelai</h4>
                        <div id="storyContainer" class="space-y-4 sm:space-y-6">
                            @if (isset($pelanggan) && $pelanggan->stories->count())
                                @foreach ($pelanggan->stories as $index => $story)
                                    <div class="story-item border p-3 sm:p-4 rounded-lg">
                                        <input type="text" name="story[{{ $index }}][tahun]"
                                            placeholder="Tahun" value="{{ $story->tahun }}"
                                            class="w-full mb-2 border rounded p-2 text-sm sm:text-base">
                                        <input type="text" name="story[{{ $index }}][judul]"
                                            placeholder="Judul" value="{{ $story->judul }}"
                                            class="w-full mb-2 border rounded p-2 text-sm sm:text-base">
                                        <textarea name="story[{{ $index }}][deskripsi]" placeholder="Deskripsi"
                                            class="w-full border rounded p-2 text-sm sm:text-base">{{ $story->deskripsi }}</textarea>
                                    </div>
                                @endforeach
                            @else
                                <div class="story-item border p-3 sm:p-4 rounded-lg">
                                    <input type="text" name="story[0][tahun]" placeholder="Tahun"
                                        class="w-full mb-2 border rounded p-2 text-sm sm:text-base">
                                    <input type="text" name="story[0][judul]" placeholder="Judul"
                                        class="w-full mb-2 border rounded p-2 text-sm sm:text-base">
                                    <textarea name="story[0][deskripsi]" placeholder="Deskripsi" class="w-full border rounded p-2 text-sm sm:text-base"></textarea>
                                </div>
                            @endif
                        </div>

                        <button type="button" onclick="addStory()"
                            class="mt-3 sm:mt-4 bg-soft-blue text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg text-sm sm:text-base">
                            + Tambah Story
                        </button>
                    </div>

                    <!-- Submit -->
                    <button type="submit" id="fullPreview"
                        class="w-full mt-4 bg-soft-blue text-white px-3 py-2 sm:px-4 sm:py-2 rounded-lg text-sm sm:text-base">
                        {{ isset($pelanggan) ? 'Update' : 'Submit' }}
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
