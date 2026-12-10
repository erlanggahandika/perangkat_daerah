
<?= $this->extend('layout/main') ?>

<?= $this->section('isi') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="judul">Detail permintaan</h1>
        <div class="label-kecil">
            Informasi lengkap dan riwayat penanganan permintaan.
        </div>
    </div>

    <a href="/permintaan" class="btn btn-garis">
        Kembali
    </a>
</div>

<div id="pesan" class="galat d-none mb-3" role="alert"></div>

<div id="konten-detail">
    <div class="text-center py-5">
        Memuat detail permintaan...
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // KONFIGURASI DAN STATE
    // =========================================================

    const API_URL = '/api/permintaan';
    const DEVELOPER_API_URL = '/api/getdeveloper';

    const PERMINTAAN_ID = <?= json_encode($id) ?>;
    const token = localStorage.getItem('access_token');

    const PILIHAN_STATUS = [
        'diajukan',
        'diverifikasi',
        'ditolak',
        'disetujui',
        'dikerjakan',
        'selesai'
    ];

    const STATUS_PENUGASAN = [
        'diverifikasi',
        'disetujui',
        'dikerjakan'
    ];

    const STATUS_UBAH_PENUGASAN = [
        'disetujui',
        'dikerjakan'
    ];

    let pengguna = {};
    let permintaanAktif = null;
    let daftarDeveloper = [];
    let objectUrls = [];

    let gagalMemuatDeveloper = false;

    try {
        pengguna = JSON.parse(localStorage.getItem('user')) || {};
    } catch (error) {
        pengguna = {};
    }

    const peran = String(pengguna.peran || '').toLowerCase();

    const bolehUbahStatus = ['admin', 'developer'].includes(peran);
    const bolehPilihDeveloper = peran === 'admin';
    const bolehKelolaPengajuan = peran === 'operator';

    // =========================================================
    // ELEMEN HTML
    // =========================================================

    const konten = document.getElementById('konten-detail');
    const pesan = document.getElementById('pesan');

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

    // =========================================================
    // HELPER
    // =========================================================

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

    function bersihkanObjectUrls() {
        objectUrls.forEach(url => URL.revokeObjectURL(url));
        objectUrls = [];
    }

    function gabungkanPesanGalat(hasil) {

        const utama = (hasil && hasil.message) || 'Permintaan gagal';

        if (!hasil || !hasil.errors || typeof hasil.errors !== 'object') {
            return utama;
        }

        const rincian = Object.values(hasil.errors)
            .flat()
            .filter(Boolean)
            .join(' ');

        return rincian ? `${utama}: ${rincian}` : utama;
    }

    // =========================================================
    // REQUEST API
    // =========================================================

    async function requestAPI(url, options = {}) {

        const tokenTerbaru = localStorage.getItem('access_token');

        const headers = {
            'Accept': 'application/json',
            'Authorization': `Bearer ${tokenTerbaru}`,
            ...(options.headers || {})
        };

        if (!(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        const response = await fetch(url, {
            ...options,
            headers
        });

        let hasil;

        try {
            hasil = await response.json();
        } catch (error) {
            throw new Error('Respons server tidak valid.');
        }

        if (response.status === 401) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.href = '/login';

            throw new Error('Sesi berakhir. Silakan login kembali.');
        }

        if (!response.ok || (hasil.success !== true && hasil.status !== true)) {
            throw new Error(gabungkanPesanGalat(hasil));
        }

        return hasil;
    }

    // =========================================================
    // GET DEVELOPER
    // =========================================================

    async function muatDataDeveloper() {

        if (!bolehPilihDeveloper) {
            return;
        }

        try {

            const hasil = await requestAPI(DEVELOPER_API_URL);

            daftarDeveloper = hasil.data || [];
            gagalMemuatDeveloper = false;

        } catch (error) {

            console.error('Gagal mengambil data developer:', error);

            daftarDeveloper = [];
            gagalMemuatDeveloper = true;
        }
    }

    // =========================================================
    // FORMAT TANGGAL
    // =========================================================

    function formatTanggal(tanggal) {

        if (!tanggal) {
            return '-';
        }

        const hasil = new Date(
            /^\d{4}-\d{2}-\d{2}$/.test(tanggal)
                ? `${tanggal}T00:00:00`
                : tanggal
        );

        if (Number.isNaN(hasil.getTime())) {
            return tanggal;
        }

        return hasil.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function formatWaktu(waktu) {

        if (!waktu) {
            return '-';
        }

        const hasil = new Date(waktu);

        if (Number.isNaN(hasil.getTime())) {
            return waktu;
        }

        return hasil.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            timeZone: 'Asia/Jakarta'
        });
    }

    // =========================================================
    // PESAN
    // =========================================================

    function tampilkanPesan(teks) {
        pesan.textContent = teks;
        pesan.classList.remove('d-none');
    }

    function sembunyikanPesan() {
        pesan.textContent = '';
        pesan.classList.add('d-none');
    }

    // =========================================================
    // PREVIEW LAMPIRAN
    // =========================================================

    async function ambilFileLampiran(file) {

        const url = `${API_URL}/${PERMINTAAN_ID}/lampiran/${file.id}`;

        let response;

        try {

            response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('access_token')}`
                }
            });

        } catch (error) {
            throw new Error(`Gagal mengambil lampiran: ${error.message}`);
        }

        if (response.status === 401) {

            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.href = '/login';

            throw new Error('Sesi berakhir. Silakan login kembali.');
        }

        if (!response.ok) {

            let message = 'Gagal memuat lampiran.';

            try {
                const hasil = await response.json();
                message = hasil.message || message;
            } catch (error) {}

            throw new Error(`HTTP ${response.status} - ${message}`);
        }

        return await response.blob();
    }

    async function muatPreviewLampiran(lampiran) {

        for (const file of lampiran) {

            const wadah = document.getElementById(
                `preview-lampiran-${file.id}`
            );

            if (!wadah) {
                continue;
            }

            try {

                const blob = await ambilFileLampiran(file);
                const blobUrl = URL.createObjectURL(blob);

                objectUrls.push(blobUrl);

                const tipe = blob.type || file.tipe || '';

                if ([
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ].includes(tipe)) {

                    wadah.innerHTML = `
                        <a href="${blobUrl}" target="_blank" rel="noopener">
                            <img
                                src="${blobUrl}"
                                alt="${escapeHTML(file.nama_file)}"
                                class="img-thumbnail"
                                style="
                                    width: 180px;
                                    height: 140px;
                                    object-fit: cover;
                                    cursor: zoom-in;
                                "
                            >
                        </a>

                        <div class="small text-muted mt-2">
                            Klik gambar untuk melihat ukuran penuh.
                        </div>
                    `;

                } else if (tipe === 'application/pdf') {

                    wadah.innerHTML = `
                        <div class="mt-3">

                            <iframe
                                src="${blobUrl}"
                                title="${escapeHTML(file.nama_file)}"
                                style="
                                    width: 100%;
                                    height: 500px;
                                    border: 1px solid #dee2e6;
                                    border-radius: 8px;
                                "
                            ></iframe>

                            <a
                                href="${blobUrl}"
                                target="_blank"
                                rel="noopener"
                                class="btn btn-sm btn-outline-dark mt-2"
                            >
                                Buka PDF di tab baru
                            </a>

                        </div>
                    `;

                } else {

                    wadah.innerHTML = `
                        <a
                            href="${blobUrl}"
                            download="${escapeHTML(file.nama_file)}"
                            class="btn btn-sm btn-outline-dark"
                        >
                            Unduh dokumen
                        </a>
                    `;
                }

            } catch (error) {

                wadah.innerHTML = `
                    <small class="text-danger">
                        Gagal memuat preview:
                        ${escapeHTML(error.message)}
                    </small>
                `;
            }
        }
    }

    // =========================================================
    // GET DETAIL PERMINTAAN
    // =========================================================

    async function muatDetail() {

        sembunyikanPesan();

        konten.innerHTML = `
            <div class="text-center py-5">
                Memuat detail permintaan...
            </div>
        `;

        try {

            const hasil = await requestAPI(
                `${API_URL}/${PERMINTAAN_ID}`
            );

            permintaanAktif = hasil.data;

            await muatDataDeveloper();

            renderDetail(permintaanAktif);

        } catch (error) {

            konten.innerHTML = `
                <div class="text-center py-5">
                    <h5>Detail tidak dapat dimuat</h5>

                    <p class="text-muted">
                        ${escapeHTML(error.message)}
                    </p>

                    <a href="/permintaan" class="btn btn-outline-dark">
                        Kembali ke daftar
                    </a>
                </div>
            `;
        }
    }

    // =========================================================
    // RENDER DETAIL PERMINTAAN
    // =========================================================

    function renderDetail(data) {

        const riwayat = data.riwayat_status || [];
        const lampiran = data.lampiran || [];

        const statusSekarang = String(data.status || '').toLowerCase();

        const statusBolehPilihDeveloper =
            STATUS_PENUGASAN.includes(statusSekarang);

        const tampilkanDropdownPenugasan =
            bolehPilihDeveloper && statusBolehPilihDeveloper;

        const prioritasSekarang = String(data.prioritas || '').toLowerCase();

        // Operator hanya boleh edit/hapus saat status diajukan.
        const bolehEditHapus =
            bolehKelolaPengajuan && statusSekarang === 'diajukan';

        const atributNonaktif = bolehEditHapus
            ? ''
            : 'disabled aria-disabled="true"';

        let html = `

            ${
                bolehKelolaPengajuan
                    ? `
                        <!-- AKSI OPERATOR -->

                        <div class="d-flex flex-wrap gap-2 mb-4">

                            <button
                                type="button"
                                id="btn-edit-pengajuan"
                                class="btn btn-outline-dark"
                                ${atributNonaktif}
                            >
                                Edit permintaan
                            </button>

                            <button
                                type="button"
                                id="btn-hapus-pengajuan"
                                class="btn btn-outline-danger"
                                ${atributNonaktif}
                            >
                                Hapus permintaan
                            </button>

                        </div>

                        ${
                            !bolehEditHapus
                                ? `
                                    <div class="alert alert-light border small">
                                        Permintaan tidak dapat diedit atau dihapus
                                        karena sudah melewati status pengajuan.
                                    </div>
                                `
                                : ''
                        }
                    `
                    : ''
            }

            <!-- INFORMASI UTAMA -->

            <div class="mb-4">

                <div class="label-kecil mb-1">
                    Nomor permintaan
                </div>

                <h4>${escapeHTML(data.nomor)}</h4>

            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-8">
                    <div class="label-kecil mb-1">Judul permintaan</div>
                    <div class="fw-semibold">
                        ${escapeHTML(data.judul)}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="label-kecil mb-1">Status</div>
                    <span class="badge text-bg-light border">
                        ${escapeHTML(data.status)}
                    </span>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Jenis permintaan</div>
                    <div>${escapeHTML(data.jenis)}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Prioritas</div>
                    <div>${escapeHTML(data.prioritas || '-')}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Perangkat daerah</div>
                    <div>
                        ${escapeHTML(data.perangkat_daerah?.nama || '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Pemohon</div>
                    <div>
                        ${escapeHTML(data.pemohon?.nama || '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Developer</div>
                    <div>
                        ${escapeHTML(data.developer?.nama || '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Target tanggal</div>
                    <div>
                        ${escapeHTML(data.target_tanggal?.date || data.target_tanggal || '-')}
                    </div>
                </div>

            </div>

            <hr>

            <!-- DESKRIPSI -->

            <div class="mb-4">

                <h6 class="mb-2">
                    Deskripsi
                </h6>

                <div style="white-space: pre-wrap;">${escapeHTML(data.deskripsi)}</div>

            </div>

        `;

        // =====================================================
        // ALASAN PENOLAKAN
        // =====================================================

        if (data.alasan_penolakan) {

            html += `
                <div class="alert alert-warning">
                    <strong>Alasan penolakan:</strong>
                    <br>
                    ${escapeHTML(data.alasan_penolakan)}
                </div>
            `;
        }

        // =====================================================
        // DAFTAR LAMPIRAN
        // =====================================================

        html += `
            <hr>

            <div class="mb-4">

                <h6 class="mb-3">
                    Lampiran dokumen
                </h6>
        `;

        if (lampiran.length > 0) {

            html += `
                <div class="row g-3">

                    ${lampiran.map(function (file) {

                        return `
                            <div class="col-12">

                                <div class="border rounded p-3">

                                    <div class="fw-semibold">
                                        ${escapeHTML(file.nama_file)}
                                    </div>

                                    <small class="text-muted">
                                        Tahap:
                                        ${escapeHTML(file.tahap || '-')}

                                        &bull;

                                        ${escapeHTML(file.tipe || '-')}

                                        &bull;

                                        ${file.ukuran
                                            ? (Number(file.ukuran) / 1024).toFixed(1) + ' KB'
                                            : '-'
                                        }
                                    </small>

                                    <div
                                        id="preview-lampiran-${Number(file.id)}"
                                        class="mt-3"
                                    >
                                        <div class="text-muted small">
                                            Memuat preview...
                                        </div>
                                    </div>

                                </div>

                            </div>
                        `;

                    }).join('')}

                </div>
            `;

        } else {

            html += `
                <p class="text-muted">
                    Belum ada lampiran.
                </p>
            `;
        }

        // FORM UPLOAD LAMPIRAN

        html += `
                <form id="form-lampiran" enctype="multipart/form-data">

                    <div class="mb-3 mt-3">

                        <label for="file-lampiran" class="form-label">
                            Tambahkan lampiran
                        </label>

                        <input
                            type="file"
                            id="file-lampiran"
                            name="lampiran[]"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf,.docx,.xlsx"
                            multiple
                            required
                        >

                        <div class="form-text">
                            Format JPG, PNG, WEBP, PDF, DOCX, XLSX.
                            Maksimal 5 MB per file.
                        </div>

                    </div>

                    <div
                        id="pesan-lampiran"
                        class="alert alert-danger d-none"
                    ></div>

                    <button
                        type="submit"
                        id="btn-upload-lampiran"
                        class="btn btn-outline-dark"
                    >
                        Unggah lampiran
                    </button>

                </form>

            </div>
        `;

        // =====================================================
        // RIWAYAT PERUBAHAN STATUS
        // =====================================================

        html += `
            <hr>

            <h6 class="mb-3">
                Riwayat status
            </h6>
        `;

        if (riwayat.length > 0) {

            html += `
                <div class="table-responsive">

                    <table class="table table-sm">

                        <thead>
                            <tr>
                                <th>Dari</th>
                                <th>Menjadi</th>
                                <th>Oleh</th>
                                <th>Catatan</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>

                        <tbody>

                            ${riwayat.map(function (item) {

                                return `
                                    <tr>
                                        <td>
                                            ${escapeHTML(item.status_dari || '-')}
                                        </td>

                                        <td>
                                            ${escapeHTML(item.status_ke)}
                                        </td>

                                        <td>
                                            ${escapeHTML(item.oleh || '-')}
                                        </td>

                                        <td>
                                            ${escapeHTML(item.catatan || '-')}
                                        </td>

                                        <td>
                                            ${escapeHTML(formatWaktu(item.waktu))}
                                        </td>
                                    </tr>
                                `;

                            }).join('')}

                        </tbody>

                    </table>

                </div>
            `;

        } else {

            html += `
                <p class="text-muted">
                    Belum ada riwayat perubahan status.
                </p>
            `;
        }

        // =====================================================
        // FORM PERUBAHAN STATUS
        // =====================================================

        if (bolehUbahStatus) {

            html += `
                <hr>

                <h6 class="mb-3">
                    Ubah status permintaan
                </h6>

                <form id="form-status">

                    <div class="mb-3">

                        <label for="status-baru" class="form-label">
                            Status tujuan
                        </label>

                        <select
                            id="status-baru"
                            class="form-select"
                            required
                        >

                            <option value="">
                                Pilih status
                            </option>

                            ${PILIHAN_STATUS.map(function (status) {

                                return `
                                    <option value="${status}">
                                        ${status}${status === statusSekarang ? ' (saat ini)' : ''}
                                    </option>
                                `;

                            }).join('')}

                        </select>

                        ${
                            tampilkanDropdownPenugasan &&
                            STATUS_UBAH_PENUGASAN.includes(statusSekarang)
                                ? `
                                    <div class="form-text">
                                        Untuk hanya mengubah prioritas atau developer,
                                        pilih status yang sama dengan status saat ini.
                                    </div>
                                `
                                : ''
                        }

                    </div>

                    ${
                        tampilkanDropdownPenugasan
                            ? `
                                <div class="mb-3">

                                    <label for="prioritas-baru" class="form-label">
                                        Prioritas permintaan
                                    </label>

                                    <select
                                        id="prioritas-baru"
                                        class="form-select"
                                    >

                                        <option value="">
                                            Pilih prioritas
                                        </option>

                                        <option value="rendah" ${prioritasSekarang === 'rendah' ? 'selected' : ''}>
                                            Rendah
                                        </option>

                                        <option value="sedang" ${prioritasSekarang === 'sedang' ? 'selected' : ''}>
                                            Sedang
                                        </option>

                                        <option value="tinggi" ${prioritasSekarang === 'tinggi' ? 'selected' : ''}>
                                            Tinggi
                                        </option>

                                    </select>

                                    <div class="form-text">
                                        Prioritas wajib dipilih ketika permintaan disetujui.
                                    </div>

                                </div>

                                <div class="mb-3">

                                    <label for="developer-id" class="form-label">
                                        Pilih developer
                                    </label>

                                    <select
                                        id="developer-id"
                                        class="form-select"
                                        ${gagalMemuatDeveloper ? 'disabled' : ''}
                                    >

                                        <option value="">
                                            Tidak ada developer dipilih
                                        </option>

                                        ${daftarDeveloper.map(function (developer) {

                                            return `
                                                <option
                                                    value="${Number(developer.id)}"
                                                    ${Number(data.developer_id) === Number(developer.id) ? 'selected' : ''}
                                                >
                                                    ${escapeHTML(developer.nama)}
                                                </option>
                                            `;

                                        }).join('')}

                                    </select>

                                    ${
                                        gagalMemuatDeveloper
                                            ? `
                                                <div class="form-text text-danger">
                                                    Gagal memuat data developer.
                                                    Silakan muat ulang halaman.
                                                </div>
                                            `
                                            : `
                                                <div class="form-text">
                                                    Pilih developer yang akan menangani permintaan ini.
                                                </div>
                                            `
                                    }

                                </div>
                            `
                            : ''
                    }

                    <div class="mb-3">

                        <label for="catatan-status" class="form-label">
                            Catatan
                        </label>

                        <textarea
                            id="catatan-status"
                            class="form-control"
                            rows="3"
                            placeholder="Catatan perubahan status (jika diperlukan)"
                        ></textarea>

                        <div class="form-text">
                            Saat menolak permintaan, catatan ini dipakai sebagai alasan penolakan (wajib).
                        </div>

                    </div>

                    <div
                        id="pesan-status"
                        class="alert alert-danger d-none"
                    ></div>

                    <button
                        type="submit"
                        id="btn-ubah-status"
                        class="btn btn-dark"
                        ${
                            tampilkanDropdownPenugasan && gagalMemuatDeveloper
                                ? 'disabled'
                                : ''
                        }
                    >
                        Simpan perubahan status
                    </button>

                </form>
            `;
        }

        // =====================================================
        // MODAL EDIT PERMINTAAN
        // =====================================================

        if (bolehKelolaPengajuan) {

            html += `
                <div
                    class="modal fade"
                    id="modal-edit-pengajuan"
                    tabindex="-1"
                    aria-hidden="true"
                >
                    <div class="modal-dialog modal-lg modal-dialog-centered">

                        <div class="modal-content">

                            <form id="form-edit-pengajuan">

                                <div class="modal-header">

                                    <h5 class="modal-title">
                                        Edit permintaan
                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Tutup"
                                    ></button>

                                </div>

                                <div class="modal-body">

                                    <div
                                        id="pesan-edit-pengajuan"
                                        class="alert alert-danger d-none"
                                    ></div>

                                    <div class="mb-3">

                                        <label class="form-label" for="edit-judul">
                                            Judul permintaan
                                        </label>

                                        <input
                                            type="text"
                                            id="edit-judul"
                                            class="form-control"
                                            minlength="5"
                                            maxlength="200"
                                            required
                                        >

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" for="edit-jenis">
                                            Jenis permintaan
                                        </label>

                                        <select
                                            id="edit-jenis"
                                            class="form-select"
                                            required
                                        >

                                            <option value="aplikasi_baru">
                                                Aplikasi baru
                                            </option>

                                            <option value="pengembangan_fitur">
                                                Pengembangan fitur
                                            </option>

                                            <option value="perbaikan_bug">
                                                Perbaikan bug
                                            </option>

                                        </select>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" for="edit-deskripsi">
                                            Deskripsi
                                        </label>

                                        <textarea
                                            id="edit-deskripsi"
                                            class="form-control"
                                            rows="5"
                                            minlength="10"
                                            required
                                        ></textarea>

                                    </div>

                                    <div class="mb-3">

                                        <label class="form-label" for="edit-target">
                                            Target tanggal
                                        </label>

                                        <input
                                            type="date"
                                            id="edit-target"
                                            class="form-control"
                                        >

                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button
                                        type="button"
                                        class="btn btn-light"
                                        data-bs-dismiss="modal"
                                    >
                                        Batal
                                    </button>

                                    <button
                                        type="submit"
                                        id="btn-simpan-edit"
                                        class="btn btn-dark"
                                    >
                                        Simpan perubahan
                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>
                </div>
            `;
        }

        // =====================================================
        // TAMPILKAN HTML DAN MUAT PREVIEW
        // =====================================================

        bersihkanObjectUrls();

        konten.innerHTML = html;

        muatPreviewLampiran(lampiran);
    }

    // =========================================================
    // UPLOAD LAMPIRAN
    // =========================================================

    async function uploadLampiranDetail(event) {

        event.preventDefault();

        if (!permintaanAktif) {
            return;
        }

        const inputFile = document.getElementById('file-lampiran');
        const tombol = document.getElementById('btn-upload-lampiran');
        const pesanLampiran = document.getElementById('pesan-lampiran');

        const files = inputFile.files;

        if (!files.length) {
            pesanLampiran.textContent = 'Pilih file terlebih dahulu.';
            pesanLampiran.classList.remove('d-none');
            return;
        }

        const formData = new FormData();

        Array.from(files).forEach(function (file) {
            formData.append('lampiran[]', file);
        });

        tombol.disabled = true;
        tombol.textContent = 'Mengunggah...';

        pesanLampiran.classList.add('d-none');

        try {

            await requestAPI(
                `${API_URL}/${permintaanAktif.id}/lampiran`,
                {
                    method: 'POST',
                    body: formData
                }
            );

            await muatDetail();

        } catch (error) {

            pesanLampiran.textContent = error.message;
            pesanLampiran.classList.remove('d-none');

            tombol.disabled = false;
            tombol.textContent = 'Unggah lampiran';
        }
    }

    // =========================================================
    // EDIT PERMINTAAN
    // =========================================================

    function bukaModalEdit() {

        if (!permintaanAktif || !bolehKelolaPengajuan) {
            return;
        }

        if (String(permintaanAktif.status).toLowerCase() !== 'diajukan') {
            alert('Permintaan tidak dapat diedit karena sudah diverifikasi atau diproses.');
            return;
        }

        document.getElementById('edit-judul').value =
            permintaanAktif.judul || '';

        document.getElementById('edit-jenis').value =
            permintaanAktif.jenis || '';

        document.getElementById('edit-deskripsi').value =
            permintaanAktif.deskripsi || '';

        const target = permintaanAktif.target_tanggal;

        document.getElementById('edit-target').value =
            target
                ? String(target).substring(0, 10)
                : '';

        const pesanEdit = document.getElementById(
            'pesan-edit-pengajuan'
        );

        pesanEdit.textContent = '';
        pesanEdit.classList.add('d-none');

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('modal-edit-pengajuan')
        ).show();
    }

    async function simpanEditPengajuan(event) {

        event.preventDefault();

        if (!permintaanAktif || !bolehKelolaPengajuan) {
            return;
        }

        if (String(permintaanAktif.status).toLowerCase() !== 'diajukan') {
            alert('Permintaan sudah tidak dapat diedit.');
            await muatDetail();
            return;
        }

        const tombol = document.getElementById('btn-simpan-edit');

        const pesanEdit = document.getElementById(
            'pesan-edit-pengajuan'
        );

        const payload = {
            judul: document.getElementById('edit-judul').value.trim(),

            jenis: document.getElementById('edit-jenis').value,

            deskripsi: document.getElementById('edit-deskripsi').value.trim(),

            target_tanggal: document.getElementById('edit-target').value
        };

        pesanEdit.textContent = '';
        pesanEdit.classList.add('d-none');

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        try {

            await requestAPI(`${API_URL}/${permintaanAktif.id}`, {
                method: 'PUT',
                body: JSON.stringify(payload)
            });

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById('modal-edit-pengajuan')
            ).hide();

            alert('Permintaan berhasil diperbarui.');

            await muatDetail();

        } catch (error) {

            pesanEdit.textContent = error.message;
            pesanEdit.classList.remove('d-none');

        } finally {

            tombol.disabled = false;
            tombol.textContent = 'Simpan perubahan';

        }
    }

    // =========================================================
    // HAPUS PERMINTAAN
    // =========================================================

    async function hapusPengajuan() {

        if (!permintaanAktif || !bolehKelolaPengajuan) {
            return;
        }

        if (String(permintaanAktif.status).toLowerCase() !== 'diajukan') {
            alert('Permintaan sudah tidak dapat dihapus.');
            await muatDetail();
            return;
        }

        const yakin = confirm(
            'Apakah kamu yakin ingin menghapus permintaan ini?\n\n' +
            'Seluruh data permintaan, riwayat status, dan lampirannya akan dihapus.\n\n' +
            'Tindakan ini tidak dapat dibatalkan.'
        );

        if (!yakin) {
            return;
        }

        const tombol = document.getElementById('btn-hapus-pengajuan');

        if (tombol) {
            tombol.disabled = true;
            tombol.textContent = 'Menghapus...';
        }

        try {

            await requestAPI(`${API_URL}/${permintaanAktif.id}`, {
                method: 'DELETE'
            });

            alert('Permintaan berhasil dihapus.');

            window.location.href = '/permintaan';

        } catch (error) {

            alert(error.message);

            if (tombol) {
                tombol.disabled = false;
                tombol.textContent = 'Hapus permintaan';
            }
        }
    }

    // =========================================================
    // UBAH STATUS / PENUGASAN
    // =========================================================

    async function ubahStatus(event) {

        event.preventDefault();

        if (!permintaanAktif) {
            return;
        }

        const statusBaru = document.getElementById('status-baru').value;
        const catatan = document.getElementById('catatan-status').value.trim();

        const developerId = document.getElementById('developer-id')?.value || '';
        const prioritas = document.getElementById('prioritas-baru')?.value || '';

        const tombol = document.getElementById('btn-ubah-status');
        const pesanStatus = document.getElementById('pesan-status');

        const statusSekarang = String(
            permintaanAktif.status || ''
        ).toLowerCase();

        function galat(teks) {
            pesanStatus.textContent = teks;
            pesanStatus.classList.remove('d-none');
        }

        if (!statusBaru) {
            return galat('Pilih status tujuan terlebih dahulu.');
        }

        const hanyaPenugasan = statusBaru === statusSekarang;

        const bisaUbahPenugasan =
            bolehPilihDeveloper &&
            STATUS_UBAH_PENUGASAN.includes(statusSekarang);

        if (hanyaPenugasan && !bisaUbahPenugasan) {
            return galat('Status tujuan sama dengan status saat ini.');
        }

        const persetujuan =
            bolehPilihDeveloper &&
            statusSekarang === 'diverifikasi' &&
            statusBaru === 'disetujui';

        if (persetujuan && gagalMemuatDeveloper) {
            return galat('Data developer belum berhasil dimuat.');
        }

        if (persetujuan && !developerId) {
            return galat('Silakan pilih developer terlebih dahulu.');
        }

        if (persetujuan && !prioritas) {
            return galat('Silakan pilih prioritas permintaan terlebih dahulu.');
        }

        if (hanyaPenugasan && !prioritas && !developerId) {
            return galat('Pilih prioritas atau developer yang ingin diubah.');
        }

        if (statusBaru === 'ditolak' && !catatan) {
            return galat('Isi catatan sebagai alasan penolakan.');
        }

        const payload = {};

        if (catatan) {
            payload.catatan = catatan;
        }

        if (!hanyaPenugasan) {
            payload.status = statusBaru;
        }

        if (persetujuan || hanyaPenugasan) {

            if (prioritas) {
                payload.prioritas = prioritas;
            }

            if (developerId) {
                payload.developer_id = Number(developerId);
            }
        }

        if (statusBaru === 'ditolak') {
            payload.alasan_penolakan = catatan;
        }

        const url = hanyaPenugasan
            ? `${API_URL}/${permintaanAktif.id}/penugasan`
            : `${API_URL}/${permintaanAktif.id}/status`;

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        pesanStatus.classList.add('d-none');

        try {

            await requestAPI(url, {
                method: 'PATCH',
                body: JSON.stringify(payload)
            });

            await muatDetail();

        } catch (error) {

            galat(error.message);

            tombol.disabled = false;
            tombol.textContent = 'Simpan perubahan status';
        }
    }

    // =========================================================
    // EVENT LISTENERS
    // =========================================================

    konten.addEventListener('submit', function (event) {

        if (event.target.id === 'form-lampiran') {
            uploadLampiranDetail(event);
        }

        if (event.target.id === 'form-status') {
            ubahStatus(event);
        }

        if (event.target.id === 'form-edit-pengajuan') {
            simpanEditPengajuan(event);
        }

    });

    konten.addEventListener('click', function (event) {

        if (event.target.closest('#btn-edit-pengajuan')) {
            bukaModalEdit();
        }

        if (event.target.closest('#btn-hapus-pengajuan')) {
            hapusPengajuan();
        }

    });

    // =========================================================
    // INISIALISASI HALAMAN
    // =========================================================

    muatDetail();

});
</script>

<?= $this->endSection() ?>
