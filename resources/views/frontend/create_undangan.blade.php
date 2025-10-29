<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Undangan - InviteMe</title>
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

        .step-active {
            background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
            color: white;
        }

        .step-completed {
            background: #10B981;
            color: white;
        }

        .step-inactive {
            background: #E5E7EB;
            color: #6B7280;
        }

        .preview-card {
            background: linear-gradient(135deg, #FFE1E6, #F0E1FF);
            min-height: 500px;
        }
    </style>
</head>

<body class="font-sans bg-gray-50">
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Buat Undangan - InviteMe</title>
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

            .step-active {
                background: linear-gradient(135deg, #FFB3C1, #D1B3FF);
                color: white;
            }

            .step-completed {
                background: #10B981;
                color: white;
            }

            .step-inactive {
                background: #E5E7EB;
                color: #6B7280;
            }

            .preview-card {
                background: linear-gradient(135deg, #FFE1E6, #F0E1FF);
                min-height: 500px;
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
                        <span class="ml-2 text-xl sm:text-2xl font-bold text-gray-800">InviteMe</span>
                    </div>
                    <a href="#" class="hidden sm:block text-gray-600 hover:text-soft-pink transition-colors">←
                        Kembali</a>
                </div>
            </div>
        </nav>

        <!-- Progress Steps -->
        <div class="bg-white py-4 sm:py-6 shadow-sm overflow-x-auto">
            <div class="max-w-4xl mx-auto px-2 sm:px-4">
                <div class="flex items-center justify-between min-w-[500px] sm:min-w-0">
                    <div class="flex items-center">
                        <div id="step1"
                            class="step-active w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm">
                            1</div>
                        <span class="ml-2 text-sm sm:text-base font-medium">Data Mempelai</span>
                    </div>
                    <div class="flex-1 h-1 bg-gray-200 mx-2 sm:mx-4">
                        <div id="progress1"
                            class="h-full bg-gradient-to-r from-soft-pink to-soft-purple w-0 transition-all duration-500">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <div id="step2"
                            class="step-inactive w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm">
                            2</div>
                        <span class="ml-2 text-sm sm:text-base font-medium text-gray-500">Preview</span>
                    </div>
                    <div class="flex-1 h-1 bg-gray-200 mx-2 sm:mx-4">
                        <div id="progress2"
                            class="h-full bg-gradient-to-r from-soft-pink to-soft-purple w-0 transition-all duration-500">
                        </div>
                    </div>

                    <div class="flex items-center">
                        <div id="step3"
                            class="step-inactive w-8 h-8 sm:w-10 sm:h-10 rounded-full flex items-center justify-center font-bold text-xs sm:text-sm">
                            3</div>
                        <span class="ml-2 text-sm sm:text-base font-medium text-gray-500">Akun & Bayar</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-6xl mx-auto px-2 sm:px-4 py-6 sm:py-8">
            <!-- Step 1: Data Form -->
            @yield('isi_data')

            <!-- Step 2: Full Preview -->
            @yield('full_preview')

            <!-- Step 3: Register -->
            <div id="registerForm" class="hidden">
                <div class="w-full max-w-md mx-auto bg-white rounded-2xl p-6 sm:p-8 shadow-lg">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-4 sm:mb-6 text-center">Buat Akun</h2>
                    <p class="text-gray-600 text-center mb-6 sm:mb-8">Buat akun untuk menyimpan dan mengelola undangan
                        Anda</p>
                    <!-- form isi -->
                </div>
            </div>

            <!-- Step 4: Login -->
            <div id="loginForm" class="hidden">
                <div class="w-full max-w-md mx-auto bg-white rounded-2xl p-6 sm:p-8 shadow-lg">
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-4 sm:mb-6 text-center">Login</h2>
                    <p class="text-gray-600 text-center mb-6 sm:mb-8">Masuk ke akun Anda untuk melanjutkan</p>
                    <!-- form isi -->
                </div>
            </div>

            <!-- Step 5: Payment -->
            @yield('bayar')

        </div>
    </body>

    </html>

</body>

</html>
