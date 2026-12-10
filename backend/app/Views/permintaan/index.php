<?= $this->extend('layout/main') ?>

<?= $this->section('isi') ?>

<style>
    /* =========================================================
       HALAMAN DAFTAR PERMINTAAN
       Swiss minimalism x bento grid.
       Memakai variabel dari swiss.css: --hitam, --abu, --garis, --merah.
    ========================================================= */

    .indeks {
        font-variant-numeric: tabular-nums;
    }

    /* ---------- Bento grid (garis tipis 1px antar ubin) ---------- */

    .bento {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 1px;
        background: var(--hitam);
        border: 1px solid var(--hitam);
    }

    .ubin {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: .9rem;
        min-height: 9.5rem;
        padding: 1.1rem 1.2rem;
        background: #fff;
        color: var(--hitam);
        font: inherit;
        text-align: left;
        border: 0;
        border-radius: 0;
    }

    .ubin-label {
        display: flex;
        align-items: center;
        font-size: .72rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: inherit;
    }

    .ubin-label::before {
        content: "";
        flex: none;
        width: .6rem;
        height: .6rem;
        margin-right: .55rem;
        background: var(--penanda, var(--hitam));
    }

    .ubin-angka {
        font-size: clamp(2.4rem, 5vw, 3.6rem);
        font-weight: 700;
        line-height: 1;
        letter-spacing: -.04em;
        font-variant-numeric: tabular-nums;
    }

    .ubin-ket {
        font-size: .8rem;
        color: var(--abu);
    }

    /* Ubin yang bisa diklik untuk menyaring tabel */
    button.ubin {
        cursor: pointer;
        transition: background-color .15s ease, color .15s ease;
    }

    button.ubin:hover {
        background-color: #f3f3f3;
    }

    button.ubin:focus-visible {
        outline: 3px solid var(--merah);
        outline-offset: -3px;
    }

    /* Penanda ubin aktif: garis merah di bawah */
    button.ubin[aria-pressed="true"] {
        background-image: linear-gradient(var(--merah), var(--merah));
        background-repeat: no-repeat;
        background-size: 100% 4px;
        background-position: left bottom;
    }

    /* Ubin total: besar dan hitam, satu-satunya blok berwarna penuh */
    .ubin-total {
        grid-column: span 5;
        grid-row: span 2;
        background: var(--hitam);
        color: #fff;
    }

    .ubin-total .ubin-ket {
        color: #bdbdbd;
    }

    .ubin-total .ubin-angka {
        font-size: clamp(4.5rem, 11vw, 8.5rem);
        letter-spacing: -.06em;
    }

    .ubin-total .ubin-label::before {
        background: var(--merah);
    }

    button.ubin-total:hover {
        background-color: var(--merah);
    }

    button.ubin-total:hover .ubin-label::before {
        background: #fff;
    }

    button.ubin-total:hover .ubin-ket {
        color: #fff;
    }

    button.ubin-total[aria-pressed="true"] {
        background-image: linear-gradient(#fff, #fff);
    }

    .ubin-diajukan  { grid-column: span 4; --penanda: #555; }
    .ubin-diproses  { grid-column: span 3; --penanda: #8a5300; }
    .ubin-selesai   { grid-column: span 4; --penanda: #1b6e35; }
    .ubin-ditolak   { grid-column: span 3; --penanda: #b3231a; }

    .ubin-sebaran {
        grid-column: span 12;
        min-height: 0;
    }

    /* Angka sedang memuat */
    .memuat .ubin-angka,
    .memuat .ubin-ket {
        opacity: .35;
    }

    /* ---------- Bilah sebaran status ---------- */

    .sebaran-atas {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 1rem;
    }

    .sebaran-angka {
        font-size: 1.6rem;
        font-weight: 700;
        letter-spacing: -.03em;
        font-variant-numeric: tabular-nums;
    }

    .sebaran-bar {
        display: flex;
        gap: 1px;
        height: 1rem;
        background: var(--garis);
    }

    .segmen {
        height: 100%;
        min-width: 0;
    }

    .segmen-diajukan { background: #555; }
    .segmen-diproses { background: #8a5300; }
    .segmen-selesai  { background: #1b6e35; }
    .segmen-ditolak  { background: #b3231a; }
    .segmen-lainnya  {
        background: repeating-linear-gradient(
            -45deg, #bdbdbd, #bdbdbd 3px, #e6e6e6 3px, #e6e6e6 6px
        );
    }

    .legenda {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem 1.4rem;
        margin: 0;
        padding: 0;
        list-style: none;
        font-size: .8rem;
    }

    .legenda li {
        display: flex;
        align-items: center;
        gap: .45rem;
    }

    .legenda i {
        display: inline-block;
        width: .6rem;
        height: .6rem;
    }

    /* ---------- Tab filter status ---------- */

    .tab-status {
        display: flex;
        overflow-x: auto;
        border-bottom: 1px solid var(--garis);
        scrollbar-width: thin;
    }

    .tab {
        flex: none;
        padding: .75rem 1rem;
        background: none;
        border: 0;
        border-bottom: 3px solid transparent;
        border-radius: 0;
        color: var(--abu);
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tab:hover {
        color: var(--hitam);
    }

    .tab:focus-visible {
        outline: 3px solid var(--merah);
        outline-offset: -3px;
    }

    .tab[aria-pressed="true"] {
        color: var(--hitam);
        border-bottom-color: var(--merah);
    }

    /* ---------- Tabel ---------- */

    .tabel-permintaan tbody tr {
        transition: background-color .12s ease;
    }

    .tabel-permintaan tbody tr:hover {
        background: #f7f7f7;
    }

    .nomor {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .judul-baris {
        font-weight: 700;
        color: var(--hitam);
        text-decoration: none;
    }

    .judul-baris:hover {
        color: var(--merah);
        text-decoration: underline;
        text-underline-offset: .2em;
    }

    .prioritas {
        display: inline-flex;
        align-items: center;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .prioritas::before {
        content: "";
        width: .55rem;
        height: .55rem;
        margin-right: .45rem;
        border: 1px solid var(--hitam);
        background: #fff;
    }

    .prioritas-sedang::before { background: var(--hitam); }
    .prioritas-tinggi::before { background: var(--merah); border-color: var(--merah); }

    /* ---------- Skeleton ---------- */

    .sk {
        display: inline-block;
        height: .9rem;
        width: 100%;
        max-width: 9rem;
        background: #ececec;
        animation: denyut 1.2s ease-in-out infinite;
    }

    @keyframes denyut {
        50% { opacity: .45; }
    }

    /* ---------- Modal ---------- */

    #modal-tambah .modal-content {
        border: 2px solid var(--hitam);
        border-radius: 0;
    }

    #modal-tambah .modal-header {
        border-bottom: 2px solid var(--hitam);
        border-radius: 0;
    }

    #modal-tambah .modal-footer {
        border-top: 1px solid var(--garis);
    }

    .nomor-field {
        margin-right: .5rem;
        color: var(--merah);
        font-variant-numeric: tabular-nums;
    }

    .daftar-file {
        margin: .6rem 0 0;
        padding: 0;
        list-style: none;
        font-size: .82rem;
    }

    .daftar-file li {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: .3rem 0;
        border-bottom: 1px solid var(--garis);
    }

    .daftar-file .tidak-valid {
        color: var(--merah);
        font-weight: 700;
    }

    /* ---------- Responsif ---------- */

    @media (max-width: 767.98px) {
        .ubin-total {
            grid-column: span 12;
            grid-row: span 1;
        }

        .ubin-diajukan,
        .ubin-diproses,
        .ubin-selesai,
        .ubin-ditolak {
            grid-column: span 6;
        }

        .ubin {
            min-height: 8rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .sk { animation: none; }
        button.ubin, .tabel-permintaan tbody tr { transition: none; }
    }
</style>


<!-- =========================================================
     KEPALA HALAMAN
========================================================= -->

<section class="mb-5">
    <div class="row g-3 align-items-end">
        <div class="col-md-8">
            <div class="label-kecil indeks mb-2">01 &mdash; Permintaan</div>
            <h1 class="judul">Daftar permintaan</h1>
            <div id="ringkas" class="label-kecil" aria-live="polite"></div>
        </div>

        <div class="col-md-4 text-md-end">
            <div id="info-pengguna" class="label-kecil mb-2"></div>

            <button
                type="button"
                id="btn-tambah"
                class="btn btn-utama d-none"
                data-bs-toggle="modal"
                data-bs-target="#modal-tambah"
            >
                + Buat permintaan
            </button>
        </div>
    </div>
</section>


<!-- =========================================================
     RINGKASAN STATISTIK (BENTO GRID) - KHUSUS ADMIN
     Disembunyikan secara bawaan; hanya ditampilkan untuk admin.
========================================================= -->

<section id="bagian-statistik" class="mb-5 d-none" aria-labelledby="judul-statistik">
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <h2 id="judul-statistik" class="label-kecil indeks mb-0">02 &mdash; Ringkasan</h2>
        <span class="label-kecil">Khusus admin</span>
    </div>

    <div id="pesan-statistik" class="galat d-none" role="alert"></div>

    <div id="bento" class="bento memuat">

        <button type="button" class="ubin ubin-total" data-filter="" aria-pressed="true">
            <span class="ubin-label">Total permintaan</span>
            <span id="stat-total" class="ubin-angka">&ndash;</span>
            <span class="ubin-ket">Semua status. Klik untuk menampilkan semua.</span>
        </button>

        <button type="button" class="ubin ubin-diajukan" data-filter="diajukan" aria-pressed="false">
            <span class="ubin-label">Diajukan</span>
            <span id="stat-diajukan" class="ubin-angka">&ndash;</span>
            <span id="stat-diajukan-ket" class="ubin-ket">Menunggu verifikasi</span>
        </button>

        <div class="ubin ubin-diproses">
            <span class="ubin-label">Diproses</span>
            <span id="stat-diproses" class="ubin-angka">&ndash;</span>
            <span id="stat-diproses-ket" class="ubin-ket">Sedang ditangani</span>
        </div>

        <button type="button" class="ubin ubin-selesai" data-filter="selesai" aria-pressed="false">
            <span class="ubin-label">Selesai</span>
            <span id="stat-selesai" class="ubin-angka">&ndash;</span>
            <span id="stat-selesai-ket" class="ubin-ket">Sudah diserahkan</span>
        </button>

        <button type="button" class="ubin ubin-ditolak" data-filter="ditolak" aria-pressed="false">
            <span class="ubin-label">Ditolak</span>
            <span id="stat-ditolak" class="ubin-angka">&ndash;</span>
            <span id="stat-ditolak-ket" class="ubin-ket">Tidak dilanjutkan</span>
        </button>

        <div class="ubin ubin-sebaran">
            <div class="sebaran-atas">
                <span class="ubin-label" style="--penanda: var(--hitam)">Sebaran status</span>
                <span>
                    <span id="stat-tingkat" class="sebaran-angka">&ndash;</span>
                    <span class="ubin-ket">selesai</span>
                </span>
            </div>

            <div id="sebaran-bar" class="sebaran-bar" role="img" aria-label="Sebaran status permintaan"></div>

            <ul id="sebaran-legenda" class="legenda"></ul>
        </div>

    </div>
</section>


<!-- =========================================================
     DAFTAR PERMINTAAN
========================================================= -->

<section aria-labelledby="judul-daftar">
    <div class="d-flex justify-content-between align-items-baseline mb-2">
        <h2 id="judul-daftar" class="label-kecil indeks mb-0">03 &mdash; Daftar</h2>
        <span id="info-halaman" class="label-kecil indeks"></span>
    </div>

    <nav id="tab-status" class="tab-status" aria-label="Saring berdasarkan status">
        <button type="button" class="tab" data-status="" aria-pressed="true">Semua</button>
        <button type="button" class="tab" data-status="diajukan" aria-pressed="false">Diajukan</button>
        <button type="button" class="tab" data-status="diverifikasi" aria-pressed="false">Diverifikasi</button>
        <button type="button" class="tab" data-status="ditolak" aria-pressed="false">Ditolak</button>
        <button type="button" class="tab" data-status="disetujui" aria-pressed="false">Disetujui</button>
        <button type="button" class="tab" data-status="dikerjakan" aria-pressed="false">Dikerjakan</button>
        <button type="button" class="tab" data-status="selesai" aria-pressed="false">Selesai</button>
    </nav>

    <div id="pesan" class="galat d-none mt-3" role="alert"></div>

    <div class="table-responsive mt-2">
        <table id="tabel-permintaan" class="table tabel tabel-permintaan align-middle">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Perangkat daerah</th>
                    <th>Prioritas</th>
                    <th>Status</th>
                    <th>Target</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="isi-tabel"></tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <button type="button" id="btn-sebelum" class="btn btn-garis">
            &larr; Sebelumnya
        </button>

        <button type="button" id="btn-berikut" class="btn btn-garis">
            Berikutnya &rarr;
        </button>
    </div>
</section>


<!-- =========================================================
     MODAL TAMBAH PERMINTAAN
========================================================= -->

<div class="modal fade" id="modal-tambah" tabindex="-1" aria-labelledby="judul-modal" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="judul-modal">Buat permintaan baru</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Tutup"
                ></button>
            </div>

            <form id="form-tambah">
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="tambah-judul" class="form-label">
                            <span class="nomor-field">01</span>Judul permintaan
                        </label>

                        <input
                            type="text"
                            id="tambah-judul"
                            name="judul"
                            class="form-control"
                            minlength="5"
                            maxlength="200"
                            required
                        >

                        <div class="form-text text-end indeks">
                            <span id="hitung-judul">0</span>/200
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="tambah-jenis" class="form-label">
                            <span class="nomor-field">02</span>Jenis permintaan
                        </label>

                        <select
                            id="tambah-jenis"
                            name="jenis"
                            class="form-select"
                            required
                        >
                            <option value="">Pilih jenis permintaan</option>
                            <option value="aplikasi_baru">Aplikasi baru</option>
                            <option value="pengembangan_fitur">Pengembangan fitur</option>
                            <option value="perbaikan_bug">Perbaikan bug</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tambah-deskripsi" class="form-label">
                            <span class="nomor-field">03</span>Deskripsi
                        </label>

                        <textarea
                            id="tambah-deskripsi"
                            name="deskripsi"
                            class="form-control"
                            rows="5"
                            minlength="10"
                            required
                        ></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="tambah-target" class="form-label">
                            <span class="nomor-field">04</span>Target tanggal
                            <span class="label-kecil ms-1">Opsional</span>
                        </label>

                        <input
                            type="date"
                            id="tambah-target"
                            name="target_tanggal"
                            class="form-control"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="tambah-lampiran" class="form-label">
                            <span class="nomor-field">05</span>Lampiran dokumen
                            <span class="label-kecil ms-1">Opsional</span>
                        </label>

                        <input
                            type="file"
                            id="tambah-lampiran"
                            name="lampiran[]"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf,.docx,.xlsx"
                            multiple
                        >

                        <div class="form-text">
                            Format JPG, PNG, WEBP, PDF, DOCX, XLSX.
                            Maksimal 5 MB per file.
                        </div>

                        <ul id="daftar-file" class="daftar-file"></ul>
                    </div>

                    <div id="pesan-tambah" class="alert alert-danger d-none" role="alert"></div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-garis"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="btn-simpan"
                        class="btn btn-utama"
                    >
                        Simpan permintaan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // KONFIGURASI DAN STATE
    // =========================================================

    const API_URL = '/api/permintaan';
    const STATISTIK_URL = '/api/data-statistik-admin';

    const token = localStorage.getItem('access_token');

    let pengguna = {};

    try {
        pengguna = JSON.parse(localStorage.getItem('user')) || {};
    } catch (error) {
        pengguna = {};
    }

    let halaman = 1;
    const perHalaman = 10;
    let totalData = 0;
    let statusAktif = '';

    const peran = String(pengguna.peran || '').toLowerCase();
    const bolehTambah = peran === 'operator';
    const bolehLihatStatistik = peran === 'admin';

    const STATUS_VALID = [
        'diajukan', 'diverifikasi', 'ditolak',
        'disetujui', 'dikerjakan', 'selesai'
    ];

    const EKSTENSI_BOLEH = ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'docx', 'xlsx'];
    const UKURAN_MAKS = 5 * 1024 * 1024;


    // =========================================================
    // ELEMEN HTML
    // =========================================================

    const tabel = document.getElementById('isi-tabel');
    const ringkas = document.getElementById('ringkas');
    const pesan = document.getElementById('pesan');

    const tabStatus = document.getElementById('tab-status');

    const tombolSebelum = document.getElementById('btn-sebelum');
    const tombolBerikut = document.getElementById('btn-berikut');

    const infoHalaman = document.getElementById('info-halaman');

    const tombolTambah = document.getElementById('btn-tambah');
    const formTambah = document.getElementById('form-tambah');

    const inputJudul = document.getElementById('tambah-judul');
    const inputLampiran = document.getElementById('tambah-lampiran');
    const daftarFile = document.getElementById('daftar-file');

    const bagianStatistik = document.getElementById('bagian-statistik');
    const bento = document.getElementById('bento');
    const pesanStatistik = document.getElementById('pesan-statistik');


    // =========================================================
    // VALIDASI TOKEN
    // =========================================================

    if (!token) {
        window.location.href = '/login';
        return;
    }

    if (!pengguna.id || !pengguna.peran) {
        localStorage.removeItem('access_token');
        localStorage.removeItem('user');

        window.location.href = '/login';
        return;
    }

    document.getElementById('info-pengguna').textContent =
        `${pengguna.nama || pengguna.username} • ${peran}`;

    if (bolehTambah) {
        tombolTambah.classList.remove('d-none');
    }


    // =========================================================
    // HELPER
    // =========================================================

    // Menghindari HTML injection ketika menampilkan data API.
    function escapeHTML(nilai) {
        return String(nilai ?? '').replace(/[&<>"']/g, function (karakter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[karakter];
        });
    }


    // Menggabungkan pesan utama dengan rincian galat per field (422).
    function gabungkanPesanGalat(hasil) {

        const utama = (hasil && hasil.message) || 'Terjadi kesalahan pada server';

        if (!hasil || !hasil.errors || typeof hasil.errors !== 'object') {
            return utama;
        }

        const rincian = Object.values(hasil.errors)
            .flat()
            .filter(Boolean)
            .join(' ');

        return rincian ? `${utama}: ${rincian}` : utama;
    }


    // Mengirim request ke API menggunakan Bearer Token.
    // Mendukung JSON dan FormData.
    async function requestAPI(url, options = {}) {

        const headers = {
            'Accept': 'application/json',
            'Authorization': `Bearer ${token}`,
            ...(options.headers || {})
        };

        if (options.body && !(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        let response;

        try {
            response = await fetch(url, {
                ...options,
                headers
            });
        } catch (error) {
            throw new Error(`Gagal menghubungi server: ${error.message}`);
        }

        const responseText = await response.text();

        let hasil;

        try {
            hasil = JSON.parse(responseText);
        } catch (error) {
            console.error('Respons asli server:', responseText);

            throw new Error(
                `HTTP ${response.status} - Respons server bukan JSON`
            );
        }

        if (response.status === 401) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.href = '/login';

            throw new Error('Sesi berakhir. Silakan login kembali.');
        }

        // API memakai kunci "success" atau "status"; keduanya diterima.
        if (!response.ok || (hasil.success !== true && hasil.status !== true)) {
            throw new Error(gabungkanPesanGalat(hasil));
        }

        return hasil;
    }


    // Upload satu atau beberapa file lampiran.
    async function unggahLampiran(id, files) {

        if (!files || files.length === 0) {
            return null;
        }

        const formData = new FormData();

        Array.from(files).forEach(function (file) {
            formData.append('lampiran[]', file);
        });

        return await requestAPI(`${API_URL}/${id}/lampiran`, {
            method: 'POST',
            body: formData
        });
    }


    // Menampilkan pesan error.
    function tampilkanPesan(teks) {
        pesan.textContent = teks;
        pesan.classList.remove('d-none');
    }


    // Menyembunyikan pesan error.
    function sembunyikanPesan() {
        pesan.textContent = '';
        pesan.classList.add('d-none');
    }


    // Format tanggal.
    function formatTanggal(tanggal) {

        if (!tanggal) {
            return '-';
        }

        const hasil = new Date(tanggal + 'T00:00:00');

        if (Number.isNaN(hasil.getTime())) {
            return tanggal;
        }

        return hasil.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }


    // Format angka dengan pemisah ribuan ala Indonesia.
    function formatAngka(nilai) {
        return Number(nilai || 0).toLocaleString('id-ID');
    }


    // Format dua digit untuk penomoran halaman: 1 -> "01".
    function duaDigit(nilai) {
        return String(nilai).padStart(2, '0');
    }


    // =========================================================
    // GET /api/data-statistik-admin  (KHUSUS ADMIN)
    // Setiap baris dikomentari agar fungsinya jelas.
    // =========================================================

    async function muatStatistik() {

        // Jika pengguna bukan admin, hentikan fungsi: tidak ada request dan bagian statistik tetap tersembunyi
        if (!bolehLihatStatistik) {
            return;
        }

        // Tampilkan bagian statistik (sebelumnya disembunyikan dengan class d-none)
        bagianStatistik.classList.remove('d-none');

        // Beri status "memuat" pada bento agar angka tampak samar selagi menunggu data
        bento.classList.add('memuat');

        // Sembunyikan pesan galat statistik dari percobaan sebelumnya
        pesanStatistik.classList.add('d-none');

        try { // Awal blok yang dijaga: galat jaringan atau respons rusak ditangkap di bagian catch

            // Kirim request ke server dan tunggu (await) sampai respons diterima
            const response = await fetch(STATISTIK_URL, {

                // Pakai metode GET karena request ini hanya membaca data
                method: 'GET',

                // Header yang dikirim bersama request
                headers: {

                    // Meminta server membalas dalam format JSON
                    'Accept': 'application/json',

                    // Menyertakan token login (Bearer) agar server tahu siapa pengirimnya
                    'Authorization': `Bearer ${token}`
                }
            });

            // Jika server menjawab 401 (token tidak ada, salah, atau kedaluwarsa)
            if (response.status === 401) {

                // Hapus token yang sudah tidak berlaku
                localStorage.removeItem('access_token');

                // Hapus data pengguna yang tersimpan di browser
                localStorage.removeItem('user');

                // Arahkan pengguna ke halaman login
                window.location.href = '/login';

                // Hentikan fungsi karena sesi sudah berakhir
                return;
            }

            // Jika server menjawab 403 (menurut server, pengguna ini bukan admin)
            if (response.status === 403) {

                // Sembunyikan bagian statistik tanpa menampilkan pesan galat
                bagianStatistik.classList.add('d-none');

                // Hentikan fungsi karena tidak ada data yang boleh ditampilkan
                return;
            }

            // Ubah isi respons dari teks JSON menjadi objek JavaScript
            const hasil = await response.json();

            // Pastikan HTTP berhasil dan API menandai sukses (kunci "status" atau "success")
            if (!response.ok || (hasil.status !== true && hasil.success !== true)) {

                // Lempar galat berisi pesan dari server agar ditangani blok catch
                throw new Error(hasil.message || 'Statistik tidak dapat dimuat.');
            }

            // Tampilkan angka dari server (hasil.data) ke ubin bento
            renderStatistik(hasil.data || {});

        } catch (error) { // Menangani galat jaringan, JSON rusak, atau galat yang dilempar di atas

            // Pilih pesan: JSON rusak diganti pesan ramah, selain itu pakai pesan galat aslinya
            pesanStatistik.textContent = error instanceof SyntaxError
                ? 'Respons statistik dari server tidak valid.'
                : error.message;

            // Tampilkan kotak pesan galat statistik
            pesanStatistik.classList.remove('d-none');

        } finally { // Selalu dijalankan, berhasil maupun gagal

            // Hilangkan status "memuat" agar tampilan angka kembali normal
            bento.classList.remove('memuat');
        }
    }


    // Mengisi ubin bento dengan data statistik.
    function renderStatistik(data) {

        const total = Number(data.total || 0);
        const diajukan = Number(data.diajukan || 0);
        const diproses = Number(data.diproses || 0);
        const selesai = Number(data.selesai || 0);
        const ditolak = Number(data.ditolak || 0);

        // Sisa permintaan yang tidak masuk empat kelompok di atas.
        const lainnya = Math.max(0, total - (diajukan + diproses + selesai + ditolak));

        const persen = function (nilai) {
            return total > 0 ? Math.round((nilai / total) * 100) : 0;
        };

        document.getElementById('stat-total').textContent = formatAngka(total);
        document.getElementById('stat-diajukan').textContent = formatAngka(diajukan);
        document.getElementById('stat-diproses').textContent = formatAngka(diproses);
        document.getElementById('stat-selesai').textContent = formatAngka(selesai);
        document.getElementById('stat-ditolak').textContent = formatAngka(ditolak);

        document.getElementById('stat-diajukan-ket').textContent =
            `${persen(diajukan)}% dari total · klik untuk menyaring`;
        document.getElementById('stat-diproses-ket').textContent =
            `${persen(diproses)}% dari total`;
        document.getElementById('stat-selesai-ket').textContent =
            `${persen(selesai)}% dari total · klik untuk menyaring`;
        document.getElementById('stat-ditolak-ket').textContent =
            `${persen(ditolak)}% dari total · klik untuk menyaring`;

        document.getElementById('stat-tingkat').textContent = `${persen(selesai)}%`;

        // Bilah sebaran + legenda (hanya angka yang disisipkan ke HTML).
        const kelompok = [
            { kelas: 'diajukan', nama: 'Diajukan', nilai: diajukan },
            { kelas: 'diproses', nama: 'Diproses', nilai: diproses },
            { kelas: 'selesai', nama: 'Selesai', nilai: selesai },
            { kelas: 'ditolak', nama: 'Ditolak', nilai: ditolak },
            { kelas: 'lainnya', nama: 'Lainnya', nilai: lainnya }
        ].filter(function (item) {
            return item.kelas !== 'lainnya' || item.nilai > 0;
        });

        const bar = document.getElementById('sebaran-bar');
        const legenda = document.getElementById('sebaran-legenda');

        bar.innerHTML = total > 0
            ? kelompok
                .filter(function (item) { return item.nilai > 0; })
                .map(function (item) {
                    return `<div class="segmen segmen-${item.kelas}"
                                 style="width: ${(item.nilai / total) * 100}%"
                                 title="${item.nama}: ${item.nilai}"></div>`;
                }).join('')
            : '';

        legenda.innerHTML = kelompok.map(function (item) {
            return `
                <li>
                    <i class="segmen-${item.kelas}"></i>
                    ${item.nama}
                    <strong>${formatAngka(item.nilai)}</strong>
                </li>
            `;
        }).join('');
    }


    // =========================================================
    // GET /api/permintaan
    // Mengambil daftar permintaan.
    // =========================================================

    function renderSkeleton() {

        let baris = '';

        for (let i = 0; i < 5; i++) {
            baris += `
                <tr>
                    <td data-label=""><span class="sk" style="max-width: 6rem"></span></td>
                    <td data-label=""><span class="sk" style="max-width: 14rem"></span></td>
                    <td data-label=""><span class="sk"></span></td>
                    <td data-label=""><span class="sk" style="max-width: 4rem"></span></td>
                    <td data-label=""><span class="sk" style="max-width: 5rem"></span></td>
                    <td data-label=""><span class="sk"></span></td>
                    <td data-label=""><span class="sk" style="max-width: 4rem"></span></td>
                </tr>
            `;
        }

        tabel.innerHTML = baris;
    }


    async function muatPermintaan() {

        sembunyikanPesan();
        renderSkeleton();

        const parameter = new URLSearchParams({
            page: halaman,
            per_page: perHalaman
        });

        if (statusAktif) {
            parameter.set('status', statusAktif);
        }

        try {

            const hasil = await requestAPI(`${API_URL}?${parameter}`);

            const data = hasil.data || [];
            const meta = hasil.meta || {};

            totalData = Number(meta.total || 0);

            renderTabel(data);

            const totalHalaman = Math.max(
                1,
                Math.ceil(totalData / perHalaman)
            );

            ringkas.textContent = statusAktif
                ? `${formatAngka(totalData)} permintaan berstatus ${statusAktif}`
                : `${formatAngka(totalData)} permintaan ditemukan`;

            infoHalaman.textContent =
                `${duaDigit(halaman)} / ${duaDigit(totalHalaman)}`;

            tombolSebelum.disabled = halaman <= 1;
            tombolBerikut.disabled = halaman >= totalHalaman;

        } catch (error) {

            tabel.innerHTML = `
                <tr>
                    <td colspan="7" data-label="" class="text-center text-danger py-4">
                        Gagal memuat data.
                    </td>
                </tr>
            `;

            tampilkanPesan(error.message);
        }
    }


    // =========================================================
    // RENDER TABEL
    // =========================================================

    function renderPrioritas(prioritas) {

        const nilai = String(prioritas || '').toLowerCase();

        if (!['rendah', 'sedang', 'tinggi'].includes(nilai)) {
            return '<span class="text-muted">&ndash;</span>';
        }

        return `<span class="prioritas prioritas-${nilai}">${nilai}</span>`;
    }


    function renderStatus(status) {

        const nilai = String(status || '').toLowerCase();
        const kelas = STATUS_VALID.includes(nilai) ? `status-${nilai}` : '';

        return `<span class="status ${kelas}">${escapeHTML(status)}</span>`;
    }


    function renderTabel(data) {

        if (!data.length) {

            const aksiBuat = bolehTambah
                ? `<div class="mt-3">
                       <button
                           type="button"
                           class="btn btn-garis"
                           data-bs-toggle="modal"
                           data-bs-target="#modal-tambah"
                       >+ Buat permintaan</button>
                   </div>`
                : '';

            tabel.innerHTML = `
                <tr>
                    <td colspan="7" data-label="" class="text-center py-5">
                        <div class="fw-bold">
                            ${statusAktif
                                ? 'Tidak ada permintaan dengan status ini.'
                                : 'Belum ada data permintaan.'}
                        </div>
                        ${aksiBuat}
                    </td>
                </tr>
            `;

            return;
        }

        tabel.innerHTML = data.map(function (item) {

            const tautan = `/permintaan/${encodeURIComponent(item.id)}`;

            return `
                <tr>
                    <td data-label="Nomor" class="nomor">${escapeHTML(item.nomor)}</td>

                    <td data-label="Judul">
                        <a href="${tautan}" class="judul-baris">
                            ${escapeHTML(item.judul)}
                        </a>
                    </td>

                    <td data-label="Perangkat daerah">${escapeHTML(item.perangkat_daerah)}</td>
                    <td data-label="Prioritas">${renderPrioritas(item.prioritas)}</td>
                    <td data-label="Status">${renderStatus(item.status)}</td>
                    <td data-label="Target">${formatTanggal(item.target_tanggal)}</td>

                    <td data-label="Aksi">
                        <a href="${tautan}" class="btn btn-sm btn-garis">
                            Detail &rarr;
                        </a>
                    </td>
                </tr>
            `;

        }).join('');
    }


    // =========================================================
    // FILTER STATUS (tab dan ubin bento)
    // =========================================================

    function aturStatusAktif(status) {

        statusAktif = STATUS_VALID.includes(status) ? status : '';
        halaman = 1;

        // Sinkronkan tab.
        tabStatus.querySelectorAll('.tab').forEach(function (tab) {
            tab.setAttribute(
                'aria-pressed',
                String(tab.dataset.status === statusAktif)
            );
        });

        // Sinkronkan ubin bento yang bisa diklik.
        bento.querySelectorAll('button.ubin').forEach(function (ubin) {
            ubin.setAttribute(
                'aria-pressed',
                String(ubin.dataset.filter === statusAktif)
            );
        });

        muatPermintaan();
    }


    // =========================================================
    // LAMPIRAN: validasi dan daftar file di form
    // =========================================================

    function ukuranTeks(byte) {
        return byte >= 1024 * 1024
            ? (byte / (1024 * 1024)).toFixed(1) + ' MB'
            : Math.max(1, Math.round(byte / 1024)) + ' KB';
    }


    // Mengembalikan pesan galat bila ada file yang tidak sesuai, atau '' jika semua valid.
    function periksaLampiran(files) {

        for (const file of Array.from(files)) {

            const ekstensi = file.name.split('.').pop().toLowerCase();

            if (!EKSTENSI_BOLEH.includes(ekstensi)) {
                return `Format "${file.name}" tidak diizinkan.`;
            }

            if (file.size > UKURAN_MAKS) {
                return `"${file.name}" melebihi 5 MB.`;
            }
        }

        return '';
    }


    function renderDaftarFile() {

        const files = Array.from(inputLampiran.files);

        daftarFile.innerHTML = files.map(function (file) {

            const ekstensi = file.name.split('.').pop().toLowerCase();
            const valid = EKSTENSI_BOLEH.includes(ekstensi) && file.size <= UKURAN_MAKS;

            return `
                <li class="${valid ? '' : 'tidak-valid'}">
                    <span>${escapeHTML(file.name)}</span>
                    <span>${ukuranTeks(file.size)}${valid ? '' : ' · tidak valid'}</span>
                </li>
            `;

        }).join('');
    }


    // =========================================================
    // POST /api/permintaan
    // Membuat permintaan baru.
    // =========================================================

    async function tambahPermintaan(event) {

        event.preventDefault();

        const tombol = document.getElementById('btn-simpan');
        const pesanTambah = document.getElementById('pesan-tambah');

        const files = inputLampiran.files;

        pesanTambah.classList.add('d-none');

        // Cegah pengiriman bila ada lampiran yang tidak valid.
        const galatLampiran = periksaLampiran(files);

        if (galatLampiran) {
            pesanTambah.textContent = galatLampiran;
            pesanTambah.classList.remove('d-none');
            return;
        }

        const data = {
            judul: inputJudul.value.trim(),
            jenis: document.getElementById('tambah-jenis').value,
            deskripsi: document.getElementById('tambah-deskripsi').value.trim(),
            target_tanggal: document.getElementById('tambah-target').value
        };

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        try {

            // 1. Buat permintaan terlebih dahulu.
            const hasil = await requestAPI(API_URL, {
                method: 'POST',
                body: JSON.stringify(data)
            });

            const permintaanId = hasil.data.id;

            // 2. Upload lampiran jika ada.
            if (files.length > 0) {

                try {
                    await unggahLampiran(permintaanId, files);

                } catch (error) {
                    tampilkanPesan(
                        `Permintaan berhasil dibuat, tetapi lampiran gagal diunggah: ${error.message}`
                    );
                }
            }

            // 3. Bersihkan form.
            formTambah.reset();
            daftarFile.innerHTML = '';
            document.getElementById('hitung-judul').textContent = '0';

            // 4. Tutup modal.
            bootstrap.Modal
                .getOrCreateInstance(document.getElementById('modal-tambah'))
                .hide();

            // 5. Kembali ke tampilan semua status, halaman pertama.
            aturStatusAktif('');

        } catch (error) {

            pesanTambah.textContent = error.message;
            pesanTambah.classList.remove('d-none');

        } finally {

            tombol.disabled = false;
            tombol.textContent = 'Simpan permintaan';
        }
    }


    // =========================================================
    // EVENT LISTENERS
    // =========================================================

    tabStatus.addEventListener('click', function (event) {

        const tab = event.target.closest('.tab');

        if (tab) {
            aturStatusAktif(tab.dataset.status);
        }
    });


    bento.addEventListener('click', function (event) {

        const ubin = event.target.closest('button.ubin');

        if (!ubin) {
            return;
        }

        aturStatusAktif(ubin.dataset.filter);

        // Gulir ke daftar agar hasil penyaringan langsung terlihat.
        const kurangiGerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        document.getElementById('judul-daftar').scrollIntoView({
            behavior: kurangiGerak ? 'auto' : 'smooth',
            block: 'start'
        });
    });


    tombolSebelum.addEventListener('click', function () {

        if (halaman > 1) {
            halaman--;
            muatPermintaan();
        }

    });


    tombolBerikut.addEventListener('click', function () {

        const totalHalaman = Math.max(
            1,
            Math.ceil(totalData / perHalaman)
        );

        if (halaman < totalHalaman) {
            halaman++;
            muatPermintaan();
        }

    });


    inputJudul.addEventListener('input', function () {
        document.getElementById('hitung-judul').textContent = inputJudul.value.length;
    });


    inputLampiran.addEventListener('change', renderDaftarFile);


    formTambah.addEventListener('submit', tambahPermintaan);


    document.getElementById('modal-tambah').addEventListener('show.bs.modal', function () {
        document.getElementById('pesan-tambah').classList.add('d-none');
    });


    // =========================================================
    // INISIALISASI
    // =========================================================

    muatPermintaan();

    // Statistik hanya dimuat untuk admin (dicek di dalam fungsinya).
    muatStatistik();

});
</script>

<?= $this->endSection() ?>