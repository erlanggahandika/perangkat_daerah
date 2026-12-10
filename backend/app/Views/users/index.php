<?= $this->extend('layout/main') ?>

<?= $this->section('isi') ?>

<style>
    .users-page {
        padding: 24px 0 64px;
    }

    .users-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        margin-bottom: 40px;
    }

    .users-title {
        margin: 12px 0 0;
        color: #171717;
        font-size: clamp(2.5rem, 5vw, 4.5rem);
        font-weight: 800;
        letter-spacing: -.075em;
        line-height: .98;
    }

    .users-description {
        max-width: 480px;
        margin-top: 18px;
        color: #737373;
        font-size: 14px;
        line-height: 1.8;
    }

    .users-refresh {
        height: 44px;
        padding: 0 18px;
        border: 1px solid #171717;
        border-radius: 0;
        background: #171717;
        color: white;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }

    .users-refresh:hover {
        background: #404040;
    }

    .users-refresh:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .users-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 36px;
    }

    .summary-item {
        min-height: 125px;
        padding: 20px;
        border: 1px solid #e5e5e5;
        background: #fff;
    }

    .summary-label {
        color: #737373;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .summary-value {
        margin-top: 18px;
        color: #171717;
        font-size: 36px;
        font-weight: 800;
        letter-spacing: -.06em;
        line-height: 1;
    }

    .users-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 18px;
    }

    .users-section-title {
        margin: 0;
        color: #171717;
        font-size: 18px;
        font-weight: 800;
        letter-spacing: -.04em;
    }

    .users-filter {
        display: flex;
        gap: 8px;
    }

    .users-search,
    .users-select {
        height: 44px;
        padding: 0 13px;
        border: 1px solid #d4d4d4;
        border-radius: 0;
        background: white;
        color: #171717;
        font-size: 13px;
        outline: none;
    }

    .users-search {
        width: 240px;
    }

    .users-select {
        min-width: 140px;
    }

    .users-search:focus,
    .users-select:focus {
        border-color: #171717;
        box-shadow: 0 0 0 2px rgba(23, 23, 23, .06);
    }

    .users-table-wrapper {
        overflow-x: auto;
        border-top: 2px solid #171717;
        background: white;
    }

    .users-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .users-table th {
        padding: 17px 16px;
        border-bottom: 1px solid #e5e5e5;
        background: #fafafa;
        color: #737373;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .08em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .users-table td {
        padding: 19px 16px;
        border-bottom: 1px solid #eeeeee;
        color: #404040;
        font-size: 13px;
        vertical-align: middle;
    }

    .users-table tbody tr:hover {
        background: #fafafa;
    }

    .user-name {
        color: #171717;
        font-weight: 700;
    }

    .user-email {
        color: #737373;
        font-size: 12px;
    }

    .user-id {
        color: #a3a3a3;
        font-size: 11px;
        font-weight: 700;
    }

    .role-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        border: 1px solid #e5e5e5;
        color: #404040;
        background: #fafafa;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .role-admin {
        border-color: #171717;
        background: #171717;
        color: white;
    }

    .role-developer {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: #1d4ed8;
    }

    .role-operator {
        border-color: #bbf7d0;
        background: #f0fdf4;
        color: #15803d;
    }

    .users-message {
        padding: 24px;
        border-left: 3px solid #171717;
        background: #fafafa;
        color: #525252;
        font-size: 13px;
    }

    .users-message.error {
        border-left-color: #dc2626;
        background: #fef2f2;
        color: #991b1b;
    }

    .users-message.loading {
        color: #737373;
    }

    .users-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 16px;
        color: #a3a3a3;
        font-size: 11px;
    }

    .users-empty {
        padding: 48px 20px !important;
        color: #a3a3a3 !important;
        text-align: center;
    }

    @media (max-width: 768px) {
        .users-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .users-summary {
            grid-template-columns: repeat(2, 1fr);
        }

        .users-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .users-filter {
            width: 100%;
            flex-direction: column;
        }

        .users-search,
        .users-select {
            width: 100%;
        }
    }

    @media (max-width: 420px) {
        .users-summary {
            gap: 8px;
        }

        .summary-item {
            min-height: 105px;
            padding: 15px;
        }

        .summary-value {
            font-size: 30px;
        }
    }
</style>

