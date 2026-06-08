// ==========================================
// PENGAMAN HALAMAN (CEK STATUS LOGIN)
// ==========================================
if (sessionStorage.getItem('isLoggedIn') !== 'true') {
    alert('Akses ditolak! Silakan login terlebih dahulu melalui bilik suara.');
    window.location.href = "/login";
}

// ==========================================
// DATA KANDIDAT
// ==========================================
const dataKandidat = [
    { 
        id: 1, 
        nama: "Inisial Z",
        nisn: "0057483920",
        jurusan: "Rekayasa Perangkat Lunak (RPL)",
        ttl: "Banjarmasin, 14 April 2009",
        visi: "Mewujudkan OSIS yang aktif, inovatif, dan berintegritas di era digital serta siap mengintegrasikan teknologi modern demi kemajuan bersama.",
        misi: "1. Mengoptimalkan platform digital sekolah sebagai wadah kreativitas.<br>2. Menyelenggarakan kegiatan ekstrakurikuler berbasis teknologi dan seni.<br>3. Membangun komunikasi yang transparan antar organisasi dan siswa.",
        suara: 65,
        foto: "/images/pil1.png"
    },
    { 
        id: 2, 
        nama: "Inisial H",
        nisn: "0051263849",
        jurusan: "Teknik Komputer dan Jaringan (TKJ)",
        ttl: "Banjarmasin, 22 Agustus 2009",
        visi: "Mengutamakan kolaborasi solid antar siswa, menampung kreativitas tanpa batas, serta mewadahi aspirasi nyata demi lingkungan sekolah yang inklusif.",
        misi: "1. Menciptakan ruang diskusi terbuka untuk menampung seluruh aspirasi siswa.<br>2. Mengembangkan bakat kepemimpinan siswa melalui pelatihan interaktif.<br>3. Mengadakan program kepedulian sosial dan lingkungan hidup di sekolah.",
        suara: 35,
        foto: "/images/pil2.png"
    }
];

// ==========================================
// PINDAH TAB MENU
// ==========================================
function switchTab(tabId, element) {

    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.add('hidden');
    });

    document.querySelectorAll('.sidebar-menu li').forEach(li => {
        li.classList.remove('active');
    });

    const activeTab = document.getElementById(tabId);

    if (activeTab) {
        activeTab.classList.remove('hidden');
    }

    if (element) {
        element.classList.add('active');

        const menuText = element.innerText.trim();
        document.getElementById('section-title').innerText = menuText.toUpperCase();
    }

    if (tabId === 'hasil-sementara') {
        renderStats();
    }
}

// ==========================================
// RENDER DATA KANDIDAT
// ==========================================
function renderAll() {

    const listKandidat = document.getElementById('kandidat-list');
    const listVoting = document.getElementById('voting-list');

    listKandidat.innerHTML = '';
    listVoting.innerHTML = '';

    dataKandidat.forEach(k => {

        const infoTable = `
            <table class="kandidat-info-table">
                <tr>
                    <td><strong>NISN</strong></td>
                    <td>: ${k.nisn}</td>
                </tr>

                <tr>
                    <td><strong>Jurusan</strong></td>
                    <td>: ${k.jurusan}</td>
                </tr>

                <tr>
                    <td><strong>TTL</strong></td>
                    <td>: ${k.ttl}</td>
                </tr>
            </table>

            <div class="kandidat-section-title">VISI</div>
            <p class="kandidat-text-block">${k.visi}</p>

            <div class="kandidat-section-title">MISI</div>
            <p class="kandidat-text-block">${k.misi}</p>
        `;

        // =========================
        // CARD DATA KANDIDAT
        // =========================
        const cardBase = `
            <div class="card kandidat-card">
                <img src="${k.foto}" alt="${k.nama}">
                <h3>${k.nama}</h3>
                ${infoTable}
            </div>
        `;

        listKandidat.innerHTML += cardBase;

        // =========================
        // CARD VOTING
        // =========================
        const cardVote = `
            <div class="card kandidat-card">
                <img src="${k.foto}" alt="${k.nama}">
                <h3>${k.nama}</h3>
                ${infoTable}

                <button class="btn-vote" onclick="kirimSuara(${k.id})">
                    Gunakan Hak Suara
                </button>
            </div>
        `;

        listVoting.innerHTML += cardVote;
    });
}

