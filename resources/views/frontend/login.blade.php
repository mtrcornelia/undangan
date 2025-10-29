<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk & Daftar - InviteMe</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pastel-pink': '#FFE1E6',
                        'pastel-blue': '#E1F0FF',
                        'pastel-purple': '#F0E1FF',
                        'soft-pink': '#FFB3C1',
                        'soft-purple': '#D1B3FF',
                        'soft-blue': '#B3D9FF'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gradient-to-br from-pink-100 via-purple-100 to-blue-100 min-h-screen flex items-center justify-center">

    <div class="max-w-md w-full space-y-8">
        <!-- Login Form -->
        <div id="loginForm" class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <div
                    class="bg-gradient-to-r from-pink-400 to-purple-500 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                    <i class="fas fa-user text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Selamat Datang Kembali</h2>
                <p class="text-gray-600 mt-2">Masuk ke akun InviteMe Anda</p>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" required
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="nama@email.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="Masukkan kata sandi">
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-pink-400 to-purple-500 text-white py-3 rounded-lg font-semibold shadow hover:shadow-lg transition transform hover:scale-105">
                    Masuk
                </button>
            </form>

            <p class="mt-8 text-center text-sm text-gray-600">
                Belum punya akun?
                <button type="button" onclick="showRegister()" class="text-pink-500 hover:text-purple-600 font-medium">
                    Daftar sekarang
                </button>
            </p>
        </div>

        <!-- Register Form -->
        <div id="registerForm" class="bg-white/80 backdrop-blur-lg rounded-2xl shadow-xl p-8 hidden">
            <div class="text-center mb-8">
                <div
                    class="bg-gradient-to-r from-pink-400 to-purple-500 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md">
                    <i class="fas fa-user-plus text-white text-2xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800">Bergabung dengan InviteMe</h2>
                <p class="text-gray-600 mt-2">Buat akun baru dan mulai membuat undangan</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="John Doe">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="nama@email.com">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kata Sandi</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="Minimal 8 karakter">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-400"
                        placeholder="Ulangi kata sandi">
                </div>

                {{-- <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                    <select name="level"
                        class="w-full border border-gray-300 px-3 py-3 rounded-lg focus:ring-2 focus:ring-pink-400">
                        <option value="user" selected>User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div> --}}

                <div class="flex items-start">
                    <input type="checkbox" required
                        class="w-4 h-4 text-pink-500 border-gray-300 rounded focus:ring-pink-400 mt-1">
                    <label class="ml-2 text-sm text-gray-600">
                        Saya setuju dengan <a href="#" class="text-pink-500 hover:text-purple-600">Syarat &
                            Ketentuan</a>
                        dan <a href="#" class="text-pink-500 hover:text-purple-600">Kebijakan Privasi</a>
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-pink-400 to-purple-500 text-white py-3 rounded-lg font-semibold shadow hover:shadow-lg transform hover:scale-105 transition-all">
                    Buat Akun
                </button>
            </form>

            <!-- Login Google -->
            <div class="mt-6">
                <a href="{{ route('google.redirect') }}"
                    class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-lg shadow-sm bg-white text-sm font-medium hover:bg-gray-50">
                    <i class="fab fa-google text-red-500"></i>
                    <span class="ml-2">Google</span>
                </a>
            </div>

            <p class="mt-4 text-center text-sm text-gray-600">
                Sudah punya akun?
                <button onclick="showLogin()" class="text-pink-500 hover:text-purple-600 font-medium">
                    Masuk di sini
                </button>
            </p>
        </div>
    </div>

    <script>
        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
        }

        function showRegister() {
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
        }
    </script>
</body>

</html>
