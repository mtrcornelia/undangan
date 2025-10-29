@extends('backend.layout.layout')

@section('content')
    <div class="container mx-auto px-4 py-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Manajemen User</h1>
            <button onclick="openModal('create')"
                class="bg-gradient-to-r from-soft-pink to-soft-purple text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                + Tambah User
            </button>
        </div>

        <!-- DataTable -->
        <div class="bg-white shadow rounded-lg p-4">
            <table id="userTable" class="display w-full text-sm text-left">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="py-2 px-3">ID</th>
                        <th class="py-2 px-3">Name</th>
                        <th class="py-2 px-3">Email</th>
                        <th class="py-2 px-3">Level</th>
                        <th class="py-2 px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="py-2 px-3">{{ $user->id }}</td>
                            <td class="py-2 px-3">{{ $user->name }}</td>
                            <td class="py-2 px-3">{{ $user->email }}</td>
                            <td class="py-2 px-3">{{ $user->level }}</td>
                            <td class="py-2 px-3 space-x-2">
                                <button onclick='openModal("edit", @json($user))'
                                    class="bg-purple-200 hover:bg-purple-300 text-purple-800 px-4 py-2 rounded-lg mr-2 transition-all duration-300 transform hover:scale-105 shadow-md">
                                    ✏️ Edit
                                </button>
                                <button onclick='openModal("delete", @json($user))'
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
            <form id="modal-form" method="POST">
                @csrf
                <input type="hidden" name="_method" id="method">

                <div id="form-input">
                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Name</label>
                        <input type="text" name="name" id="name-input"
                            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email-input"
                            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Password</label>
                        <input type="password" name="password" id="password-input"
                            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                    </div>

                    <div class="mb-4">
                        <label class="block mb-1 font-medium text-gray-700">Level</label>
                        <select name="level" id="level-input"
                            class="w-full border px-3 py-2 rounded focus:outline-none focus:ring focus:ring-pink-200">
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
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
                <p class="mb-4">Apakah anda yakin ingin menghapus user ini?</p>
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
            $('#userTable').DataTable({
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
                document.getElementById('modal-title').innerText = 'Tambah User';
                document.getElementById('modal-form').action = "{{ route('admin.user.store') }}";
                document.getElementById('method').value = "";
                document.getElementById('name-input').value = "";
                document.getElementById('email-input').value = "";
                document.getElementById('password-input').value = "";
                document.getElementById('level-input').value = "user";
                document.querySelector('#modal-form button[type="button"]').classList.remove('hidden');
            } else if (type === 'edit') {
                document.getElementById('modal-title').innerText = 'Edit User';
                document.getElementById('modal-form').action = "/admin/user/" + data.id;
                document.getElementById('method').value = "PUT";
                document.getElementById('name-input').value = data.name;
                document.getElementById('email-input').value = data.email;
                document.getElementById('password-input').value = "";
                document.getElementById('level-input').value = data.level;
                document.querySelector('#modal-form button[type="button"]').classList.remove('hidden');
            } else if (type === 'delete') {
                document.getElementById('modal-title').innerText = 'Hapus User';

                // Sembunyikan form input & tombol submit
                document.getElementById('form-input').classList.add('hidden');
                document.getElementById('modal-submit').classList.add('hidden');

                // Sembunyikan tombol batal bawaan form
                document.querySelector('#modal-form button[type="button"]').classList.add('hidden');

                // Tampilkan konfirmasi hapus
                document.getElementById('delete-confirm').classList.remove('hidden');
                document.getElementById('delete-form').action = "/admin/user/" + data.id;
            }
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
        }
    </script>
@endsection
