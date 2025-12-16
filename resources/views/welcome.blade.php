<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sport Clinic</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid py-2 border-bottom d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-decoration-none text-body pe-3" href="#!"><i
                                class="bi bi-telephone me-2"></i>+012
                            345 6789</a>
                        <span class="text-body">|</span>
                        <a class="text-decoration-none text-body px-3" href="#!"><i
                                class="bi bi-envelope me-2"></i>kliniksport@gmail.com</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-body px-2" href="#!">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-body ps-2" href="#!">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
<div class="container-fluid sticky-top bg-white shadow-sm">
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
            <a href="index.html" class="navbar-brand">
                <h1 class="m-0 text-uppercase text-primary">
                    <i class="fa fa-clinic-medical me-2"></i>Sport Clinic
                </h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="index.html" class="nav-item nav-link active">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="service.html" class="nav-item nav-link">Service</a>
                </div>

                <!-- Button Login & Register -->
                <div class="d-flex ms-lg-3 mt-3 mt-lg-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 me-2">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-primary rounded-pill px-4">
                            Register
                        </a>
                    @endguest

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary rounded-pill px-4">
                            Dashboard
                        </a>
                    @endauth
                </div>
            </div>
        </nav>
    </div>
</div>

    <!-- Navbar End -->


    <!-- Hero Start -->
    <div class="container-fluid bg-primary py-5 mb-5 hero-header">
        <div class="container py-5">
            <div class="row justify-content-start">
                <div class="col-lg-8 text-center text-lg-start">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5"
                        style="border-color: rgba(256, 256, 256, .3) !important;">Selamat datang di Sport Clinic</h5>
                    <h1 class="display-1 text-white mb-md-4">Tempat terbaik solusi cedera olahraga</h1>
                    <div class="pt-2">
                        <a href="#!" class="btn btn-light rounded-pill py-md-3 px-md-5 mx-2">Buat Janji Dokter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hero End -->


    <!-- About Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row gx-5">
                <div class="col-lg-5 mb-5 mb-lg-0" style="min-height: 500px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute w-100 h-100 rounded" src="img/about.jpg"
                            style="object-fit: cover;">
                    </div>
                </div>
            <div class="col-lg-7">
                <div class="mb-4">
                    <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">About Us</h5>
                    <h1 class="display-4">Klinik Olahraga Terbaik Untuk Pemulihan & Performa Atlet Anda</h1>
                </div>
                <p>
                    Klinik Olahraga kami menyediakan layanan rehabilitasi, terapi fisik, dan peningkatan performa atlet 
                    bagi masyarakat umum maupun atlet profesional. Dengan fasilitas modern dan tenaga medis berpengalaman, 
                    kami berkomitmen membantu pasien kembali aktif berolahraga dengan aman, cepat, dan efektif.
                    Mulai dari penanganan cedera olahraga, fisioterapi, terapi manual, hingga program latihan 
                    penguatan otot yang dirancang khusus sesuai kebutuhan individu.
                </p>
                <div class="row g-3 pt-3">
                    <div class="col-sm-3 col-6">
                        <div class="bg-light text-center rounded-circle py-4">
                            <i class="fa fa-3x fa-user-md text-primary mb-3"></i>
                            <h6 class="mb-0">Tenaga Ahli<small class="d-block text-primary">Profesional</small></h6>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="bg-light text-center rounded-circle py-4">
                            <i class="fa fa-3x fa-heartbeat text-primary mb-3"></i>
                            <h6 class="mb-0">Rehabilitasi<small class="d-block text-primary">Cedera</small></h6>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="bg-light text-center rounded-circle py-4">
                            <i class="fa fa-3x fa-running text-primary mb-3"></i>
                            <h6 class="mb-0">Program<small class="d-block text-primary">Performance</small></h6>
                        </div>
                    </div>
                    <div class="col-sm-3 col-6">
                        <div class="bg-light text-center rounded-circle py-4">
                            <i class="fa fa-3x fa-hospital text-primary mb-3"></i>
                            <h6 class="mb-0">Fasilitas<small class="d-block text-primary">Lengkap</small></h6>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- About End -->


    <!-- Services Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Services</h5>
                <h1 class="display-4">Layanan Klinik Olahraga Profesional</h1>
            </div>
            <div class="row g-5">

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-running text-white"></i>
                        </div>
                        <h4 class="mb-3">Rehabilitasi Cedera Olahraga</h4>
                        <p class="m-0">Penanganan cedera otot, sendi, dan tulang untuk membantu pasien kembali beraktivitas dengan aman dan cepat.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-heartbeat text-white"></i>
                        </div>
                        <h4 class="mb-3">Fisioterapi & Terapi Manual</h4>
                        <p class="m-0">Terapi fisik dan manual therapy untuk mengurangi nyeri, mengembalikan fungsi gerak, dan mempercepat pemulihan.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-dumbbell text-white"></i>
                        </div>
                        <h4 class="mb-3">Strength & Conditioning</h4>
                        <p class="m-0">Program latihan penguatan otot, kelincahan, dan stamina untuk meningkatkan performa atlet dan mencegah cedera.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-hand-paper text-white"></i>
                        </div>
                        <h4 class="mb-3">Sport Massage</h4>
                        <p class="m-0">Pijat sport untuk mengurangi ketegangan otot, memperbaiki sirkulasi darah, dan memaksimalkan pemulihan tubuh.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-band-aid text-white"></i>
                        </div>
                        <h4 class="mb-3">Taping & Bracing</h4>
                        <p class="m-0">Pemasangan kinesio tape untuk stabilisasi sendi & otot guna mengurangi nyeri dan menunjang aktivitas olahraga.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="service-item bg-light rounded d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="service-icon mb-4">
                            <i class="fa fa-2x fa-biking text-white"></i>
                        </div>
                        <h4 class="mb-3">Evaluasi Postur & Biomekanik</h4>
                        <p class="m-0">Analisis postur dan pola gerak untuk mencegah cedera berulang dan meningkatkan teknik olahraga.</p>
                        <a class="btn btn-lg btn-primary rounded-pill" href="#!">
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Services End -->


    <!-- Appointment Start -->
    <div class="container-fluid bg-primary my-5 py-5">
        <div class="container py-5">
            <div class="row gx-5">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="mb-4">
                        <h5 class="d-inline-block text-white text-uppercase border-bottom border-5">Appointment</h5>
                        <h1 class="display-4 text-white">Buat Janji Konsultasi di Klinik Olahraga</h1>
                    </div>
                    <p class="text-white mb-5">
                        Klinik Olahraga kami menyediakan layanan rehabilitasi cedera, fisioterapi, dan peningkatan performa olahraga.
                        Daftarkan diri Anda untuk konsultasi atau sesi terapi bersama fisioterapis dan dokter olahraga berpengalaman.
                    </p>
                    <a class="btn btn-dark rounded-pill py-3 px-5 me-3" href="#!">Lihat Jadwal Terapis</a>
                    <a class="btn btn-outline-light rounded-pill py-3 px-5" href="#!">Pelajari Layanan</a>
                </div>

                <div class="col-lg-6">
                    <div class="bg-white text-center rounded p-5">
                        <h1 class="mb-4">Formulir Janji Temu</h1>
                        <form>
                            <div class="row g-3">
                                <div class="col-12 col-sm-6">
                                    <select class="form-select bg-light border-0" style="height: 55px;">
                                        <option selected>Pilih Layanan</option>
                                        <option value="1">Rehabilitasi Cedera</option>
                                        <option value="2">Fisioterapi</option>
                                        <option value="3">Sport Massage</option>
                                        <option value="4">Taping & Bracing</option>
                                        <option value="5">Strength & Conditioning</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <select class="form-select bg-light border-0" style="height: 55px;">
                                        <option selected>Pilih Terapis / Dokter</option>
                                        <option value="1">Dr. Andi – SpOT</option>
                                        <option value="2">Fisio Putri, S.Ft</option>
                                        <option value="3">Fisio Raka, S.Ft</option>
                                    </select>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" class="form-control bg-light border-0" placeholder="Nama Lengkap"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <input type="text" class="form-control bg-light border-0" placeholder="No. Telepon"
                                        style="height: 55px;">
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="date" id="date" data-target-input="nearest">
                                        <input type="text" class="form-control bg-light border-0 datetimepicker-input"
                                            placeholder="Tanggal" data-target="#date" data-toggle="datetimepicker"
                                            style="height: 55px;">
                                    </div>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <div class="time" id="time" data-target-input="nearest">
                                        <input type="text" class="form-control bg-light border-0 datetimepicker-input"
                                            placeholder="Jam" data-target="#time" data-toggle="datetimepicker"
                                            style="height: 55px;">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-primary w-100 py-3" type="submit">
                                        Buat Janji Temu
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Appointment End -->


    <!-- Team Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Our Doctors</h5>
                <h1 class="display-4">Qualified Healthcare Professionals</h1>
            </div>
            <div class="owl-carousel team-carousel position-relative">
                <div class="team-item">
                    <div class="row g-0 bg-light rounded overflow-hidden">
                        <div class="col-12 col-sm-5 h-100">
                            <img class="img-fluid h-100" src="img/team-1.jpg" style="object-fit: cover;">
                        </div>
                        <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                            <div class="mt-auto p-4">
                                <h3>Doctor Name</h3>
                                <h6 class="fw-normal fst-italic text-primary mb-4">Cardiology Specialist</h6>
                                <p class="m-0">Dolor lorem eos dolor duo eirmod sea. Dolor sit magna rebum clita rebum
                                    dolor</p>
                            </div>
                            <div class="d-flex mt-auto border-top p-4">
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <div class="row g-0 bg-light rounded overflow-hidden">
                        <div class="col-12 col-sm-5 h-100">
                            <img class="img-fluid h-100" src="img/team-2.jpg" style="object-fit: cover;">
                        </div>
                        <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                            <div class="mt-auto p-4">
                                <h3>Doctor Name</h3>
                                <h6 class="fw-normal fst-italic text-primary mb-4">Cardiology Specialist</h6>
                                <p class="m-0">Dolor lorem eos dolor duo eirmod sea. Dolor sit magna rebum clita rebum
                                    dolor</p>
                            </div>
                            <div class="d-flex mt-auto border-top p-4">
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item">
                    <div class="row g-0 bg-light rounded overflow-hidden">
                        <div class="col-12 col-sm-5 h-100">
                            <img class="img-fluid h-100" src="img/team-3.jpg" style="object-fit: cover;">
                        </div>
                        <div class="col-12 col-sm-7 h-100 d-flex flex-column">
                            <div class="mt-auto p-4">
                                <h3>Doctor Name</h3>
                                <h6 class="fw-normal fst-italic text-primary mb-4">Cardiology Specialist</h6>
                                <p class="m-0">Dolor lorem eos dolor duo eirmod sea. Dolor sit magna rebum clita rebum
                                    dolor</p>
                            </div>
                            <div class="d-flex mt-auto border-top p-4">
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-twitter"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-3" href="#!"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="#!"><i
                                        class="fab fa-linkedin-in"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light mt-5 pt-5">
        <div class="container">
            <div class="row g-5">
                <!-- Info Klinik -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-primary text-uppercase border-bottom border-3 border-primary pb-2 mb-4">
                        Klinik Olahraga
                    </h4>
                    <p class="mb-4">
                        Klinik Olahraga kami menyediakan layanan terapi cedera olahraga, rehabilitasi, konsultasi dokter spesialis,
                        fisioterapi, serta program pemulihan performa atlet.
                    </p>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>Jl. Contoh No. 10, Surabaya, Indonesia</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>klinikolahraga@example.com</p>
                    <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>+62 812 3456 7890</p>
                </div>

                <!-- Navigasi -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-primary text-uppercase border-bottom border-3 border-primary pb-2 mb-4">Navigasi</h4>
                    <div class="d-flex flex-column">
                        <a class="text-light mb-2" href="/"><i class="fa fa-angle-right me-2"></i>Beranda</a>
                        <a class="text-light mb-2" href="/about"><i class="fa fa-angle-right me-2"></i>Tentang Kami</a>
                        <a class="text-light mb-2" href="/service"><i class="fa fa-angle-right me-2"></i>Layanan Klinik</a>
                        <a class="text-light mb-2" href="/dokter"><i class="fa fa-angle-right me-2"></i>Dokter & Fisioterapis</a>
                        <a class="text-light mb-2" href="/booking"><i class="fa fa-angle-right me-2"></i>Booking Janji Temu</a>
                        <a class="text-light" href="/contact"><i class="fa fa-angle-right me-2"></i>Kontak</a>
                    </div>
                </div>

                <!-- Newsletter & Sosial Media -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="text-primary text-uppercase border-bottom border-3 border-primary pb-2 mb-4">Newsletter</h4>
                    <form action="">
                        <div class="input-group">
                            <input type="text" class="form-control p-3 border-0" placeholder="Masukkan email Anda">
                            <button class="btn btn-primary px-4">Daftar</button>
                        </div>
                    </form>
                    <h6 class="text-primary text-uppercase mt-4 mb-3">Ikuti Kami</h6>
                    <div class="d-flex">
                        <a class="btn btn-primary btn-lg-square rounded-circle me-2" href="#!"><i class="fab fa-instagram"></i></a>
                        <a class="btn btn-primary btn-lg-square rounded-circle me-2" href="#!"><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-primary btn-lg-square rounded-circle me-2" href="#!"><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-primary btn-lg-square rounded-circle" href="#!"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="container-fluid bg-dark text-light border-top border-secondary py-4">
        <div class="container">
            <div class="row g-0">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">&copy; 2025 <strong class="text-primary">SIM Klinik Olahraga</strong>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Developed by <span class="text-primary">Nasa Ngainur Rohmah</span></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->



    <!-- Back to Top -->
    <a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>