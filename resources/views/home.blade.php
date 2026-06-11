<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UangNabung - Duit Aman, Masa Depan Nyaman.</title>

    <link rel="shortcut icon" href="{{ asset('Cara-menabung-yang-Benar-removebg-preview.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/modal.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Catamaran:wght@600;700;800;900&family=Rubik:wght@400;500;800&display=swap"
        rel="stylesheet">
</head>

<body id="top">
    {{-- Ini adalah pesan global, akan muncul di halaman jika modal tidak terbuka. --}}
    {{-- Untuk pesan di dalam modal, lihat bagian signupModalOverlay di bawah. --}}
    @if(session('success') && !request()->ajax())
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error') && !request()->ajax())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any() && !request()->ajax())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <h5>Oops! Ada beberapa masalah:</h5>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <header class="header" data-header>
        <div class="container">
            <a href="{{ url('/') }}" style="text-decoration: none;">
                <div style="display: flex; align-items: center;">
                    <img src="{{ asset('Cara-menabung-yang-Benar-removebg-preview.png') }}" alt="Logo"
                        style="width: 50px; height: 50px; margin-right: 10px;">
                    <span class="logo-text">UangNabung</span>
                </div>
            </a>

            <nav class="navbar" data-navbar>
                <button class="nav-close-btn" aria-label="close menu" data-nav-toggler>
                    <ion-icon name="close-sharp" aria-hidden="true"></ion-icon>
                </button>

                <ul class="navbar-list">
                    <li>
                        <a href="#home" class="navbar-link active" data-nav-link>Beranda</a>
                    </li>
                    <li>
                        <a href="#Tentang" class="navbar-link" data-nav-link>Tentang</a>
                    </li>
                    <li>
                        <a href="#class" class="navbar-link" data-nav-link>Fitur</a>
                    </li>
                    <li>
                        <a href="#blog" class="navbar-link" data-nav-link>Berita</a>
                    </li>
                    <li>
                        <a href="#contact" class="navbar-link" data-nav-link>Kontak Kami</a>
                    </li>
                </ul>
            </nav>

            <button class="btn btn-secondary" id="gabungButton">Gabung</button>

            <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
                <span class="line"></span>
                <span class="line"></span>
                <span class="line"></span>
            </button>

        </div>
    </header>

    <main>
        <article>
            <section class="section hero bg-dark has-after has-bg-image" id="home" aria-label="hero" data-section
                style="background-image: url('{{ asset('assets/images/hero-bg.png') }}')">
                <div class="container">
                    <div class="hero-content">
                        <h1 class="h1 hero-title">Duit Aman, Masa Depan Nyaman.</h1>
                        <p class="section-text">
                            UangNabung adalah tempat di mana kamu bisa belajar cara mengelola uang, menabung dengan cerdas, dan mencapai kebebasan finansial.
                        </p>
                        <a href="#" class="btn btn-primary">Mulai</a>
                    </div>

                    <div class="hero-banner">
                        <img src="{{ asset('assets/images/5f7580c6224f6_Menabung_Sejak_Dini-removebg-preview.png') }}" width="660" height="753" alt="hero banner" class="w-100">
                    </div>
                </div>
            </section>

            <section class="section about" id="Tentang" aria-label="Tentang">
                <div class="container">
                    <div class="about-banner has-after">
                        <img src="{{ asset('assets/images/ilustrasi-menabung-dan-investasi_169-removebg-preview.png') }}" width="660" height="1000" loading="lazy" alt="about banner"
                            class="w-100">
                    </div>

                    <div class="about-content">
                        <p class="section-subtitle">Tentang Kami</p>
                        <h2 class="h2 section-title">Selamat datang di UangNabung</h2>
                        <p class="section-text">
                            Menabung adalah langkah penting dalam mengelola keuangan yang dapat memberikan kestabilan dan keamanan finansial di masa depan. Di tengah ketidakpastian ekonomi, memiliki tabungan bukan hanya menjadi pilihan, melainkan kebutuhan.

                            UangNabung hadir untuk membantumu memahami pentingnya perencanaan keuangan sejak dini. Kami percaya bahwa setiap orang memiliki potensi untuk mencapai kebebasan finansial — asalkan dibekali dengan pengetahuan dan kebiasaan yang tepat.

                            Melalui platform ini, kamu akan mendapatkan berbagai tips menabung, strategi mengatur pengeluaran, cara investasi sederhana, serta edukasi finansial yang mudah dipahami dan aplikatif.
                        </p>
                        <p class="section-text">
                            Mulai kelola keuanganmu dengan cerdas! Bergabunglah dengan UangNabung dan temukan cara mudah menabung untuk masa depan yang lebih aman dan sejahtera...
                        </p>
                    </div>
                </div>
            </section>

            <section class="section video" aria-label="video" id="video">
                <div class="container">
                    <div class="video-card has-before has-bg-image"
                        style="background-image: url('{{ asset('assets/images/Yellow and Red Bright and Playful YouTube Thumbnail.png') }}')">
                        <h2 class="h2 card-title">Tips Menabung Untuk Masa Depan</h2>
                        <a href="https://www.youtube.com/watch?v=rI_hocXu1mc" target="_blank">
                            <button class="play-btn" aria-label="Tonton Video">
                                <ion-icon name="play-sharp" aria-hidden="true"></ion-icon>
                            </button>
                        </a>
                    </div>
                </div>
            </section>

            <section class="section class bg-dark has-bg-image" id="class" aria-label="class"
                style="background-image: url('{{ asset('assets/images/classes-bg.png') }}')">
                <div class="container">
                    <p class="section-subtitle">Andalan UangNabung</p>
                    <h2 class="h2 section-title text-center">Beberapa Program</h2>

                    <ul class="class-list has-scrollbar">
                        <li class="scrollbar-item">
                            <div class="class-card">
                                <figure class="card-banner img-holder" style="--width: 416; --height: 240;">
                                    <img src="{{ asset('assets/images/Putih Pasir Tips Carousel Manajemen Keuangan Instagram Post.png') }}" width="300" height="500" loading="lazy" alt="Weight Lifting"
                                        class="img-cover">
                                </figure>
                                <div class="card-content">
                                    <div class="title-wrapper">
                                        <h3 class="h3">
                                            <a href="#" class="card-title">Nabung Cerdas</a>
                                        </h3>
                                    </div>
                                    <p class="card-text">
                                        Program edukasi yang membantu pengguna memahami cara menabung dengan efektif sesuai tujuan finansial mereka.
                                    </p>
                                    <div class="progress-wrapper">
                                        <p class="progress-label">Slot Terisi</p>
                                        <span class="progress-value">85%</span>
                                    </div>
                                    <div class="progress-bg">
                                        <div class="progress-bar" style="width: 85%"></div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="scrollbar-item">
                            <div class="class-card">
                                <figure class="card-banner img-holder" style="--width: 416; --height: 240;">
                                    <img src="{{ asset('assets/images/Investasi Pemula.png') }}" width="416" height="240" loading="lazy" alt="Cardio & Strenght"
                                        class="img-cover">
                                </figure>
                                <div class="card-content">
                                    <div class="title-wrapper">
                                        <h3 class="h3">
                                            <a href="#" class="card-title">Investasi Pemula</a>
                                        </h3>
                                    </div>
                                    <p class="card-text">
                                        Bimbingan investasi bagi pemula yang ingin mulai berinvestasi tanpa takut rugi
                                    </p>
                                    <div class="progress-wrapper">
                                        <p class="progress-label">Slot Terisi</p>
                                        <span class="progress-value">90%</span>
                                    </div>
                                    <div class="progress-bg">
                                        <div class="progress-bar" style="width: 90%"></div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="scrollbar-item">
                            <div class="class-card">
                                <figure class="card-banner img-holder" style="--width: 416; --height: 240;">
                                    <img src="{{ asset('assets/images/Keuangan Sehat.png') }}" width="416" height="240" loading="lazy" alt="Power Yoga"
                                        class="img-cover">
                                </figure>
                                <div class="card-content">
                                    <div class="title-wrapper">
                                        <h3 class="h3">
                                            <a href="#" class="card-title">Keuangan Sehat</a>
                                        </h3>
                                    </div>
                                    <p class="card-text">
                                        Program perencanaan keuangan yang membantu pengguna mengatur keuangan agar lebih stabil dan bebas dari utang.
                                    </p>
                                    <div class="progress-wrapper">
                                        <p class="progress-label">Slot Terisi</p>
                                        <span class="progress-value">95%</span>
                                    </div>
                                    <div class="progress-bg">
                                        <div class="progress-bar" style="width: 95%"></div>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li class="scrollbar-item">
                            <div class="class-card">
                                <figure class="card-banner img-holder" style="--width: 416; --height: 240;">
                                    <img src="{{ asset('assets/images/Auto Nabung.png') }}" width="416" height="240" loading="lazy" alt="The Fitness Pack"
                                        class="img-cover">
                                </figure>
                                <div class="card-content">
                                    <div class="title-wrapper">
                                        <h3 class="h3">
                                            <a href="#" class="card-title">Auto Nabung</a>
                                        </h3>
                                    </div>
                                    <p class="card-text">
                                        Program otomatisasi tabungan yang membantu pengguna menyisihkan uang secara berkala tanpa perlu repot mengingatnya.
                                    </p>
                                    <div class="progress-wrapper">
                                        <p class="progress-label">Slot Terisi</p>
                                        <span class="progress-value">80%</span>
                                    </div>
                                    <div class="progress-bg">
                                        <div class="progress-bar" style="width: 80%"></div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>

            <section class="section blog" id="blog" aria-label="blog">
                <div class="container">
                    <p class="section-subtitle">Info Menabung & Finansial</p>
                    <h2 class="h2 section-title text-center">Artikel Keuangan Terbaru</h2>

                    <ul class="blog-list has-scrollbar">
                        <li class="scrollbar-item">
                            <div class="blog-card">
                                <div class="card-banner img-holder" style="--width: 440; --height: 270;">
                                    <img src="{{ asset('assets/images/Hitam dan Hijau Professional Bisnis Blog Banner.png') }}" width="440" height="270" loading="lazy"
                                        alt="Tips Mengatur Uang THR" class="img-cover">
                                    <time class="card-meta" datetime="2025-03-28">28 Maret 2025</time>
                                </div>
                                <div class="card-content">
                                    <h3 class="h3">
                                        <a href="https://www.detik.com/edu/detikpedia/d-7845977/ternyata-ini-5-tips-mengatur-uang-thr-lebaran-agar-tak-boros-menurut-dosen-ipb" class="card-title">Tips Mengatur Uang THR</a>
                                    </h3>
                                    <p class="card-text">
                                        Tunjangan Hari Raya (THR) sering jadi momen yang ditunggu-tunggu, tapi juga cepat habis kalau gak diatur dengan bijak. Artikel ini akan membantumu membagi THR dengan cerdas: mulai dari menyisihkan untuk tabungan, kebutuhan lebaran, hingga investasi masa depan. Biar THR gak cuma numpang lewat, yuk atur dari sekarang!
                                    </p>
                                    <a href="https://www.detik.com/edu/detikpedia/d-7845977/ternyata-ini-5-tips-mengatur-uang-thr-lebaran-agar-tak-boros-menurut-dosen-ipb" class="btn-link has-before">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </li>

                        <li class="scrollbar-item">
                            <div class="blog-card">
                                <div class="card-banner img-holder" style="--width: 440; --height: 270;">
                                    <img src="{{ asset('assets/images/Elegant New Blog Post Instagram Post.png') }}" width="440" height="270" loading="lazy"
                                        alt="Tips Atur Biaya Mudik Lebaran" class="img-cover">
                                    <time class="card-meta" datetime="2025-03-30">30 Maret 2025</time>
                                </div>
                                <div class="card-content">
                                    <h3 class="h3">
                                        <a href="https://finance.detik.com/berita-ekonomi-bisnis/d-7848542/tips-atur-biaya-mudik-lebaran-biar-isi-dompet-nggak-boncos" class="card-title">Tips Atur Biaya Mudik Lebaran</a>
                                    </h3>
                                    <p class="card-text">
                                        Mudik memang jadi tradisi penting saat Lebaran, tapi kalau gak direncanakan, bisa bikin keuangan jebol! Di artikel ini, kamu akan menemukan cara mengatur biaya mudik secara efektif, mulai dari beli tiket jauh-jauh hari, pilih transportasi paling hemat, hingga cara atur uang selama perjalanan. Biar bisa kumpul sama keluarga tanpa bikin kantong nangis!
                                    </p>
                                    <a href="https://finance.detik.com/berita-ekonomi-bisnis/d-7848542/tips-atur-biaya-mudik-lebaran-biar-isi-dompet-nggak-boncos" class="btn-link has-before">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </li>

                        <li class="scrollbar-item">
                            <div class="blog-card">
                                <div class="card-banner img-holder" style="--width: 440; --height: 270;">
                                    <img src="{{ asset('assets/images/Minimal Photocentric Productivity Blog Banner.png') }}" width="440" height="270" loading="lazy"
                                        alt="cara cerdas atur keuangan dan transfer uang murah saat kuliah di luar negeri" class="img-cover">
                                    <time class="card-meta" datetime="2025-01-31">31 Januari 2025</time>
                                </div>
                                <div class="card-content">
                                    <h3 class="h3">
                                        <a href="https://finance.detik.com/perencanaan-keuangan/d-7757406/begini-cara-cerdas-atur-keuangan-transfer-uang-murah-saat-kuliah-di-ln" class="card-title">Cara cerdas atur keuangan dan transfer uang murah saat kuliah di luar negeri</a>
                                    </h3>
                                    <p class="card-text">
                                        Kuliah di luar negeri bukan cuma soal akademik, tapi juga soal gimana kamu bisa mengatur keuangan dengan bijak. Artikel ini membahas tips penting agar kamu gak boros di negeri orang—dari menyusun anggaran bulanan, hemat biaya hidup, sampai memilih layanan transfer uang yang murah dan aman dari Indonesia ke luar negeri. Cocok buat pelajar yang ingin mandiri secara finansial tanpa kehilangan kontrol atas uang saku!
                                    </p>
                                    <a href="https://finance.detik.com/perencanaan-keuangan/d-7757406/begini-cara-cerdas-atur-keuangan-transfer-uang-murah-saat-kuliah-di-ln" class="btn-link has-before">Baca Selengkapnya</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </section>
        </article>
    </main>

    <footer class="footer">
        <div class="section footer-top bg-dark has-bg-image" style="background-image: url('{{ asset('assets/images/footer-bg.png') }}')">
            <div class="container">
                <div class="footer-brand">
                    <img src="{{ asset('Cara-menabung-yang-Benar-removebg-preview.png') }}" width="150" height="150" class="logo">

                    <p class="footer-brand-text">
                        UangNabung adalah platform edukasi finansial yang membantu kamu mengelola keuangan dengan bijak, menabung dengan cerdas, dan merencanakan masa depan yang lebih aman. Kami hadir untuk mendampingi setiap langkahmu menuju kebebasan finansial.
                    </p>
                    <div class="wrapper">
                        <img src="{{ asset('assets/images/3219d8deeb93ba246a4d09ae05b194e0-removebg-preview.png') }}" width="80" height="80" loading="lazy" alt="Clock">
                        <ul class="footer-brand-list">
                            <li>
                                <p class="footer-brand-title">Jam Operasional CP</p>
                                <p>Senin - Jumat</p>
                                <p>07:00 - 17.00 WIB</p>
                            </li>
                        </ul>
                    </div>
                </div>

                <ul class="footer-list">
                    <li>
                        <p class="footer-list-title has-before">Menu Navigasi</p>
                    </li>
                    <li>
                        <a href="#home" class="footer-link active" data-nav-link>Beranda</a>
                    </li>
                    <li>
                        <a href="#Tentang" class="footer-link" data-nav-link>Tentang</a>
                    </li>
                    <li>
                        <a href="#class" class="footer-link" data-nav-link>Fitur</a>
                    </li>
                    <li>
                        <a href="#blog" class="footer-link" data-nav-link>Berita</a>
                    </li>
                    <li>
                        <a href="#contact" class="footer-link" data-nav-link>Kontak Kami</a>
                    </li>
                </ul>

                <ul class="footer-list">
                    <li>
                        <p class="footer-list-title has-before">Kontak Kami</p>
                    </li>
                    <li class="footer-list-item">
                        <div class="icon">
                            <ion-icon name="location" aria-hidden="true"></ion-icon>
                        </div>
                        <address class="address footer-link">
                            Jalan In Aja dulu No 6969
                        </address>
                    </li>
                    <li class="footer-list-item">
                        <div class="icon">
                            <ion-icon name="call" aria-hidden="true"></ion-icon>
                        </div>
                        <div>
                            <a href="tel:+62 857-1728-6077" class="footer-link">+62 857-1728-6077</a>
                            <a href="tel:+62 895-0719-3177" class="footer-link">+62 895-0719-3177</a>
                        </div>
                    </li>
                    <li class="footer-list-item">
                        <div class="icon">
                            <ion-icon name="mail" aria-hidden="true"></ion-icon>
                        </div>
                        <div>
                            <img src="{{ asset('assets/images/WhatsApp Image 2025-04-07 at 16.47.46_54edc944.jpg') }}" height="90" width="40" alt="Sandy Muhammad Rifqi">
                            <a href="mailto:sandy.muhammad.rifqi.te23@stu.pnj.ac.id" class="footer-link">Sandy Muhammad Rifqi</a>
                            <p>2303421002</p>
                            <img src="{{ asset('assets/images/WhatsApp Image 2025-04-08 at 05.27.19_c5dc56a5.jpg') }}" height="90" width="40" alt="Ananda Afif Fauzan">
                            <a href="mailto:ananda.afif.fauzan.te23@stu.pnj.ac.id" class="footer-link">Ananda Afif Fauzan</a>
                            <p>2303421025</p>
                        </div>
                    </li>
                </ul>

                <ul class="footer-list">
                    <li>
                        <p class="footer-list-title has-before">Gabung Newsletter</p>
                    </li>
                    <li>
                        <form action="" class="footer-form">
                            <input type="email" name="email_address" aria-label="email" placeholder="Email Address" required
                                class="input-field">
                            <button type="submit" class="btn btn-primary" aria-label="Submit">
                                <ion-icon name="chevron-forward-sharp" aria-hidden="true"></ion-icon>
                            </button>
                        </form>
                    </li>
                    <li>
                        <ul class="social-list">
                            <li>
                                <a href="https://www.instagram.com/sandyrifqi___/?utm_source=ig_web_button_share_sheet" class="social-link">
                                    <ion-icon name="logo-instagram"></ion-icon>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <div class="modal-overlay" id="loginModalOverlay">
        <div class="modal-card">
            <button class="modal-close-btn" id="closeLoginModal">×</button>
            <h2 class="modal-title">Gabung</h2>
            <p class="modal-subtitle">Masuk untuk mengelola keuangan Anda.</p>
            <form action="{{ route('login') }}" method="POST" class="modal-form">
                @csrf
                <div class="form-group">
                    <input type="email" name="email" class="form-input" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-input" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 modal-submit-btn">Masuk</button>
            </form>
            <p class="modal-footer-text">
                Belum punya akun? <a href="#" id="daftarDisiniLink" class="toggle-form btn-link">Daftar disini</a>
            </p>
        </div>
    </div>

    <div class="modal-overlay" id="signupModalOverlay">
        <div class="modal-card">
            <button class="modal-close-btn" id="closeSignupModal">×</button>
            <h2 class="modal-title">Daftar Akun Baru</h2>
            <p class="modal-subtitle">Kelola keuangan Anda dengan mudah.</p>

            {{-- Pesan Sukses/Error/Validasi Khusus untuk Modal Pendaftaran --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <h5>Oops! Ada beberapa masalah:</h5>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST" class="modal-form">
                @csrf

                <div class="form-group">
                    <input type="text" id="signup-name" name="name" class="form-input @error('name') is-invalid @enderror" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="email" id="signup-email" name="email" class="form-input @error('email') is-invalid @enderror" placeholder="Alamat Email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" id="signup-password" name="password" class="form-input @error('password') is-invalid @enderror" placeholder="Password (Minimal 8 karakter)" required autocomplete="new-password">
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <input type="password" id="signup-password_confirmation" name="password_confirmation" class="form-input" placeholder="Konfirmasi Password" required autocomplete="new-password">
                    {{-- Error untuk konfirmasi password biasanya muncul di field 'password' itu sendiri jika tidak cocok --}}
                    @error('password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 modal-submit-btn">Daftar Sekarang</button>
            </form>

            <p class="modal-footer-text">
                Sudah punya akun? <a href="#" id="openLoginFromSignup" class="toggle-form btn-link">Masuk di sini</a>
            </p>
        </div>
    </div>

    <a href="#top" class="back-top-btn" aria-label="back to top" data-back-top-btn>
        <ion-icon name="caret-up-sharp" aria-hidden="true"></ion-icon>
    </a>

    <script src="{{ asset('assets/js/script.js') }}" defer></script>
    <script src="{{ asset('assets/js/modal-handler.js') }}"></script>

    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('a[href^="#"]');

            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Cek jika link adalah salah satu dari pemicu modal, jangan jalankan smooth scroll
                    if (this.id === 'openLoginFromSignup' || this.id === 'daftarDisiniLink') {
                        return;
                    }

                    e.preventDefault();

                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const target = document.querySelector(targetId);
                    if (target) {
                        const header = document.querySelector('header');
                        const headerHeight = header ? header.offsetHeight : 0;
                        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset;
                        const offsetPosition = targetPosition - headerHeight;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });

                        // Update URL
                        if (history.pushState) {
                            history.pushState(null, null, targetId);
                        } else {
                            location.hash = targetId;
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>