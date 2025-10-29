@extends('backend.layout.layout')
@section('content')
    <div class="container mx-auto px-6 py-8">
        <div id="tema-section">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Kelola Tema</h2>
                    <p class="text-gray-600">Atur dan kelola tema undangan</p>
                </div>
                <button id="tambah-tema-btn"
                    class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                    + Tambah Tema
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($tema as $t)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden card-hover">
                        @if ($t->gambar)
                            <img src="{{ asset('storage/' . $t->gambar) }}" alt="{{ $t->nama_tema }}"
                                class="h-48 w-full object-cover">
                        @else
                            <div class="h-48 bg-gradient-to-br from-pastel-pink to-pastel-purple"></div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-bold text-gray-800">{{ $t->nama_tema }}</h3>
                            <p class="text-sm text-gray-600 mb-3">{{ $t->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-sm {{ $t->status == 'aktif' ? 'text-green-600' : 'text-yellow-600' }} font-medium">
                                    {{ ucfirst($t->status) }}
                                </span>
                                <div class="flex space-x-2">
                                    <button class="edit-btn text-soft-pink hover:text-soft-purple transition-colors"
                                        data-id="{{ $t->id }}" data-nama="{{ $t->nama_tema }}"
                                        data-harga="{{ $t->harga }}" data-link="{{ $t->link }}"
                                        data-deskripsi="{{ $t->deskripsi }}" data-kategori="{{ $t->id_kategori }}"
                                        data-status="{{ $t->status }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.tema.destroy', $t->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus tema {{ $t->nama_tema }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:text-red-900 transition-colors">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Modal Tambah/Edit Tema -->
        <div id="modal-overlay"
            class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
            <div id="modal-content" class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl max-h-[90vh] overflow-y-auto">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 id="modal-title" class="text-xl font-bold text-gray-800">Tambah Tema Baru</h3>
                        <button id="close-modal" class="text-gray-400 hover:text-gray-600">✖</button>
                    </div>

                    <!-- Form -->
                    <form id="tema-form" action="{{ route('admin.tema.store') }}" method="POST"
                        enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('POST')

                        <input type="hidden" name="id" id="tema-id">

                        <!-- Nama Tema -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Tema</label>
                            <input type="text" name="nama_tema" id="nama_tema"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink" required>
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Harga</label>
                            <input type="number" step="0.01" name="harga" id="harga"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink" required>
                        </div>

                        <!-- Link Demo -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Link Demo (opsional)</label>
                            <input type="url" name="link" id="link"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink">
                        </div>

                        <!-- Deskripsi -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink"></textarea>
                        </div>

                        <!-- Kategori -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select name="id_kategori" id="id_kategori"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->kategori }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" id="status"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink">
                                <option value="aktif">Aktif</option>
                                <option value="draft">Draft</option>
                            </select>
                        </div>

                        <!-- Upload Gambar -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Gambar Preview</label>
                            <input type="file" name="gambar" id="gambar" accept="image/*"
                                class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-soft-pink">
                        </div>

                        <!-- Tombol -->
                        <div class="flex space-x-3 pt-4">
                            <button type="button" id="cancel-btn"
                                class="flex-1 px-4 py-3 border text-gray-700 rounded-lg hover:bg-gray-50">Batal</button>
                            <button type="submit"
                                class="flex-1 px-4 py-3 bg-gradient-to-r from-soft-pink to-soft-purple text-white rounded-lg hover:from-pink-400 hover:to-purple-400 font-medium">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const tambahTemaBtn = document.getElementById('tambah-tema-btn');
        const modalOverlay = document.getElementById('modal-overlay');
        const closeModal = document.getElementById('close-modal');
        const cancelBtn = document.getElementById('cancel-btn');
        const modalTitle = document.getElementById('modal-title');
        const temaForm = document.getElementById('tema-form');

        // tombol tambah
        tambahTemaBtn.addEventListener('click', () => {
            temaForm.reset();
            temaForm.action = "{{ route('admin.tema.store') }}";
            temaForm.querySelector('input[name="_method"]').value = "POST";
            modalTitle.textContent = "Tambah Tema Baru";
            modalOverlay.classList.remove('hidden');
        });

        // tombol edit
        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                modalOverlay.classList.remove('hidden');
                modalTitle.textContent = "Edit Tema";

                temaForm.action = "/admin/tema/" + btn.dataset.id;
                temaForm.querySelector('input[name="_method"]').value = "PUT";

                document.getElementById('tema-id').value = btn.dataset.id;
                document.getElementById('nama_tema').value = btn.dataset.nama;
                document.getElementById('harga').value = btn.dataset.harga;
                document.getElementById('link').value = btn.dataset.link || '';
                document.getElementById('deskripsi').value = btn.dataset.deskripsi || '';
                document.getElementById('id_kategori').value = btn.dataset.kategori;
                document.getElementById('status').value = btn.dataset.status;
            });
        });

        closeModal.addEventListener('click', () => modalOverlay.classList.add('hidden'));
        cancelBtn.addEventListener('click', () => modalOverlay.classList.add('hidden'));
    </script>
@endsection
