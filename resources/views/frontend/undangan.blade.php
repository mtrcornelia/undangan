<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Undangan Pernikahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            box-sizing: border-box;
        }

        .pastel-gradient {
            background: linear-gradient(135deg, #fce7f3 0%, #e0e7ff 50%, #f0f9ff 100%);
        }

        .step-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .step-active .step-circle {
            background: linear-gradient(135deg, #a78bfa, #8b5cf6);
            border: 3px solid #7c3aed;
            color: white;
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        }

        .step-inactive .step-circle {
            background: #f1f5f9;
            border: 3px solid #e2e8f0;
            color: #9ca3af;
        }
    </style>
</head>

<body class="pastel-gradient min-h-screen py-8">
    <div class="max-w-4xl mx-auto px-3 sm:px-4">
        <!-- Header -->
        <div class="text-center mb-6 sm:mb-8">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-800 mb-2">💕 Buat Undangan Pernikahan</h1>
            <p class="text-sm sm:text-base text-gray-600">Buat undangan impian Anda dalam 4 langkah mudah</p>
        </div>

        <!-- Progress Steps -->
        <div class="flex justify-between mb-8 relative px-2">
            <div class="absolute top-6 left-0 w-full h-0.5 bg-gray-300 z-0"></div>
            <div id="progressBar" class="absolute top-6 left-0 h-0.5 bg-purple-400 z-10 transition-all duration-500"
                style="width: 25%"></div>

            <div class="step step-active flex flex-col items-center z-20" id="step1Indicator">
                <div class="step-circle mb-2"><span>💑</span></div>
                <span class="text-xs sm:text-sm font-medium text-gray-700">Data</span>
            </div>

            <div class="step step-inactive flex flex-col items-center z-20" id="step2Indicator">
                <div class="step-circle mb-2"><span>📸</span></div>
                <span class="text-xs sm:text-sm font-medium text-gray-500">Media</span>
            </div>

            <div class="step step-inactive flex flex-col items-center z-20" id="step3Indicator">
                <div class="step-circle mb-2"><span>📝</span></div>
                <span class="text-xs sm:text-sm font-medium text-gray-500">Story</span>
            </div>

            <div class="step step-inactive flex flex-col items-center z-20" id="step4Indicator">
                <div class="step-circle mb-2"><span>💳</span></div>
                <span class="text-xs sm:text-sm font-medium text-gray-500">Preview</span>
            </div>
            <div class="step step-inactive flex flex-col items-center z-20" id="step5Indicator">
                <div class="step-circle mb-2"><span>💳</span></div>
                <span class="text-xs sm:text-sm font-medium text-gray-500">Bayar</span>
            </div>
        </div>

        <!-- Form Container -->
        <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl shadow-xl p-4 sm:p-6 lg:p-8">
            <form id="formUndangan"
                action="{{ isset($pelanggan) ? route('pelanggan.update', $pelanggan->id) : route('pelanggan.store') }}"
                method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if (isset($pelanggan))
                    @method('PUT')
                @endif



                <!-- STEP 1: Data Mempelai + Acara -->
                <div id="step1" class="step-content">
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4 sm:mb-6 text-center">👰🤵 Data Mempelai
                    </h2>
                    <input type="hidden" name="id_tema" value="{{ $tema->id }}">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8">
                        <!-- Suami -->
                        <div class="bg-blue-50/50 p-4 sm:p-6 rounded-xl">
                            <h3 class="font-semibold text-blue-800 mb-4">🤵 Mempelai Pria</h3>
                            <input type="text" id="nama_suami" name="nama_suami" placeholder="Nama Lengkap"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="text" id="ayah_suami" name="ayah_suami" placeholder="Nama Ayah"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="text" id="ibu_suami" name="ibu_suami" placeholder="Nama Ibu"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="file" id="foto_suami" name="foto_suami"
                                class="w-full px-3 py-2 border rounded-lg">
                        </div>
                        <!-- Istri -->
                        <div class="bg-pink-50/50 p-4 sm:p-6 rounded-xl">
                            <h3 class="font-semibold text-pink-800 mb-4">👰 Mempelai Wanita</h3>
                            <input type="text" name="nama_istri" placeholder="Nama Lengkap"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="text" name="ayah_istri" placeholder="Nama Ayah"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="text" name="ibu_istri" placeholder="Nama Ibu"
                                class="w-full mb-3 px-3 py-2 border rounded-lg">
                            <input type="file" name="foto_istri" class="w-full px-3 py-2 border rounded-lg">
                        </div>
                    </div>

                    <!-- Detail Akad -->
                    <div class="mt-6 bg-green-50/50 p-4 rounded-xl">
                        <h3 class="font-semibold text-green-800 mb-4">📅 Detail Akad</h3>
                        <input type="date" name="tanggal_akad" class="w-full mb-3 px-3 py-2 border rounded-lg">
                        <input type="time" name="waktu_akad" class="w-full mb-3 px-3 py-2 border rounded-lg">
                        <input type="text" name="tempat_akad" placeholder="Tempat Akad"
                            class="w-full px-3 py-2 border rounded-lg">
                    </div>

                    <!-- Detail Resepsi -->
                    <div class="mt-6 bg-yellow-50/50 p-4 rounded-xl">
                        <h3 class="font-semibold text-yellow-800 mb-4">🎉 Detail Resepsi</h3>
                        <input type="date" name="tanggal_resepsi" class="w-full mb-3 px-3 py-2 border rounded-lg">
                        <input type="time" name="waktu_resepsi" class="w-full mb-3 px-3 py-2 border rounded-lg">
                        <input type="text" name="tempat_resepsi" placeholder="Tempat Resepsi"
                            class="w-full mb-3 px-3 py-2 border rounded-lg">

                    </div>
                </div>

                <!-- STEP 2: Media -->
                <div id="step2" class="step-content hidden">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">📸 Upload Media</h2>
                    <input type="file" name="foto_utama" class="w-full mb-3 px-3 py-2 border rounded-lg">
                    <label class="block text-sm mb-2">Gallery (bisa pilih banyak)</label>
                    <input type="file" id="galleryInput" name="gallery[]" multiple accept="image/*"
                        class="w-full mb-3 px-3 py-2 border rounded-lg">
                    <label class="block text-sm mb-2">Pilih Musik</label>
                    <select name="id_musik" class="w-full px-3 py-2 border rounded-lg">
                        <option value="">-- Pilih Musik --</option>
                        @foreach ($musik as $m)
                            <option value="{{ $m->id }}">{{ $m->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- STEP 3: Story -->
                <div id="step3" class="step-content hidden">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">📝 Love Story</h2>
                    <div id="storyWrapper" class="space-y-3">
                        <div class="flex gap-2">
                            <input type="text" name="story_judul[]" placeholder="Judul Story"
                                class="w-1/3 px-3 py-2 border rounded-lg">
                            <input type="text" name="story_tanggal[]" placeholder="Tanggal"
                                class="w-1/3 px-3 py-2 border rounded-lg">
                            <input type="text" name="story_deskripsi[]" placeholder="Deskripsi"
                                class="w-1/3 px-3 py-2 border rounded-lg">
                        </div>
                    </div>
                    <button type="button" onclick="addStory()"
                        class="mt-3 px-4 py-2 bg-purple-500 text-white rounded-lg">+ Tambah Story</button>
                </div>

                <!-- STEP 4: Preview -->
                <div id="step4" class="hidden">
                    <h2 class="text-lg font-bold mb-4">Preview Undangan</h2>
                    <div id="previewContainer">
                        <iframe id="previewFrame" class="w-full h-[600px] border rounded-lg"></iframe>
                    </div>

                </div>

                <!-- STEP 5: Pembayaran -->
                <div id="step5" class="step-content hidden">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">💳 Pembayaran</h2>
                    <p class="text-center text-gray-600 mb-4">Silakan selesaikan pembayaran untuk mengaktifkan
                        undangan.</p>

                    <div class="bg-gray-50 p-4 rounded-lg shadow">
                        <p class="mb-2">Metode Pembayaran:</p>
                        <ul class="list-disc list-inside text-gray-700">
                            <li>Transfer Bank</li>
                            <li>QRIS</li>
                            <li>E-Wallet</li>
                        </ul>
                    </div>
                </div>

                <!-- NAV BUTTONS -->
                <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-200 gap-3">
                    <button type="button" id="prevBtn" onclick="changeStep(-1)"
                        class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hidden">← Sebelumnya</button>
                    <div class="flex-1"></div>
                    <button type="button" id="nextBtn" onclick="changeStep(1)"
                        class="px-6 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg shadow-lg">Lanjut
                        →</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 5;

        function showStep(step) {
            document.querySelectorAll('.step-content').forEach(el => el.classList.add('hidden'));
            document.getElementById('step' + step).classList.remove('hidden');

            // indikator aktif
            document.querySelectorAll('.step').forEach((el, i) => {
                el.classList.remove('step-active');
                if (i + 1 === step) el.classList.add('step-active');
            });

            // tombol prev
            document.getElementById('prevBtn').classList.toggle('hidden', step === 1);

            if (step < totalSteps - 1) {
                // Step 1 dan 2 → tombol next biasa
                document.getElementById('nextBtn').setAttribute('type', 'button');
                document.getElementById('nextBtn').textContent = "Lanjut →";
                document.getElementById('nextBtn').classList.remove('hidden');
            } else if (step === totalSteps - 1) {
                // Step 3 → tombol jadi submit
                document.getElementById('nextBtn').setAttribute('type', 'submit');
                document.getElementById('nextBtn').textContent = "Submit & Preview";
                document.getElementById('nextBtn').classList.remove('hidden');
            } else {
                // Step 4 = preview → tombol next hilang
                document.getElementById('nextBtn').classList.add('hidden');
            }

            // progress bar
            document.getElementById('progressBar').style.width = (step * 25) + "%";
        }


        function changeStep(dir) {
            if (currentStep + dir < 1 || currentStep + dir > totalSteps) return;
            currentStep += dir;
            showStep(currentStep);
        }

        function addStory() {
            let wrapper = document.getElementById('storyWrapper');
            let div = document.createElement('div');
            div.classList.add('flex', 'gap-2');
            div.innerHTML = `
        <input type="text" name="story_judul[]" placeholder="Judul Story" class="w-1/3 px-3 py-2 border rounded-lg">
        <input type="text" name="story_tanggal[]" placeholder="Tanggal" class="w-1/3 px-3 py-2 border rounded-lg">
        <input type="text" name="story_deskripsi[]" placeholder="Deskripsi" class="w-1/3 px-3 py-2 border rounded-lg">
      `;
            wrapper.appendChild(div);
        }

        document.addEventListener("DOMContentLoaded", () => showStep(currentStep));

        $('#formStep3').on('submit', function(e) {
            e.preventDefault();

            let formData = new FormData(this);

            $.ajax({
                url: "{{ route('pelanggan.store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    // masukkan hasil partial ke previewContainer
                    $('#previewContainer').html(response.html);

                    // pindah ke step 4 (fungsi stepper kamu)
                    goToStep(4);
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    console.log(errors);
                    alert("Ada error, cek console");
                }
            });
        });
    </script>
    <script>
        function loadPreview(pelangganId) {
            let url = "/pelanggan/" + pelangganId + "/preview";
            document.getElementById('previewFrame').src = url;
            // tampilkan step 4
            document.getElementById('step4').classList.remove('hidden');
        }
    </script>
</body>

</html>