<div class="container users-page">

    <!-- Header -->
    <div class="users-heading">
        <div>
            <span class="label-kecil">
                DISKOMINFO · MANAJEMEN PENGGUNA
            </span>

            <h1 class="users-title">
                Kelola<br>
                pengguna.
            </h1>

            <p class="users-description">
                Informasi seluruh pengguna yang terdaftar dalam
                sistem pengelolaan permintaan pengembangan aplikasi
                perangkat daerah Kabupaten Lampung Utara.
            </p>
        </div>

        <button
            type="button"
            id="btn-refresh"
            class="users-refresh"
        >
            <span id="teks-refresh">↻ &nbsp; Muat ulang data</span>
        </button>
    </div>

    <!-- Statistik -->
    <div class="users-summary">

        <div class="summary-item">
            <div class="summary-label">Total pengguna</div>
            <div class="summary-value" id="total-user">—</div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Administrator</div>
            <div class="summary-value" id="total-admin">—</div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Developer</div>
            <div class="summary-value" id="total-developer">—</div>
        </div>

        <div class="summary-item">
            <div class="summary-label">Operator</div>
            <div class="summary-value" id="total-operator">—</div>
        </div>

    </div>

    <!-- Daftar pengguna -->
    <div class="users-toolbar">
        <div>
            <h2 class="users-section-title">
                Daftar pengguna
            </h2>

            <span class="label-kecil" id="jumlah-ditampilkan">
                Memuat data...
            </span>
        </div>

        <div class="users-filter">

            <input
                type="search"
                id="pencarian-user"
                class="users-search"
                placeholder="Cari nama atau email..."
                autocomplete="off"
            >

            <select
                id="filter-peran"
                class="users-select"
            >
                <option value="">Semua peran</option>
                <option value="admin">Administrator</option>
                <option value="developer">Developer</option>
                <option value="operator">Operator</option>
            </select>

        </div>
    </div>

    <!-- Pesan -->
    <div
        id="pesan-user"
        class="users-message loading mb-3"
    >
        Mengambil data pengguna dari server...
    </div>

    <!-- Tabel -->
    <div class="users-table-wrapper">

        <table class="users-table">

            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Pengguna</th>
                    <th>Peran</th>
                    <th>Perangkat daerah</th>
                </tr>
            </thead>

            <tbody id="tabel-user">
                <tr>
                    <td colspan="4" class="users-empty">
                        Memuat data pengguna...
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

    <div class="users-footer">
        <span>DATA PENGGUNA · DISKOMINFO</span>
        <span id="total-hasil">0 pengguna</span>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {

    // Endpoint API untuk mengambil seluruh data pengguna.
    const API_URL = '/api/get-data-users';

    // Mengambil token autentikasi dari localStorage.
    const token = localStorage.getItem('access_token');

    // Mengambil elemen-elemen halaman.
    const tabelUser = document.getElementById('tabel-user');
    const pesanUser = document.getElementById('pesan-user');
    const pencarianUser = document.getElementById('pencarian-user');
    const filterPeran = document.getElementById('filter-peran');
    const tombolRefresh = document.getElementById('btn-refresh');
    const teksRefresh = document.getElementById('teks-refresh');

    // Menyimpan seluruh data pengguna dari API.
    let seluruhUser = [];

    // Memeriksa token sebelum mengakses API.
    if (!token) {
        window.location.replace('/login');
        return;
    }

    // Mengamankan teks sebelum dimasukkan ke HTML.
    function escapeHTML(nilai) {
        return String(nilai ?? '').replace(/[&<>"']/g, karakter => {
            const karakterHTML = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return karakterHTML[karakter];
        });
    }

    // Menampilkan pesan informasi kepada pengguna.
    function tampilkanPesan(teks, tipe = 'loading') {
        pesanUser.textContent = teks;
        pesanUser.className = 'users-message ' + tipe + ' mb-3';
        pesanUser.classList.remove('d-none');
    }

    // Menyembunyikan pesan informasi.
    function sembunyikanPesan() {
        pesanUser.classList.add('d-none');
    }

    // Mengatur indikator loading tombol refresh.
    function aturLoading(loading) {
        tombolRefresh.disabled = loading;

        teksRefresh.textContent = loading
            ? 'Memuat data...'
            : '↻  Muat ulang data';
    }

    // Mengambil label peran pengguna.
    function labelPeran(peran) {
        const daftarPeran = {
            admin: 'Administrator',
            developer: 'Developer',
            operator: 'Operator'
        };

        return daftarPeran[peran] || peran || 'Tidak diketahui';
    }

    // Mengambil class badge berdasarkan peran.
    function classPeran(peran) {
        const daftarClass = {
            admin: 'role-admin',
            developer: 'role-developer',
            operator: 'role-operator'
        };

        return daftarClass[peran] || '';
    }

    // Memperbarui ringkasan statistik pengguna.
    function renderStatistik(data) {

        const totalAdmin = data.filter(user =>
            user.peran === 'admin'
        ).length;

        const totalDeveloper = data.filter(user =>
            user.peran === 'developer'
        ).length;

        const totalOperator = data.filter(user =>
            user.peran === 'operator'
        ).length;

        document.getElementById('total-user').textContent =
            data.length;

        document.getElementById('total-admin').textContent =
            totalAdmin;

        document.getElementById('total-developer').textContent =
            totalDeveloper;

        document.getElementById('total-operator').textContent =
            totalOperator;
    }

    // Menampilkan daftar pengguna ke dalam tabel.
    function renderTabel(data) {

        if (data.length === 0) {
            tabelUser.innerHTML = `
                <tr>
                    <td colspan="4" class="users-empty">
                        Tidak ada pengguna yang sesuai dengan pencarian.
                    </td>
                </tr>
            `;

            document.getElementById('total-hasil').textContent =
                '0 pengguna';

            document.getElementById('jumlah-ditampilkan').textContent =
                'Tidak ada data';

            return;
        }

        tabelUser.innerHTML = data.map(user => {

            const id = escapeHTML(user.id);
            const nama = escapeHTML(user.nama);
            const email = escapeHTML(user.email);
            const peran = String(user.peran || '').toLowerCase();
            const namaPeran = escapeHTML(labelPeran(peran));
            const namaPerangkatDaerah = escapeHTML(
                user.nama_perangkat_daerah || '-'
            );

            return `
                <tr>
                    <td>
                        <span class="user-id">#${id}</span>
                    </td>

                    <td>
                        <div class="user-name">${nama}</div>
                        <div class="user-email">${email}</div>
                    </td>

                    <td>
                        <span class="role-badge ${classPeran(peran)}">
                            ${namaPeran}
                        </span>
                    </td>

                    <td>
                        ${namaPerangkatDaerah}
                    </td>
                </tr>
            `;

        }).join('');

        document.getElementById('total-hasil').textContent =
            `${data.length} pengguna`;

        document.getElementById('jumlah-ditampilkan').textContent =
            `${data.length} pengguna ditampilkan`;
    }

    // Memfilter data berdasarkan pencarian dan peran.
    function filterUser() {

        const kataKunci = pencarianUser.value
            .trim()
            .toLowerCase();

        const peranDipilih = filterPeran.value;

        const hasilFilter = seluruhUser.filter(user => {

            const nama = String(user.nama || '').toLowerCase();
            const email = String(user.email || '').toLowerCase();
            const perangkatDaerah = String(
                user.nama_perangkat_daerah || ''
            ).toLowerCase();

            const peran = String(user.peran || '').toLowerCase();

            const cocokPencarian =
                nama.includes(kataKunci) ||
                email.includes(kataKunci) ||
                perangkatDaerah.includes(kataKunci);

            const cocokPeran =
                !peranDipilih || peran === peranDipilih;

            return cocokPencarian && cocokPeran;
        });

        renderTabel(hasilFilter);
    }

    // Mengambil data pengguna dari API.
    async function muatUser() {

        aturLoading(true);
        tampilkanPesan('Mengambil data pengguna dari server...', 'loading');

        tabelUser.innerHTML = `
            <tr>
                <td colspan="4" class="users-empty">
                    Memuat data pengguna...
                </td>
            </tr>
        `;

        try {

            // Mengirim permintaan GET ke API.
            const response = await fetch(API_URL, {
                method: 'GET',

                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            // Mengambil respons JSON dari API.
            const hasil = await response.json();

            // Memeriksa apakah token tidak valid atau kedaluwarsa.
            if (response.status === 401) {
                localStorage.removeItem('access_token');
                localStorage.removeItem('user');

                window.location.replace('/login');
                return;
            }

            // Memeriksa apakah pengguna tidak memiliki akses.
            if (response.status === 403) {
                throw new Error(
                    'Anda tidak memiliki izin untuk mengakses data pengguna.'
                );
            }

            // Memeriksa status respons API.
            if (!response.ok || hasil.status !== true) {
                throw new Error(
                    hasil.message || 'Gagal mengambil data pengguna.'
                );
            }

            // Memastikan data API berbentuk array.
            if (!Array.isArray(hasil.data)) {
                throw new Error('Format data pengguna tidak sesuai.');
            }

            // Menyimpan data pengguna.
            seluruhUser = hasil.data.map(user => ({
                ...user,
                peran: String(user.peran || '').toLowerCase()
            }));

            // Memperbarui statistik.
            renderStatistik(seluruhUser);

            // Menampilkan tabel pengguna.
            filterUser();

            // Menyembunyikan pesan loading.
            sembunyikanPesan();

        } catch (error) {

            // Menampilkan pesan jika terjadi kesalahan.
            tampilkanPesan(
                error.message || 'Terjadi kesalahan saat mengambil data.',
                'error'
            );

            tabelUser.innerHTML = `
                <tr>
                    <td colspan="4" class="users-empty">
                        Data pengguna gagal dimuat.
                    </td>
                </tr>
            `;

            document.getElementById('jumlah-ditampilkan').textContent =
                'Gagal memuat data';

        } finally {

            // Mengaktifkan kembali tombol refresh.
            aturLoading(false);
        }
    }

    // Menjalankan filter ketika pengguna mengetik.
    pencarianUser.addEventListener('input', filterUser);

    // Menjalankan filter ketika peran dipilih.
    filterPeran.addEventListener('change', filterUser);

    // Memuat ulang data ketika tombol diklik.
    tombolRefresh.addEventListener('click', muatUser);

    // Mengambil data ketika halaman pertama kali dibuka.
    muatUser();

});
</script>

<?= $this->endSection() ?>