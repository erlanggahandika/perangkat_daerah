```php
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

    const peran = pengguna.peran || '';

    const bolehUbahStatus = ['admin', 'developer'].includes(peran);
    const bolehPilihDeveloper = peran === 'admin';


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


    // =========================================================
    // REQUEST API
    // =========================================================

     async function requestAPI(url, options = {}) {
    const token = localStorage.getItem('access_token');

    const response = await fetch(url, {
        ...options,
        headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json',
            ...(options.headers || {})
        }
    });

    const hasil = await response.json();

    if (!response.ok || (hasil.success !== true && hasil.status !== true)) {
        throw new Error(hasil.message || 'Permintaan gagal');
    }

    return hasil;
}


    // =========================================================
    // GET /api/developer
    // Mengambil daftar developer aktif.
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
                    'Authorization': `Bearer ${token}`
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
    // GET /api/permintaan/{id}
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

            // Ambil developer aktif khusus admin.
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

        const pilihanStatus = [
            'diajukan',
            'diverifikasi',
            'ditolak',
            'disetujui',
            'dikerjakan',
            'selesai'
        ];

        let html = `

            <!-- INFORMASI UTAMA -->

            <div class="mb-4">

                <div class="label-kecil mb-1">
                    Nomor permintaan
                </div>

                <h4>${escapeHTML(data.nomor)}</h4>

            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-8">
                    <div class="label-kecil mb-1">
                        Judul permintaan
                    </div>

                    <div class="fw-semibold">
                        ${escapeHTML(data.judul)}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="label-kecil mb-1">
                        Status
                    </div>

                    <span class="badge text-bg-light border">
                        ${escapeHTML(data.status)}
                    </span>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Jenis permintaan
                    </div>

                    <div>
                        ${escapeHTML(data.jenis)}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Prioritas
                    </div>

                    <div>
                        ${escapeHTML(data.prioritas || '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Perangkat daerah
                    </div>

                    <div>
                        ${escapeHTML(data.perangkat_daerah?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Pemohon
                    </div>

                    <div>
                        ${escapeHTML(data.pemohon?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Developer
                    </div>

                    <div>
                        ${escapeHTML(data.developer?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">
                        Target tanggal
                    </div>

                    <div>
                        ${formatTanggal(data.target_tanggal)}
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


        // Form upload lampiran.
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
                                            ${escapeHTML(item.waktu || '-')}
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

                            ${pilihanStatus.map(function (status) {

                                return `
                                    <option value="${status}">
                                        ${status}
                                    </option>
                                `;

                            }).join('')}

                        </select>

                    </div>

                    ${bolehPilihDeveloper ? `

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
                                            ${Number(data.developer?.id) === Number(developer.id) ? 'selected' : ''}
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

                    ` : ''}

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

                    </div>

                    <div
                        id="pesan-status"
                        class="alert alert-danger d-none"
                    ></div>

                    <button
                        type="submit"
                        id="btn-ubah-status"
                        class="btn btn-dark"
                        ${bolehPilihDeveloper && gagalMemuatDeveloper ? 'disabled' : ''}
                    >
                        Simpan perubahan status
                    </button>

                </form>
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
    // POST /api/permintaan/{id}/lampiran
    // Upload lampiran.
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
    // PATCH /api/permintaan/{id}/status
    // Mengubah status dan mengirim developer_id.
    // =========================================================

    async function ubahStatus(event) {

        event.preventDefault();

        if (!permintaanAktif) {
            return;
        }

        const statusBaru = document.getElementById('status-baru').value;
        const catatan = document.getElementById('catatan-status').value;

        const developerElement = document.getElementById('developer-id');

        const developerId = developerElement
            ? developerElement.value
            : null;

        const tombol = document.getElementById('btn-ubah-status');
        const pesanStatus = document.getElementById('pesan-status');

        if (!statusBaru) {
            pesanStatus.textContent = 'Pilih status tujuan terlebih dahulu.';
            pesanStatus.classList.remove('d-none');
            return;
        }

        if (bolehPilihDeveloper && gagalMemuatDeveloper) {
            pesanStatus.textContent = 'Data developer belum berhasil dimuat.';
            pesanStatus.classList.remove('d-none');
            return;
        }

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        pesanStatus.classList.add('d-none');

        try {

            await requestAPI(
                `${API_URL}/${permintaanAktif.id}/status`,
                {
                    method: 'PATCH',
                    body: JSON.stringify({
                        status: statusBaru,
                        catatan: catatan,
                        developer_id: developerId || null
                    })
                }
            );

            await muatDetail();

        } catch (error) {

            pesanStatus.textContent = error.message;
            pesanStatus.classList.remove('d-none');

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

    });


    // =========================================================
    // INISIALISASI HALAMAN
    // =========================================================

    muatDetail();

});
</script>

<?= $this->endSection() ?>
```