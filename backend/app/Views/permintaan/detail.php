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

    // ID dikirim dari controller web.
    const PERMINTAAN_ID = <?= json_encode($id) ?>;

    const token = localStorage.getItem('access_token');

    let pengguna = {};

    try {
        pengguna = JSON.parse(localStorage.getItem('user')) || {};
    } catch (error) {
        pengguna = {};
    }

    let permintaanAktif = null;

    const peran = pengguna.peran || '';

    const bolehUbahStatus = ['admin', 'developer'].includes(peran);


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

    // Menghindari HTML injection.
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

        if (!response.ok || hasil.success !== true) {
            throw new Error(
                `HTTP ${response.status} - ${hasil.message || 'Terjadi kesalahan pada server'}`
            );
        }

        return hasil;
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


    // =========================================================
    // GET /api/permintaan/{id}
    // Mengambil detail permintaan.
    // =========================================================

    async function muatDetail() {

        sembunyikanPesan();

        konten.innerHTML = `
            <div class="text-center py-5">
                Memuat detail permintaan...
            </div>
        `;

        try {

            const hasil = await requestAPI(`${API_URL}/${PERMINTAAN_ID}`);

            permintaanAktif = hasil.data;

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
                        ${escapeHTML(data.perangkat_daerah?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Pemohon</div>
                    <div>
                        ${escapeHTML(data.pemohon?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Developer</div>
                    <div>
                        ${escapeHTML(data.developer?.nama ?? '-')}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Target tanggal</div>
                    <div>${formatTanggal(data.target_tanggal)}</div>
                </div>

            </div>

            <hr>

            <!-- DESKRIPSI -->

            <div class="mb-4">
                <h6 class="mb-2">Deskripsi</h6>

                <div style="white-space: pre-wrap;">${escapeHTML(data.deskripsi)}</div>
            </div>
        `;


        // =====================================================
        // ALASAN PENOLAKAN
        // =====================================================

        if (data.alasan_penolakan) {

            html += `
                <div class="alert alert-warning">
                    <strong>Alasan penolakan:</strong><br>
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
                <h6 class="mb-3">Lampiran dokumen</h6>
        `;

        if (lampiran.length > 0) {

            html += `
                <div class="list-group mb-3">

                    ${lampiran.map(function (file) {

                        return `
                            <div class="list-group-item d-flex justify-content-between align-items-center">

                                <div>
                                    <div class="fw-semibold">
                                        ${escapeHTML(file.nama_file)}
                                    </div>

                                    <small class="text-muted">
                                        Tahap: ${escapeHTML(file.tahap || '-')}
                                        &bull;
                                        ${escapeHTML(file.tipe || '-')}
                                    </small>
                                </div>

                                <small class="text-muted">
                                    ${file.ukuran
                                        ? (Number(file.ukuran) / 1024).toFixed(1) + ' KB'
                                        : '-'
                                    }
                                </small>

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

                    <div class="mb-3">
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

                    <div id="pesan-lampiran" class="alert alert-danger d-none"></div>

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

            <h6 class="mb-3">Riwayat status</h6>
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

                <h6 class="mb-3">Ubah status permintaan</h6>

                <form id="form-status">

                    <div class="mb-3">
                        <label for="status-baru" class="form-label">
                            Status tujuan
                        </label>

                        <select id="status-baru" class="form-select" required>

                            <option value="">Pilih status</option>

                            ${pilihanStatus.map(function (status) {

                                return `
                                    <option value="${status}">
                                        ${status}
                                    </option>
                                `;

                            }).join('')}

                        </select>
                    </div>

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

                    <div id="pesan-status" class="alert alert-danger d-none"></div>

                    <button
                        type="submit"
                        id="btn-ubah-status"
                        class="btn btn-dark"
                    >
                        Simpan perubahan status
                    </button>

                </form>
            `;
        }

        konten.innerHTML = html;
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

            // Ambil ulang detail agar lampiran terbaru tampil.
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
    // Mengubah status permintaan.
    // =========================================================

    async function ubahStatus(event) {

        event.preventDefault();

        if (!permintaanAktif) {
            return;
        }

        const statusBaru = document.getElementById('status-baru').value;
        const catatan = document.getElementById('catatan-status').value;

        const tombol = document.getElementById('btn-ubah-status');
        const pesanStatus = document.getElementById('pesan-status');

        if (!statusBaru) {
            pesanStatus.textContent = 'Pilih status tujuan terlebih dahulu.';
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
                        catatan: catatan
                    })
                }
            );

            // Muat ulang detail untuk menampilkan status dan riwayat terbaru.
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

    // Event delegation karena form dibuat secara dinamis.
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