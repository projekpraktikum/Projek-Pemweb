<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard E-Voting</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>

<body>

    <aside class="sidebar">

        <div class="sidebar-brand">
            <span class="material-symbols-rounded">how_to_vote</span>
            <div>E-VOTING <span>OSIS</span></div>
        </div>

        <ul class="sidebar-menu">

            <li class="active" onclick="switchTab('data-kandidat', this)">
                <span class="material-symbols-rounded">groups</span>
                Data Kandidat
            </li>

            <li onclick="switchTab('voting', this)">
                <span class="material-symbols-rounded">ballot</span>
                Voting
            </li>

            <li onclick="switchTab('hasil-sementara', this)">
                <span class="material-symbols-rounded">equalizer</span>
                Hasil Sementara
            </li>

            <li onclick="switchTab('hasil-akhir', this)">
                <span class="material-symbols-rounded">emoji_events</span>
                Hasil Akhir
            </li>

            <li onclick="switchTab('profil', this)">
                <span class="material-symbols-rounded">account_circle</span>
                Profil
            </li>

            <li class="logout-item" onclick="logout()">
                <span class="material-symbols-rounded">logout</span>
                Logout
            </li>

        </ul>
    </aside>

    <main class="main-content">

        <header>

            <div class="header-title">
                <p>Selamat Datang di Aplikasi Pemilihan</p>
                <h2 id="section-title">DATA KANDIDAT</h2>
            </div>

            <div class="user-info">
                <span class="material-symbols-rounded">verified_user</span>
                <span>Halo, Pemilih</span>
            </div>

        </header>

        <!-- DATA KANDIDAT -->
        <section id="data-kandidat" class="tab-content animate-fade">
            <div class="grid-container" id="kandidat-list"></div>
        </section>

        <!-- VOTING -->
        <section id="voting" class="tab-content hidden animate-fade">
            <div class="grid-container" id="voting-list"></div>
        </section>

        <!-- HASIL SEMENTARA -->
        <section id="hasil-sementara" class="tab-content hidden animate-fade">

            <div class="card card-center">

                <div class="card-header">
                    <span class="material-symbols-rounded text-accent">
                        analytics
                    </span>

                    <h3>Statistik Real-time</h3>
                </div>

                <div id="stat-bars"></div>

            </div>

        </section>

        <!-- HASIL AKHIR -->
        <section id="hasil-akhir" class="tab-content hidden animate-fade">

            <div class="card card-center">

                <div class="card-header">
                    <span class="material-symbols-rounded text-accent">
                        workspace_premium
                    </span>

                    <h3>Pengumuman Pemenang</h3>
                </div>

                <div id="winner-content" class="empty-state">

                    <span class="material-symbols-rounded massive-icon">
                        lock
                    </span>

                    <p>
                        Hasil akhir akan otomatis terbuka dan diumumkan setelah Anda menggunakan hak suara Anda pada tab Voting.
                    </p>

                </div>

            </div>

        </section>

        <!-- PROFIL -->
        <section id="profil" class="tab-content hidden animate-fade">

            <div class="card card-center profile-card">

                <div class="profile-avatar-container">

                    <img 
                        src="{{ asset('images/siluet.png') }}"
                        class="profile-img-real"
                        alt="Foto Profil"
                    >

                    <span class="badge-status">
                        Online
                    </span>

                </div>

                <h3>Asep Setiawan</h3>

                <p class="profile-status">
                    Status: Pemilih Aktif
                </p>

                <div class="profile-meta">

                    <span class="material-symbols-rounded">
                        school
                    </span>

                    <p>Universitas Lambung Mangkurat</p>

                </div>

            </div>

        </section>

    </main>

    <!-- JS -->
    <script src="{{ asset('js/dashboard.js') }}"></script>

</body>
</html>