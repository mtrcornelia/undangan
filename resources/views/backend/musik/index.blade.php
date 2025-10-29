@extends('backend.layout.layout')

@section('content')
    <div class="container mx-auto px-4 py-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen musik</h1>
            <button onclick="openModal('create')"
                class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                + Tambah musik
            </button>
        </div>

        <!-- DataTable -->
        <div class="bg-white shadow rounded-lg p-4">
            <table id="musikTable" class="display w-full text-sm text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="py-2 px-3">ID</th>
                        <th class="py-2 px-3">Judul</th>
                        <th class="py-2 px-3">Penyanyi</th>
                        <th class="py-2 px-3">File Lagu</th>
                        <th class="py-2 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($musik as $musik)
                        <tr>
                            <td class="py-2 px-3">{{ $musik->id }}</td>
                            <td class="py-2 px-3">{{ $musik->judul }}</td>
                            <td class="py-2 px-3">{{ $musik->penyanyi }}</td>
                            <td class="py-2 px-3">
                                @if ($musik->file)
                                    <audio controls>
                                        <source src="{{ asset('musik/' . $musik->file) }}" type="audio/mpeg">
                                        Browser kamu tidak mendukung pemutar audio.
                                    </audio>
                                @else
                                    <span class="text-gray-500">Tidak ada file</span>
                                @endif
                            </td>

                            <td class="py-2 px-3 space-x-2">
                                <button onclick='openModal("edit", @json($musik))'
                                    class="bg-purple-200 hover:bg-purple-300 text-purple-800 px-4 py-2 rounded-lg mr-2 transition-all duration-300 transform hover:scale-105 shadow-md">
                                    ✏️ Edit
                                </button>
                                <button onclick='openModal("delete", @json($musik))'
                                    class="bg-pink-200 hover:bg-pink-300 text-pink-800 px-4 py-2 rounded-lg transition-all duration-300 transform hover:scale-105 shadow-md">
                                    🗑️ Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 id="modal-title" class="text-xl font-semibold mb-4"></h2>

            <!-- Form Create/Edit -->
            <form id="modal-form" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="method">
                <div id="form-input" class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Judul</label>
                    <input type="text" name="judul" id="judul-input"
                        class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                </div>
                <div id="form-input" class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Penyanyi</label>
                    <input type="text" name="penyanyi" id="penyanyi-input"
                        class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                </div>
                <div id="form-input" class="mb-4">
                    <label class="block mb-1 font-medium text-gray-700">Lagu</label>
                    <input type="file" name="file" id="file-input" accept=".mp3,.wav,.ogg"
                        class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                </div>

                <!-- Tombol -->
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">
                        Batal
                    </button>
                    <button type="submit" id="modal-submit"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-soft-pink to-soft-purple text-white rounded-lg hover:from-pink-400 hover:to-purple-400 font-small">
                        Simpan
                    </button>
                </div>
            </form>

            <!-- Konfirmasi Delete -->
            <div id="delete-confirm" class="hidden">
                <p class="mb-4">Apakah anda yakin ingin menghapus musik ini?</p>
                <div class="flex justify-end space-x-2">
                    <button type="button" onclick="closeModal()" class="bg-gray-300 hover:bg-gray-400 px-4 py-2 rounded">
                        Batal
                    </button>
                    <form id="delete-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#musikTable').DataTable({
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Tidak ada data ditemukan",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                    infoEmpty: "Data tidak tersedia",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        });

        function openModal(type, data = null) {
            document.getElementById('modal').classList.remove('hidden');
            document.getElementById('delete-confirm').classList.add('hidden');
            document.getElementById('form-input').classList.remove('hidden');
            document.getElementById('modal-submit').classList.remove('hidden');

            if (type === 'create') {
                document.getElementById('modal-title').innerText = 'Tambah musik';
                document.getElementById('modal-form').action = "{{ route('admin.musik.store') }}";
                document.getElementById('method').value = "";
                document.getElementById('judul-input').value = "";
                document.getElementById('penyanyi-input').value = "";
                document.getElementById('file-input').value = "";
                document.querySelector('#modal-form button[type="button"]').classList.remove('hidden');
            } else if (type === 'edit') {
                document.getElementById('modal-title').innerText = 'Edit musik';
                document.getElementById('modal-form').action = "/admin/musik/" + data.id;
                document.getElementById('method').value = "PUT";
                document.getElementById('judul-input').value = data.judul;
                document.getElementById('penyanyi-input').value = data.penyanyi;
                document.getElementById('file-input').value = "";
                document.querySelector('#modal-form button[type="button"]').classList.remove('hidden');
            } else if (type === 'delete') {
                document.getElementById('modal-title').innerText = 'Hapus musik';

                // Sembunyikan form input & tombol submit
                document.getElementById('form-input').classList.add('hidden');
                document.getElementById('modal-submit').classList.add('hidden');

                // Sembunyikan tombol batal bawaan form
                document.querySelector('#modal-form button[type="button"]').classList.add('hidden');

                // Tampilkan konfirmasi hapus
                document.getElementById('delete-confirm').classList.remove('hidden');
                document.getElementById('delete-form').action = "/admin/musik/" + data.id;
            }
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }
    </script>
@endsection
