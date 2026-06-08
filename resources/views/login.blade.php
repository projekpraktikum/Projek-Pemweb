<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Voting Pilketos</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0" />
</head>

<body>

    <div class="login-container animate-fade">

        <div class="login-header">

            <div class="brand-icon">
                <span class="material-symbols-rounded">how_to_vote</span>
            </div>

            <h2>
                E-VOTING <span>OSIS</span>
            </h2>

            <p>
                Masukkan NISN dan Password Anda untuk memberikan hak suara
            </p>

        </div>

        <form id="loginForm" onsubmit="handleLogin(event)">

            <div id="loginError" class="alert-danger hidden">
                <span class="material-symbols-rounded">error</span>
                <span id="errorText">NISN atau Password salah!</span>
            </div>

            <div class="input-group">

                <label for="nisn">
                    NISN (Nomor Induk Siswa Nasional)
                </label>

                <div class="input-wrapper">

                    <span class="material-symbols-rounded field-icon">
                        badge
                    </span>

                    <input 
                        type="text"
                        id="nisn"
                        placeholder="Contoh: 0041234567"
                        required
                        autocomplete="off"
                    >

                </div>
            </div>

            <div class="input-group">

                <label for="password">
                    Password
                </label>

                <div class="input-wrapper">

                    <span class="material-symbols-rounded field-icon">
                        lock
                    </span>

                    <input 
                        type="password"
                        id="password"
                        placeholder="••••••••"
                        required
                    >

                    <span 
                        class="material-symbols-rounded toggle-password"
                        onclick="togglePasswordVisibility()"
                    >
                        visibility
                    </span>

                </div>
            </div>

            <button type="submit" class="btn-login">

                <span>Masuk ke Dashboard</span>

                <span class="material-symbols-rounded">
                    arrow_forward
                </span>

            </button>

        </form>

        <div class="login-footer">
            <p>
                © 2026 Universitas Lambung Mangkurat.
                All Rights Reserved.
            </p>
        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('js/login.js') }}"></script>

</body>
</html>