<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        {{ $pelanggan->nama_suami ?? 'Kenji' }} & {{ $pelanggan->nama_istri ?? 'Anggi' }} Wedding
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
</head>

<body class="bg-gray-100 bg-cover bg-center"
    style="background-image: url('{{ $pelanggan->background ?? '/images/tema2/bg1.jpg' }}');">

    <!-- Landing Page -->
    <div id="landing" class="h-screen bg-cover bg-center flex items-center justify-center relative"
        style="background-image: url('{{ $pelanggan->cover ?? '/images/tema2/2.png' }}');">
        <div class="bg-white/70 rounded-xl p-6 md:p-10 text-center shadow-lg animate-fade-in z-10 mx-4">
            <p class="text-sm md:text-base text-gray-700">We Invite You To The Wedding of</p>
            <h1 class="text-3xl md:text-4xl font-serif my-2">
                <span class="previewNamaPria">{{ $pelanggan->nama_suami ?? 'Kenji' }}</span> &
                <span class="previewNamaWanita">{{ $pelanggan->nama_istri ?? 'Anggi' }}</span>
            </h1>
            <button onclick="openInvitation()"
                class="mt-4 px-6 py-2 bg-amber-700 text-white rounded-lg shadow hover:bg-amber-800 transition duration-300">
                Open the Invitation 💌
            </button>
        </div>
    </div>

    <!-- Main Invitation -->
    <div id="invitation" class="hidden p-4 md:p-8 animate-fade-in relative">

        <!-- Mempelai -->
        <section
            class="relative flex flex-col items-center justify-center py-12 px-4 bg-white/70 shadow-xl rounded-xl mb-10">
            <h3 class="text-xl font-semibold mb-2">Mempelai</h3>
            <div class="mb-4">
                <p class="text-lg font-serif">{{ $pelanggan->nama_suami ?? 'Kenji Pratama' }}</p>
                <p class="text-sm text-gray-600">
                    Putra dari {{ $pelanggan->ayah_suami ?? 'Bapak Andi Pratama' }} &
                    {{ $pelanggan->ibu_pria ?? 'Ibu Siti Aminah' }}
                </p>
            </div>
            <p class="text-2xl font-bold text-amber-800">&</p>
            <div class="mt-4">
                <p class="text-lg font-serif">{{ $pelanggan->nama_istri ?? 'Anggi Ramadhani' }}</p>
                <p class="text-sm text-gray-600">
                    Putri dari {{ $pelanggan->ayah_istri ?? 'Bapak Bambang Sutrisno' }} &
                    {{ $pelanggan->ibu_wanita ?? 'Ibu Yuni Kartika' }}
                </p>
            </div>
        </section>

        <!-- Waktu & Tempat -->
        <section
            class="relative flex flex-col items-center justify-center py-12 px-4 bg-white/70 shadow-xl rounded-xl mb-10">
            <h3 class="text-xl font-semibold mb-4">Waktu & Tempat</h3>
            <div class="mb-6">
                <h4 class="text-lg font-semibold">Akad Nikah</h4>
                <p class="text-gray-700">
                    {{ $pelanggan->tanggal_akad ?? 'Minggu, 28 September 2025' }}<br>
                    {{ $pelanggan->waktu_akad ?? 'Pukul 09.00 WIB' }}
                </p>
                <p class="text-gray-600">{{ $pelanggan->tempat_akad ?? 'Masjid Al-Furqan, Batam Center' }}</p>
            </div>
            <div>
                <h4 class="text-lg font-semibold">Resepsi</h4>
                <p class="text-gray-700">
                    {{ $pelanggan->tanggal_resepsi ?? 'Minggu, 28 September 2025' }}<br>
                    {{ $pelanggan->Waktu_resepsi ?? 'Pukul 11.00 - 14.00 WIB' }}
                </p>
                <p class="text-gray-600">{{ $pelanggan->tempat_resepsi ?? 'Gedung Serbaguna Harmoni, Batam' }}</p>
            </div>
        </section>

        <!-- Galeri Foto -->
        <section
            class="relative flex flex-col items-center justify-center py-12 px-4 bg-white/70 shadow-xl rounded-xl mb-10">
            <div class="relative w-full max-w-md md:max-w-xl">
                @if ($pelanggan->galleries && $pelanggan->galleries->count())
                    @foreach ($pelanggan->galleries as $gallery)
                        <img src="{{ asset('storage/' . $gallery->file) }}"
                            class="rounded-xl mx-auto w-full mb-4 shadow-lg" alt="Foto Galeri">
                    @endforeach
                @else
                    <img src="/images/tema2/1.png" class="rounded-xl mx-auto w-full mb-4 shadow-lg" alt="Default">
                @endif

            </div>
        </section>
        {{-- @if ($pelanggan->musik && $pelanggan->musik->file)
            <audio id="bgMusic" loop>
                <source src="{{ asset('musik/' . $pelanggan->musik->file) }}" type="audio/mpeg">
                Browser Anda tidak mendukung pemutar musik.
            </audio>

            <button onclick="toggleMusic()"
                class="mt-2 px-4 py-2 bg-gray-800 text-white rounded-lg shadow hover:bg-gray-900 transition duration-300">
                🎵 Play / Pause Music
            </button>
        @endif --}}
        @if ($pelanggan->musik && $pelanggan->musik->file)
            <audio id="bgMusic" autoplay loop>
                <source src="{{ asset('musik/' . $pelanggan->musik->file) }}" type="audio/mpeg">
            </audio>
        @endif


    </div>

    <script>
        function openInvitation() {
            document.getElementById('landing').classList.add('hidden');
            document.getElementById('invitation').classList.remove('hidden');
        }
        // let music = document.getElementById("bgMusic");

        // function toggleMusic() {
        //     if (music.paused) {
        //         music.play();
        //     } else {
        //         music.pause();
        //     }
        // }

        let music = document.getElementById("bgMusic");

        function openInvitation() {
            document.getElementById('landing').classList.add('hidden');
            document.getElementById('invitation').classList.remove('hidden');

            // langsung play musik
            if (music) {
                music.play().catch(err => {
                    console.log("Autoplay diblokir browser, harus klik Play:", err);
                });
            }
        }

        function toggleMusic() {
            if (music.paused) {
                music.play();
            } else {
                music.pause();
            }
        }
    </script>


</body>

</html>
