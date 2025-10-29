<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mengundangmu - Undangan Digital Terbaik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.html">
                <i class="fas fa-heart me-2"></i>Mengundangmu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="themes.html">Tema</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Harga</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">Kontak</a>
                    </li>
                </ul>
                <div class="navbar-nav">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Masuk</a>
                    <a class="btn btn-primary ms-2" href="#" data-bs-toggle="modal"
                        data-bs-target="#registerModal">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Buat Undangan Digital <span class="text-primary">Impianmu</span>
                    </h1>
                    <p class="lead mb-4">Ciptakan undangan pernikahan digital yang elegan dan berkesan dengan berbagai
                        tema menarik. Mudah dibuat, mudah dibagikan!</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="themes.html" class="btn btn-primary btn-lg">
                            <i class="fas fa-eye me-2"></i>Lihat Tema
                        </a>
                        <a href="#" class="btn btn-outline-primary btn-lg" data-bs-toggle="modal"
                            data-bs-target="#registerModal">
                            <i class="fas fa-plus me-2"></i>Buat Undangan
                        </a>
                    </div>
                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-check text-success me-2"></i>Gratis untuk tema dasar
                            <i class="fas fa-check text-success me-2 ms-3"></i>Responsive di semua device
                            <i class="fas fa-check text-success me-2 ms-3"></i>Mudah dibagikan
                        </small>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image">
                        <img src="/placeholder.svg?height=500&width=600" alt="Undangan Digital"
                            class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold mb-3">Mengapa Pilih Mengundangmu?</h2>
                    <p class="text-muted">Platform terbaik untuk membuat undangan digital yang memukau</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-palette fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Tema Beragam</h5>
                        <p class="text-muted">Pilihan tema undangan yang elegan dan modern sesuai dengan gaya
                            pernikahanmu</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Mobile Friendly</h5>
                        <p class="text-muted">Undangan yang responsif dan tampil sempurna di semua perangkat</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card text-center p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-share-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Mudah Dibagikan</h5>
                        <p class="text-muted">Bagikan undangan melalui WhatsApp, social media, atau QR code</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Themes -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold mb-3">Tema Populer</h2>
                    <p class="text-muted">Tema undangan terfavorit pilihan pengantin</p>
                </div>
            </div>
            <div class="row g-4" id="popularThemes">
                <!-- Themes will be loaded here -->
            </div>
            <div class="text-center mt-4">
                <a href="themes.html" class="btn btn-outline-primary">Lihat Semua Tema</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold mb-3">Testimoni Pengguna</h2>
                    <p class="text-muted">Apa kata mereka yang sudah menggunakan Mengundangmu</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="testimonial-card p-4 bg-white rounded-3 shadow-sm">
                        <div class="stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="mb-3">"Sangat mudah digunakan dan hasilnya sangat memuaskan. Tamu-tamu kami sangat
                            terkesan dengan undangan digitalnya!"</p>
                        <div class="d-flex align-items-center">
                            <img src="/placeholder.svg?height=50&width=50" alt="Sarah" class="rounded-circle me-3"
                                width="50" height="50">
                            <div>
                                <h6 class="mb-0">Sarah & Ahmad</h6>
                                <small class="text-muted">Jakarta</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card p-4 bg-white rounded-3 shadow-sm">
                        <div class="stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="mb-3">"Tema-temanya sangat cantik dan elegan. Proses pembuatannya juga sangat cepat
                            dan praktis."</p>
                        <div class="d-flex align-items-center">
                            <img src="/placeholder.svg?height=50&width=50" alt="Budi" class="rounded-circle me-3"
                                width="50" height="50">
                            <div>
                                <h6 class="mb-0">Dina & Budi</h6>
                                <small class="text-muted">Bandung</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card p-4 bg-white rounded-3 shadow-sm">
                        <div class="stars mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="mb-3">"Fitur RSVP dan ucapan dari tamu sangat membantu. Recommended banget untuk
                            yang mau undangan digital!"</p>
                        <div class="d-flex align-items-center">
                            <img src="/placeholder.svg?height=50&width=50" alt="Maya" class="rounded-circle me-3"
                                width="50" height="50">
                            <div>
                                <h6 class="mb-0">Maya & Rizki</h6>
                                <small class="text-muted">Surabaya</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="py-5" id="pricing">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="fw-bold mb-3">Paket Harga</h2>
                    <p class="text-muted">Pilih paket yang sesuai dengan kebutuhanmu</p>
                </div>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card p-4 bg-white rounded-3 shadow-sm border">
                        <div class="text-center">
                            <h5 class="fw-bold">Gratis</h5>
                            <div class="price mb-3">
                                <span class="h2 fw-bold">Rp 0</span>
                            </div>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>3 Tema dasar</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Upload 5 foto</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>RSVP unlimited</li>
                                <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Ucapan tamu</li>
                                <li class="mb-2"><i class="fas fa-times text-danger me-2"></i>Musik background</li>
                            </ul>
                            <button class="btn btn-outline-primary w-100">Mulai Gratis</button>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card p-4 bg-primary text-white rounded-3 shadow-sm position-relative">
                        <div
                            class="badge bg-warning text-dark position-absolute top-0 start-50 translate-middle px-3 py-2">
                            Populer</div>
                        <div class="text-center">
                            <h5 class="fw-bold">Premium</h5>
                            <div class="price mb-3">
                                <span class="h2 fw-bold">Rp 50K</span>
                            </div>
                            <ul class="list-unstyled text-start">
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Semua tema premium</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Upload foto unlimited</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>RSVP unlimited</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Ucapan tamu</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>Musik background</li>
                                <li class="mb-2"><i class="fas fa-check me-2"></i>QR Code</li>
                            </ul>
                            <button class="btn btn-light text-primary w-100">Pilih Premium</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5" id="contact">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-heart me-2"></i>Mengundangmu
                    </h5>
                    <p class="text-light">Platform terbaik untuk membuat undangan digital yang memukau dan berkesan.
                    </p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-whatsapp fa-lg"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Menu</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.html" class="text-light text-decoration-none">Beranda</a>
                        </li>
                        <li class="mb-2"><a href="themes.html" class="text-light text-decoration-none">Tema</a>
                        </li>
                        <li class="mb-2"><a href="#pricing" class="text-light text-decoration-none">Harga</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i>info@mengundangmu.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i>+62 812-3456-7890</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Newsletter</h6>
                    <p class="text-light">Dapatkan update tema terbaru dan tips pernikahan</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Email Anda">
                        <button class="btn btn-primary" type="button">Subscribe</button>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 Mengundangmu. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Masuk ke Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="loginForm">
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="loginEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="loginPassword" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe">
                            <label class="form-check-label" for="rememberMe">Ingat saya</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </form>
                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none">Lupa password?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Daftar Akun Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="registerForm">
                        <div class="mb-3">
                            <label for="registerName" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="registerName" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="registerEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Password</label>
                            <input type="password" class="form-control" id="registerPassword" required>
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="confirmPassword" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="agreeTerms" required>
                            <label class="form-check-label" for="agreeTerms">
                                Saya setuju dengan <a href="#" class="text-decoration-none">syarat dan
                                    ketentuan</a>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="/js/script.js"></script>
</body>

</html>