// ==========================================
// KIRIM SUARA KE DATABASE
// ==========================================
function kirimSuara(id) {

    fetch('/vote', {
        method: 'POST',

        headers: {
            'Content-Type': 'application/json',

            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },

        body: JSON.stringify({
            candidate_id: id
        })
    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            alert(data.message);

            const kandidatTerpilih = dataKandidat.find(k => k.id === id);

            if (kandidatTerpilih) {
                kandidatTerpilih.suara++;
            }

            tampilkanPemenang();

            const menuHasilAkhir = document.querySelector('[onclick*="hasil-akhir"]');

            switchTab('hasil-akhir', menuHasilAkhir);

        } else {

            alert(data.message);
        }
    })

    .catch(error => {

        console.error(error);

        alert('Terjadi kesalahan saat mengirim suara.');
    });
}

// ==========================================
// RENDER STATISTIK
// ==========================================
function renderStats() {

    const container = document.getElementById('stat-bars');

    container.innerHTML = '';

    const totalSuara = dataKandidat.reduce((sum, k) => {
        return sum + k.suara;
    }, 0);

    dataKandidat.forEach(k => {

        const persentase = totalSuara > 0
            ? Math.round((k.suara / totalSuara) * 100)
            : 0;

        container.innerHTML += `
            <div class="stat-item">

                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:600; font-size:1rem;">
                        ${k.nama}
                    </span>

                    <span style="font-weight:700; color:var(--accent); font-size:1.1rem;">
                        ${persentase}%
                    </span>
                </div>

                <div class="bar-container">
                    <div class="bar-fill" id="bar-id-${k.id}"></div>
                </div>

                <div style="text-align:right; font-size:0.8rem; color:var(--text-muted); margin-top:5px;">
                    ${k.suara} Pemilih
                </div>

            </div>
        `;

        setTimeout(() => {

            const fillingBar = document.getElementById(`bar-id-${k.id}`);

            if (fillingBar) {
                fillingBar.style.width = `${persentase}%`;
            }

        }, 50);
    });
}

// ==========================================
// TAMPILKAN PEMENANG
// ==========================================
function tampilkanPemenang() {

    const container = document.querySelector('#hasil-akhir');

    const pemenang = dataKandidat.reduce((prev, current) => {
        return (prev.suara > current.suara) ? prev : current;
    });

    container.innerHTML = `
        <div class="card card-center animate-fade" style="border:2px solid #fbbf24;">

            <div style="position:absolute; top:0; left:0; width:100%; height:6px; background:#fbbf24;"></div>

            <span class="material-symbols-rounded"
                style="font-size:3.5rem; color:#fbbf24; margin-bottom:0.5rem; display:block; text-align:center;">
                crown
            </span>

            <h3>Selamat! Pemenang Terpilih</h3>

            <img src="${pemenang.foto}"
                style="width:160px; height:160px; border-radius:16px; object-fit:cover; margin:1.5rem auto 1rem auto; display:block; border:4px solid #fbbf24;">

            <h2 style="color:#d97706; margin:0 0 0.5rem 0; font-weight:700; font-size:1.6rem;">
                ${pemenang.nama}
            </h2>

            <p style="max-width:400px; margin:0 auto 1.5rem auto;">
                Berhasil mendapatkan akumulasi perolehan suara tertinggi dan sah dipercaya menjadi Ketua OSIS periode ini.
            </p>

            <button class="btn-vote"
                onclick="logout()"
                style="background:#64748b; width:auto; padding:0.8rem 2.5rem; box-shadow:none;">
                Selesai & Keluar
            </button>

        </div>
    `;
}

// ==========================================
// LOGOUT
// ==========================================
function logout() {

    if (confirm("Apakah Anda yakin ingin keluar dari Sesi Pemilihan ini?")) {

        sessionStorage.removeItem('isLoggedIn');

        window.location.href = "/";
    }
}

// ==========================================
// LOAD HALAMAN
// ==========================================
window.onload = renderAll;