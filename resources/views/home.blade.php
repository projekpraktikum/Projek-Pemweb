<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting Pilketos - Beranda Utama</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-brand">
                <span class="material-symbols-rounded">how_to_vote</span>
                <div>E-VOTING <span>OSIS</span></div>
            </div>

            <ul class="nav-links">
                <li><a href="#hero">Beranda</a></li>
                <li><a href="#alur">Tata Cara</a></li>
                <li><a href="#informasi">Informasi</a></li>
            </ul>

            <a href="{{ url('/login') }}" class="btn-nav-login">
                <span>Masuk Ke Bilik Suara</span>
                <span class="material-symbols-rounded">login</span>
            </a>
        </div>
    </nav>

    <header id="hero" class="hero-section">
        <div class="hero-container">

            <div class="hero-content animate-left">
                <div class="badge-live">
                    <span class="pulse-dot"></span>
                    Pemilihan Sedang Berlangsung
                </div>

                <h1>
                    Suara Kamu, <br>
                    Masa Depan <span>Sekolah Kita</span>.
                </h1>

                <p>
                    Gunakan hak pilihmu secara jujur, adil, dan rahasia melalui platform e-voting resmi Pilketos periode ini. Satu suara sangat berharga untuk membawa perubahan nyata!
                </p>

                <div class="hero-actions">

                    <a href="{{ url('/login') }}" class="btn-primary">
                        <span>Mulai Voting Sekarang</span>
                        <span class="material-symbols-rounded">arrow_forward</span>
                    </a>

                    <a href="#alur" class="btn-secondary">
                        Lihat Tata Cara
                    </a>

                </div>
            </div>

            <div class="hero-visual animate-right">

                <div class="glass-stats-card card-1">
                    <span class="material-symbols-rounded icon-blue">how_to_reg</span>

                    <div>
                        <h4>94%</h4>
                        <p>Partisipasi Siswa</p>
                    </div>
                </div>

                <div class="glass-stats-card card-2">
                    <span class="material-symbols-rounded icon-green">verified</span>

                    <div>
                        <h4>100%</h4>
                        <p>Sistem Aman & Sah</p>
                    </div>
                </div>

                <div class="main-illustration">
                    <span class="material-symbols-rounded logo-massive">ballot</span>
                </div>

            </div>
        </div>
    </header>

    <section id="alur" class="section-alur">

        <div class="section-title">
            <h2>3 Langkah Mudah Memberikan Suara</h2>

            <p>
                Ikuti panduan berikut untuk memastikan hak suara Anda terhitung dengan benar
            </p>
        </div>

        <div class="alur-grid">

            <div class="alur-card">
                <div class="alur-icon">
                    <span class="material-symbols-rounded">fingerprint</span>
                </div>

                <h3>1. Autentikasi Akun</h3>

                <p>
                    Masuk ke sistem menggunakan NISN resmi dan password unik yang telah dibagikan oleh panitia pemilihan.
                </p>
            </div>

            <div class="alur-card">
                <div class="alur-icon">
                    <span class="material-symbols-rounded">visibility</span>
                </div>

                <h3>2. Pelajari Kandidat</h3>

                <p>
                    Buka menu data kandidat untuk melihat secara detail profil, foto, serta visi dan misi hebat dari masing-masing pasangan calon.
                </p>
            </div>

            <div class="alur-card">
                <div class="alur-icon">
                    <span class="material-symbols-rounded">check_box</span>
                </div>

                <h3>3. Tentukan Pilihan</h3>

                <p>
                    Masuk ke menu bilik suara digital, klik tombol voting pada kandidat pilihan Anda, dan suara Anda akan langsung dienkripsi oleh sistem.
                </p>
            </div>

        </div>
    </section>

    <section id="informasi" class="section-info">

        <div class="info-card">

            <div class="info-text">
                <h2>Ayo Pantau Hasil Suara Real-Time!</h2>

                <p>
                    Setelah memberikan hak pilih, kamu dapat melihat grafik perolehan suara secara langsung di dashboard untuk menjaga transparansi pesta demokrasi sekolah kita.
                </p>
            </div>

            <div class="info-action">

                <a href="{{ url('/dashboard') }}" class="btn-light">
                    <span>Akses Dashboard</span>
                    <span class="material-symbols-rounded">dashboard</span>
                </a>

            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="footer-container">
            <p>
                © 2026 Universitas Lambung Mangkurat.
                Dikembangkan untuk efisiensi pemilihan digital yang berintegritas.
            </p>
        </div>
    </footer>

    <!-- JS -->
    <script src="{{ asset('js/home.js') }}"></script>

</body>
</html>