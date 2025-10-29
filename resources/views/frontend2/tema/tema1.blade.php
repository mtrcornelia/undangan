<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rizky & Amanda – Wedding Invitation</title>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6d4c41;
            --primary-light: #a1887f;
            --bg: #fdf6ec;
            --text: #3e2723;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg);
            color: var(--text);
            scroll-behavior: smooth;
        }

        /* Intro */
        .intro {
            position: relative;
            height: 100vh;
            background: url('/images/tema3/6.png') center/cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        .intro::before {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            z-index: 1;
        }

        .intro h1 {
            font-family: 'Great Vibes', cursive;
            font-size: clamp(48px, 8vw, 72px);
            margin-bottom: 10px;
            text-shadow: 2px 2px 8px #000;
            z-index: 2;
        }

        .intro p {
            font-size: clamp(16px, 2.5vw, 20px);
            margin-bottom: 30px;
            text-shadow: 1px 1px 4px #000;
            z-index: 2;
        }

        .intro button {
            padding: 14px 36px;
            font-size: 16px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: .3s;
            z-index: 2;
        }

        .intro button:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }

        /* floating flowers */
        .flower {
            position: fixed;
            width: 80px;
            opacity: .7;
            pointer-events: none;
            z-index: 0;
            animation: float 15s linear infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(-10vh) rotate(0deg);
            }

            100% {
                transform: translateY(110vh) rotate(360deg);
            }
        }

        /* content */
        .hero,
        .section,
        .footer {
            display: none;
        }

        .show-content .hero,
        .show-content .section,
        .show-content .footer {
            display: block;
            animation: fadeIn 1s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: none;
            }
        }

        .hero {
            background: var(--bg);
            text-align: center;
            padding: 100px 20px 60px;
        }

        .hero img {
            width: 70%;
            max-width: 400px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .hero h1 {
            font-family: 'Great Vibes', cursive;
            font-size: 48px;
            color: var(--primary);
        }

        .hero p {
            font-size: 18px;
            color: var(--text);
            margin-top: 10px;
        }

        .section {
            padding: 60px 20px;
            max-width: 900px;
            margin: auto;
            text-align: center;
        }

        .section h2 {
            font-size: 32px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .section p {
            line-height: 1.7;
            font-size: 16px;
            color: #5d4037;
        }

        .brown-border {
            border: 2px solid var(--primary-light);
            border-radius: 12px;
            padding: 30px;
            background: #fffaf0;
        }

        /* countdown */
        #countdown {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }

        #countdown div {
            background: #fff;
            border: 2px solid var(--primary-light);
            border-radius: 10px;
            padding: 15px 20px;
            min-width: 80px;
            font-weight: 700;
            color: var(--primary);
        }

        #countdown span {
            display: block;
            font-size: 28px;
        }

        /* timeline */
        .timeline {
            position: relative;
            margin-top: 40px;
            padding-left: 30px;
            text-align: left;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--primary-light);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 40px;
        }

        .timeline-item::before {
            content: '❤';
            position: absolute;
            left: -22px;
            top: 0;
            background: #fff;
            border: 2px solid var(--primary);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .timeline-item h4 {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--primary);
        }

        .timeline-item p {
            line-height: 1.5;
            font-size: 14px;
        }

        /* gallery carousel */
        /* wrapper tetap border cokelat */
        .gallery-wrap {
            overflow: hidden;
            border-radius: 12px;
            padding: 10px;
        }

        .gallery-swiper {
            display: flex;
            transition: transform .4s ease;
        }

        .gallery-swiper figure {
            flex: 0 0 100%;
            position: relative;
        }

        .gallery-swiper img {
            width: 100%;
            height: auto;
            border-radius: 8px;
            display: block;
        }

        /* dots indicator (opsional) */
        .swiper-dots {
            display: flex;
            justify-content: center;
            gap: 6px;
            margin-top: 10px;
        }

        .swiper-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #a1887f;
            cursor: pointer;
        }

        .swiper-dots .active {
            background: #6d4c41;
        }

        /* tablet 2 kolom */
        @media (min-width:600px) {
            .gallery-swiper figure {
                flex: 0 0 50%;
            }
        }

        /* desktop 3 kolom */
        @media (min-width:900px) {
            .gallery-swiper figure {
                flex: 0 0 33.333%;
            }
        }

        /* gift */
        .gift-box {
            display: inline-block;
            background: #fff;
            border: 2px dashed var(--primary-light);
            border-radius: 12px;
            padding: 20px;
            margin-top: 10px;
        }

        .gift-box p {
            margin: 0;
            font-family: 'Courier New', Courier, monospace;
            font-size: 14px;
            color: var(--primary);
        }

        /* floating WA / share */
        .floating {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            gap: 10px;
            z-index: 999;
        }

        .floating a {
            background: var(--primary);
            color: #fff;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .2);
            transition: .3s;
        }

        .floating a:hover {
            transform: translateY(-3px);
        }

        .floating .wa {
            background: #25d366;
        }

        .floating .share {
            background: #1877f2;
        }

        /* music toggle */
        #music-toggle {
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: var(--primary);
            border: none;
            color: #fff;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 3px 8px rgba(0, 0, 0, .2);
            z-index: 999;
        }
    </style>
