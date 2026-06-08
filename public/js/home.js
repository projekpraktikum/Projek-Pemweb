// Fungsi Interaktif: Sembunyikan atau Tampilkan Teks Password
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const toggleIcon = document.querySelector('.toggle-password');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.textContent = 'visibility_off';
    } else {
        passwordInput.type = 'password';
        toggleIcon.textContent = 'visibility';
    }
}

// Fungsi Penanganan Prosedur Login Form
function handleLogin(event) {
    event.preventDefault(); // Menahan refresh halaman bawaan browser

    const nisn = document.getElementById('nisn').value.trim();
    const password = document.getElementById('password').value;
    const errorAlert = document.getElementById('loginError');
    const errorText = document.getElementById('errorText');

    // Data Simulasi Akun Pemilih untuk testing aplikasi
    const akunValid = {
        nisn: "12345",
        password: "ulm123"
    };

    // Validasi pengecekan kecocokan input pengguna
    if (nisn === akunValid.nisn && password === akunValid.password) {
        errorAlert.classList.add('hidden');
        
        // Efek transisi loading tombol sederhana sebelum berpindah halaman
        const loginBtn = document.querySelector('.btn-login');
        loginBtn.disabled = true;
        loginBtn.innerHTML = `<span>Memproses...</span>`;

        // PENTING: Membuat token tanda sukses login agar diizinkan masuk oleh dashboard.js
        sessionStorage.setItem('isLoggedIn', 'true');

        setTimeout(() => {
            // Berpindah ke file halaman dashboard utama
            window.location.href = "dashboard.html";
        }, 800);

    } else {
        // Menampilkan pesan error jika NISN atau Password tidak sesuai
        errorAlert.classList.remove('hidden');
        if (nisn !== akunValid.nisn) {
            errorText.textContent = "NISN yang Anda masukkan tidak terdaftar!";
        } else {
            errorText.textContent = "Password yang Anda masukkan salah!";
        }
    }
}