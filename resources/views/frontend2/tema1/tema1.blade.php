<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>The Wedding of Vitra & Ahmad</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Dancing+Script:wght@600&family=Poppins:wght@300;400&display=swap" rel="stylesheet">
  <!-- AOS -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <!-- Leaflet -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
  <style>
    :root{
      --coral:#f25f5c;
      --cream:#fff5e6;
      --gold:#c9a96e;
    }
    *{margin:0;padding:0;box-sizing:border-box}
    body{
      font-family:'Poppins',sans-serif;
      background:var(--cream);
      color:#333;
      overflow-x:hidden;
    }
    section{padding:80px 20px;text-align:center}
    .container{max-width:900px;margin:0 auto}
    h1,h2{font-family:'Playfair Display',serif}
    h2{color:var(--coral);margin-bottom:20px;font-size:2.2rem}
    p{line-height:1.6}
    .btn{
      background:var(--coral);
      color:#fff;
      padding:12px 28px;
      border:none;
      border-radius:50px;
      font-size:1rem;
      cursor:pointer;
      transition:.3s;
    }
    .btn:hover{background:#d64947}

    /* ==== OPENING COVER ==== */
    #cover{
      position:fixed;
      inset:0;
      background:url('https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1350&q=80') center/cover;
      display:flex;
      align-items:center;
      justify-content:center;
      z-index:9999;
      animation:fadeIn 1.5s forwards;
    }
    #cover::after{
      content:'';
      position:absolute;
      inset:0;
      background:rgba(0,0,0,.45);
    }
    .cover-content{
      position:relative;
      color:#fff;
      text-align:center;
      animation:scaleIn 1.2s .8s backwards;
    }
    .cover-content h1{
      font-family:'Dancing Script',cursive;
      font-size:3rem;
      margin-bottom:10px;
    }
    .cover-content p{margin-bottom:30px;font-size:1.1rem}
    @keyframes fadeIn{from{opacity:0}to{opacity:1}}
    @keyframes scaleIn{from{transform:scale(.5);opacity:0}to{transform:scale(1);opacity:1}}

    /* ==== NAVBAR ==== */
    nav{
      position:fixed;
      top:-100px;left:0;right:0;
      background:#fff;
      box-shadow:0 2px 8px rgba(0,0,0,.1);
      z-index:100;
      display:flex;
      justify-content:center;
      gap:20px;
      padding:10px 0;
      transition:.5s;
    }
    nav.show{top:0}
    nav a{color:var(--coral);text-decoration:none;font-weight:600}

    /* ==== COUNTDOWN ==== */
    #countdown{
      display:flex;justify-content:center;gap:20px;margin:30px 0
    }
    #countdown div{
      background:#fff;
      border-radius:10px;
      padding:15px 25px;
      box-shadow:0 4px 10px rgba(0,0,0,.1);
    }
    #countdown span{display:block;font-size:2rem;font-weight:700;color:var(--gold)}

    /* ==== RSVP FORM ==== */
    form{display:flex;flex-direction:column;gap:15px;max-width:400px;margin:0 auto}
    input,select,textarea{
      padding:12px;border:1px solid #ccc;border-radius:8px;font-family:inherit
    }

    /* ==== GIFT ==== */
    .gift-card{
      background:#fff;
      padding:20px;border-radius:12px;
      box-shadow:0 4px 12px rgba(0,0,0,.1);
      max-width:400px;margin:0 auto
    }
    .gift-card img{width:100px;margin-bottom:10px}

    /* ==== FOOTER ==== */
    footer{background:var(--coral);color:#fff;padding:30px 20px}

    /* ==== RESPONSIVE ==== */
    @media(max-width:600px){
      #countdown{gap:10px}
      #countdown div{padding:10px 15px}
      #countdown span{font-size:1.4rem}
    }
  </style>
</head>

<body>

  <!-- ===== OPENING COVER ===== -->
  <section id="cover">
    <div class="cover-content">
      <h1>Vitra & Ahmad</h1>
      <p>We invite you to celebrate our wedding</p>
      <button class="btn" onclick="openInvitation()">Open Invitation</button>
    </div>
  </section>

  <!-- ===== NAVBAR ===== -->
  <nav id="navbar">
    <a href="#bride">Couple</a>
    <a href="#event">Event</a>
    <a href="#gallery">Gallery</a>
    <a href="#rsvp">RSVP</a>
    <a href="#gift">Gift</a>
  </nav>

  <!-- ===== HERO ===== -->
  <section id="hero">
    <div class="container" data-aos="fade-up">
      <h1 style="font-family:'Dancing Script',cursive;font-size:3.5rem;color:var(--gold)">Vitra & Ahmad</h1>
      <p style="font-size:1.1rem;margin:10px 0">Kepada Yth.<br>Bapak/Ibu/Saudara/i</p>
      <p style="margin-bottom:30px">Tanpa mengurangi rasa hormat, kami mengundang Anda untuk hadir dan memberikan doa restu kepada kami.</p>
      <div id="countdown">
        <div><span id="days">00</span>Days</div>
        <div><span id="hours">00</span>Hours</div>
        <div><span id="minutes">00</span>Minutes</div>
        <div><span id="seconds">00</span>Seconds</div>
      </div>
    </div>
  </section>

  <!-- ===== BRIDE & GROOM ===== -->
  <section id="bride">
    <div class="container">
      <div data-aos="fade-right">
        <h2>Vitra Ari Yanti</h2>
        <p>Putri dari Bapak (nama bapak) & Ibu (nama ibu)</p>
      </div>
      <div style="font-size:3rem;color:var(--gold);margin:20px 0">&</div>
      <div data-aos="fade-left">
        <h2>Ahmad Sidik Prayitna, S.Ag</h2>
        <p>Putra dari Bapak (nama bapak) & Ibu (nama ibu)</p>
      </div>
    </div>
  </section>

  <!-- ===== EVENT ===== -->
  <section id="event">
    <div class="container">
      <h2 data-aos="fade-down">Wedding Event</h2>
      <div style="display:flex;flex-wrap:wrap;gap:30px;justify-content:center">
        <div data-aos="zoom-in">
          <h3>Akad Nikah</h3>
          <p>Sabtu, 12 Oktober 2025<br>08:00 WIB<br>Masjid Al-Ikhlas</p>
        </div>
        <div data-aos="zoom-in">
          <h3>Resepsi</h3>
          <p>Sabtu, 12 Oktober 2025<br>11:00 - 15:00 WIB<br>Gedung Surya Kencana</p>
        </div>
      </div>
      <div id="map" style="height:300px;margin-top:40px;border-radius:12px" data-aos="fade-up"></div>
    </div>
  </section>

  <!-- ===== GALLERY ===== -->
  <section id="gallery">
    <div class="container">
      <h2 data-aos="fade-down">Our Gallery</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:15px">
        <img src="https://source.unsplash.com/random/400x400?couple,1" data-aos="zoom-in"/>
        <img src="https://source.unsplash.com/random/400x400?couple,2" data-aos="zoom-in"/>
        <img src="https://source.unsplash.com/random/400x400?couple,3" data-aos="zoom-in"/>
        <img src="https://source.unsplash.com/random/400x400?couple,4" data-aos="zoom-in"/>
      </div>
    </div>
  </section>

  <!-- ===== RSVP ===== -->
  <section id="rsvp">
    <div class="container" data-aos="fade-up">
      <h2>RSVP</h2>
      <form id="rsvp-form">
        <input type="text" placeholder="Nama" required/>
        <input type="number" placeholder="Jumlah Tamu" required/>
        <select required>
          <option value="">Konfirmasi Kehadiran</option>
          <option>Hadir</option>
          <option>Tidak Hadir</option>
        </select>
        <textarea placeholder="Ucapan & Doa"></textarea>
        <button type="submit" class="btn">Kirim</button>
      </form>
    </div>
  </section>

  <!-- ===== GIFT ===== -->
  <section id="gift">
    <div class="container" data-aos="fade-up">
      <h2>Wedding Gift</h2>
      <div class="gift-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/BRI_Logo.svg/1200px-BRI_Logo.svg.png" alt="BRI"/>
        <p><strong>Bank BRI</strong><br>a.n. Ahmad Sidik<br>1234-5678-9012-3456</p>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p>Terima kasih atas doa & restunya</p>
    <p style="font-family:'Dancing Script',cursive;font-size:2rem;color:#fff">Vitra & Ahmad</p>
    <p style="font-size:.8rem">© 2025 • Built with ❤️</p>
  </footer>

  <!-- Scripts -->
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
  <script>
    /* ===== OPEN INVITATION ===== */
    function openInvitation(){
      document.getElementById('cover').style.transform='translateY(-100%)';
      document.getElementById('cover').style.transition='1s';
      setTimeout(()=>document.getElementById('cover').style.display='none',1000);
      AOS.init({duration:1200,once:true});
      initMap();
      startCountdown();
    }

    /* ===== NAVBAR SCROLL ===== */
    window.addEventListener('scroll',()=>{
      const navbar=document.getElementById('navbar');
      if(window.scrollY>100) navbar.classList.add('show');
      else navbar.classList.remove('show');
    });

    /* ===== COUNTDOWN ===== */
    function startCountdown(){
      const target=new Date('2025-10-12T08:00:00');
      const els={days:0,hours:0,minutes:0,seconds:0};
      const update=()=>{
        const diff=target-new Date();
        if(diff<0) return;
        els.days=Math.floor(diff/(1000*60*60*24));
        els.hours=Math.floor((diff/(1000*60*60))%24);
        els.minutes=Math.floor((diff/1000/60)%60);
        els.seconds=Math.floor((diff/1000)%60);
        for(let k in els){
          document.getElementById(k).textContent=String(els[k]).padStart(2,'0');
        }
      };
      update();
      setInterval(update,1000);
    }

    /* ===== MAP ===== */
    function initMap(){
      const map=L.map('map').setView([-7.250445,112.768845],15);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
      L.marker([-7.250445,112.768845]).addTo(map)
        .bindPopup('Gedung Surya Kencana')
        .openPopup();
    }

    /* ===== RSVP FORM ===== */
    document.getElementById('rsvp-form').addEventListener('submit',e=>{
      e.preventDefault();
      alert('Terima kasih atas konfirmasinya!');
      e.target.reset();
    });
  </script>
</body>
</html>