</head>

<body>
    <!-- Intro -->
    <div class="intro" id="intro">
        <h1 data-aos="zoom-in"><span class="previewNamaPria">Rizky</span> & <span
                class="previewNamaWanita">Amanda</span>
        </h1>
        <p data-aos="fade-up" data-aos-delay="200">We’re tying the knot<br>15 Juni 2025</p>
        <button onclick="showInvitation()" data-aos="fade-up" data-aos-delay="400">Buka Undangan</button>
    </div>

    <!-- Floating flowers -->
    <img src="/images/tema3/a3.png" class="flower" style="left:5%;animation-duration:25s;">
    <img src="/images/tema3/a4.png" class="flower" style="left:30%;animation-duration:30s;">
    <img src="/images/tema3/a2.png" class="flower" style="left:60%;animation-duration:20s;">
    <img src="/images/tema3/a4a.png" class="flower" style="left:85%;animation-duration:35s;">

    <!-- Main content -->
    <div id="content">
        <!-- Hero -->
        <div class="hero" data-aos="fade-up">
            <img src="/images/tema3/6.png" alt="Couple">
            <h1>Rizky & Amanda</h1>
            <p>"Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu pasangan-pasangan..."<br>(Ar-Rum :
                21)</p>
        </div>

        <!-- Countdown -->
        <div class="section" data-aos="fade-up">
            <h2>Menuju Hari Bahagia</h2>
            <div id="countdown">
                <div><span id="days">--</span>Hari</div>
                <div><span id="hours">--</span>Jam</div>
                <div><span id="minutes">--</span>Menit</div>
                <div><span id="seconds">--</span>Detik</div>
            </div>
        </div>

        <!-- Couple -->
        <div class="section" data-aos="fade-up">
            <h2>Mempelai</h2>
            <div class="brown-border">
                <img src="/images/tema3/4.png" alt="Rizky" style="width:150px;border-radius:50%;margin-bottom:10px;">
                <h3>Rizky Pratama, S.T.</h3>
                <p>Putra dari Bapak Agus & Ibu Rini</p>
                <br>
                <img src="/images/tema3/5.png" alt="Amanda" style="width:150px;border-radius:50%;margin-bottom:10px;">
                <h3>Amanda Sari, S.E.</h3>
                <p>Putri dari Bapak Budi & Ibu Lestari</p>
            </div>
        </div>

        <!-- Love story -->
        <div class="section" data-aos="fade-up">
            <h2>Our Journey</h2>
            <div class="timeline brown-border">
                <div class="timeline-item">
                    <h4>2018 – First Meet</h4>
                    <p>Pertemuan di kampus yang tidak sengaja di perpustakaan.</p>
                </div>
                <div class="timeline-item">
                    <h4>2020 – Dating</h4>
                    <p>Menjalani hubungan jarak jauh selama pandemi.</p>
                </div>
                <div class="timeline-item">
                    <h4>2023 – Proposal</h4>
                    <p>Lamaran sederhana di taman kota dengan keluarga.</p>
                </div>
                <div class="timeline-item">
                    <h4>2025 – Wedding</h4>
                    <p>Melangkah ke jenjang pernikahan, 15 Juni 2025.</p>
                </div>
            </div>
        </div>

        <!-- Event details -->
        <div class="section" data-aos="fade-up">
            <h2>Detail Acara</h2>
            <div class="brown-border">
                <p><strong>Akad Nikah</strong><br>Sabtu, 15 Juni 2025 | 08:00 – 09:30 WIB<br>Gedung Graha Cempaka,
                    Ballroom Lt.2</p>
                <p><strong>Resepsi</strong><br>Sabtu, 15 Juni 2025 | 11:00 – 14:00 WIB<br>Gedung Graha Cempaka, Ballroom
                    Lt.2</p>
            </div>
        </div>

        <!-- Gallery -->
        <div class="section" data-aos="fade-up">
            <h2>Galeri</h2>

            <!-- wrapper yang tetap border cokelat -->
            <div class="brown-border gallery-wrap">
                <div class="gallery-swiper">
                    <!-- tiap foto -->
                    <figure>
                        <img src="/images/tema3/4.png" alt="Pre-wedding 1">
                    </figure>
                    <figure>
                        <img src="/images/tema3/5.png" alt="Pre-wedding 2">
                    </figure>
                    <figure>
                        <img src="/images/tema3/6.png" alt="Save-the-date">
                    </figure>
                    <!-- tambahkan lagi jika perlu -->
                </div>

                <!-- pagination dots (optional) -->
                <div class="swiper-dots" id="dots"></div>
            </div>
        </div>

        <!-- Location -->
        <div class="section" data-aos="fade-up">
            <h2>Lokasi</h2>
            <iframe class="brown-border"
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322286!2d106.8195613507864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b759%3A0x6b45e67356080477!2sGedung%20Graha%20Cempaka!5e0!3m2!1sid!2sid!4v1650000000000!5m2!1sid!2sid"
                width="100%" height="320" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>

        <!-- Gift -->
        <div class="section" data-aos="fade-up">
            <h2>Wedding Gift</h2>
            <p>Doa Anda adalah karunia terindah. Namun bila ingin memberi tanda kasih, dapat melalui:</p>
            <div class="gift-box">
                <p>BCA 1234567890<br>a.n. Rizky Pratama</p>
            </div>
        </div>

        <!-- RSVP -->
        <div class="section" data-aos="fade-up">
            <h2>Konfirmasi Kehadiran</h2>
            <a class="rsvp-btn" href="https://forms.gle/XXXX" target="_blank">Isi RSVP</a>
        </div>

        <footer class="footer">
            <p>Terima kasih atas doa & restu Anda.<br>See you on our special day!<br>&copy; 2025 Rizky & Amanda</p>
        </footer>

        <!-- Audio -->
        <audio id="bg-music" loop>
            <source src="/images/tema3/lagu3.mp3" type="audio/mpeg">
        </audio>
        <button id="music-toggle" onclick="toggleMusic()" title="Play/Pause">🔊</button>
    </div>

    <!-- Floating buttons -->
    <div class="floating">
        <a class="share" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
            target="_blank" title="Share"><i class="fab fa-facebook-f"></i></a>
        <a class="wa"
            href="https://wa.me/?text={{ urlencode('Hi! I\'m invited to Rizky & Amanda wedding. Check this out: ' . url()->current()) }}"
            target="_blank" title="Share via WA"><i class="fab fa-whatsapp"></i></a>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 1000
        });

        function showInvitation() {
            document.body.classList.add('show-content');
            document.getElementById('intro').style.display = 'none';
            document.getElementById('bg-music').play().catch(() => {});
        }

        // Countdown
        const target = new Date('2025-06-15T08:00:00');

        function updateCountdown() {
            const now = new Date();
            const diff = target - now;
            if (diff <= 0) {
                document.getElementById('countdown').innerHTML = '<p>Hari Bahagia Telah Tiba!</p>';
                return;
            }
            const d = Math.floor(diff / (1000 * 60 * 60 * 24));
            const h = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const m = Math.floor((diff / 1000 / 60) % 60);
            const s = Math.floor((diff / 1000) % 60);
            ['days', 'hours', 'minutes', 'seconds'].forEach((id, val) => document.getElementById(id).textContent = [d, h, m,
                s
            ][val]);
        }
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Music toggle
        const audio = document.getElementById('bg-music');
        const btn = document.getElementById('music-toggle');
        let playing = true;

        function toggleMusic() {
            if (playing) {
                audio.pause();
                btn.textContent = '🔇';
            } else {
                audio.play();
                btn.textContent = '🔊';
            }
            playing = !playing;
        }
    </script>
    <script>
        /* swipe & dots otomatis */
        (function() {
            const wrap = document.querySelector('.gallery-swiper');
            const dots = document.getElementById('dots');
            const total = wrap.children.length;
            if (!total) return;

            // buat dots
            for (let i = 0; i < total; i++) {
                const d = document.createElement('span');
                if (i === 0) d.classList.add('active');
                d.addEventListener('click', () => goTo(i));
                dots.appendChild(d);
            }

            let idx = 0;

            function goTo(i) {
                idx = i;
                wrap.style.transform = `translateX(-${i*100/total}%)`;
                dots.querySelectorAll('span').forEach((s, k) => s.classList.toggle('active', k === i));
            }

            // touch swipe
            let startX = 0;
            wrap.addEventListener('touchstart', e => startX = e.touches[0].clientX);
            wrap.addEventListener('touchend', e => {
                const dx = e.changedTouches[0].clientX - startX;
                if (dx > 50) idx = Math.max(idx - 1, 0);
                else if (dx < -50) idx = Math.min(idx + 1, total - 1);
                goTo(idx);
            });
        })();
    </script>
</body>

</html>
