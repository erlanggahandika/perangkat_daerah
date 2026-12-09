<?= $this->extend('layout/main') ?>

<?= $this->section('isi') ?>

<div class="row g-3 align-items-end mb-4">
    <div class="col-md-8">
        <h1 class="judul">Daftar permintaan</h1>
        <div id="ringkas" class="label-kecil"></div>
    </div>

    <div class="col-md-4">
        <label for="filter-status" class="form-label">Status</label>
        <select id="filter-status" class="form-select">
            <option value="">Semua status</option>
            <option value="diajukan">Diajukan</option>
            <option value="diverifikasi">Diverifikasi</option>
            <option value="ditolak">Ditolak</option>
            <option value="disetujui">Disetujui</option>
            <option value="dikerjakan">Dikerjakan</option>
            <option value="selesai">Selesai</option>
        </select>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div id="info-pengguna" class="label-kecil"></div>

    <!-- Tombol tambah hanya untuk operator -->
    <button
        type="button"
        id="btn-tambah"
        class="btn btn-dark d-none"
        data-bs-toggle="modal"
        data-bs-target="#modal-tambah"
    >
        + Buat permintaan
    </button>
</div>

<div id="pesan" class="galat d-none mb-3" role="alert"></div>

<div class="table-responsive">
    <table class="table tabel">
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

        <tbody id="isi-tabel">
            <tr>
                <td colspan="7" class="text-center">Memuat data...</td>
            </tr>
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center">
    <button type="button" id="btn-sebelum" class="btn btn-garis">
        Sebelumnya
    </button>

    <span id="info-halaman" class="label-kecil"></span>

    <button type="button" id="btn-berikut" class="btn btn-garis">
        Berikutnya
    </button>
</div>


<!-- Modal tambah permintaan -->
<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Buat permintaan baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form id="form-tambah">
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="tambah-judul" class="form-label">Judul permintaan</label>
                        <input
                            type="text"
                            id="tambah-judul"
                            name="judul"
                            class="form-control"
                            minlength="5"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="tambah-jenis" class="form-label">Jenis permintaan</label>
                        <select id="tambah-jenis" name="jenis" class="form-select" required>
                            <option value="">Pilih jenis permintaan</option>
                            <option value="aplikasi_baru">Aplikasi baru</option>
                            <option value="pengembangan_fitur">Pengembangan fitur</option>
                            <option value="perbaikan_bug">Perbaikan bug</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tambah-deskripsi" class="form-label">Deskripsi</label>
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
                        <label for="tambah-target" class="form-label">Target tanggal</label>
                        <input
                            type="date"
                            id="tambah-target"
                            name="target_tanggal"
                            class="form-control"
                        >
                    </div>

                    <div id="pesan-tambah" class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" id="btn-simpan" class="btn btn-dark">
                        Simpan permintaan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>


<!-- Modal detail permintaan -->
<div class="modal fade" id="modal-detail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Detail permintaan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" id="konten-detail">
                <div class="text-center py-4">Memuat detail...</div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================================================
    // KONFIGURASI DAN STATE
    // =========================================================

    const API_URL = '/api/permintaan';

    const token = localStorage.getItem('access_token');

    let pengguna = {};

    try {
        pengguna = JSON.parse(localStorage.getItem('user')) || {};
    } catch (error) {
        pengguna = {};
    }

    let halaman = 1;
    let perHalaman = 10;
    let totalData = 0;

    let permintaanAktif = null;

    const peran = pengguna.peran || '';

    const bolehTambah = peran === 'operator';
    const bolehUbahStatus = ['admin', 'developer'].includes(peran);


    // =========================================================
    // ELEMEN HTML
    // =========================================================

    const tabel = document.getElementById('isi-tabel');
    const ringkas = document.getElementById('ringkas');
    const pesan = document.getElementById('pesan');

    const filterStatus = document.getElementById('filter-status');

    const tombolSebelum = document.getElementById('btn-sebelum');
    const tombolBerikut = document.getElementById('btn-berikut');

    const infoHalaman = document.getElementById('info-halaman');

    const tombolTambah = document.getElementById('btn-tambah');
    const formTambah = document.getElementById('form-tambah');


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


    // Tampilkan tombol tambah hanya untuk operator.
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


    // Mengirim request ke API dengan Bearer Token.
    async function requestAPI(url, options = {}) {

        const konfigurasi = {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Authorization': `Bearer ${token}`,
                ...(options.body ? { 'Content-Type': 'application/json' } : {}),
                ...(options.headers || {})
            }
        };

        const response = await fetch(url, konfigurasi);

        let hasil;

        try {
            hasil = await response.json();
        } catch (error) {
            throw new Error('Respons server tidak valid');
        }

        // Token tidak valid atau sudah kedaluwarsa.
        if (response.status === 401) {
            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.href = '/login';

            throw new Error('Sesi berakhir. Silakan login kembali.');
        }

        if (!response.ok || hasil.success !== true) {
            throw new Error(hasil.message || 'Terjadi kesalahan pada server');
        }

        return hasil;
    }


    // Menampilkan pesan error pada halaman.
    function tampilkanPesan(teks) {
        pesan.textContent = teks;
        pesan.classList.remove('d-none');
    }


    // Menyembunyikan pesan error.
    function sembunyikanPesan() {
        pesan.textContent = '';
        pesan.classList.add('d-none');
    }


    // Format tanggal agar lebih mudah dibaca.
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


    // =========================================================
    // GET /api/permintaan
    // Mengambil daftar permintaan.
    // =========================================================

    async function muatPermintaan() {

        sembunyikanPesan();

        tabel.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    Memuat data...
                </td>
            </tr>
        `;

        const parameter = new URLSearchParams({
            page: halaman,
            per_page: perHalaman
        });

        if (filterStatus.value) {
            parameter.set('status', filterStatus.value);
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

            ringkas.textContent = `${totalData} permintaan ditemukan`;

            infoHalaman.textContent =
                `Halaman ${halaman} dari ${totalHalaman}`;

            tombolSebelum.disabled = halaman <= 1;
            tombolBerikut.disabled = halaman >= totalHalaman;

        } catch (error) {

            tabel.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-danger py-4">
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

    function renderTabel(data) {

        if (!data.length) {
            tabel.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        Belum ada data permintaan.
                    </td>
                </tr>
            `;

            return;
        }

        tabel.innerHTML = data.map(function (item) {

            return `
                <tr>
                    <td>${escapeHTML(item.nomor)}</td>

                    <td>${escapeHTML(item.judul)}</td>

                    <td>${escapeHTML(item.perangkat_daerah)}</td>

                    <td>${escapeHTML(item.prioritas || '-')}</td>

                    <td>
                        <span class="badge text-bg-light border">
                            ${escapeHTML(item.status)}
                        </span>
                    </td>

                    <td>${formatTanggal(item.target_tanggal)}</td>

                    <td>
                        <button
                            type="button"
                            class="btn btn-sm btn-outline-dark btn-detail"
                            data-id="${Number(item.id)}"
                        >
                            Detail
                        </button>
                    </td>
                </tr>
            `;

        }).join('');
    }


    // =========================================================
    // GET /api/permintaan/{id}
    // Mengambil detail permintaan.
    // =========================================================

    async function lihatDetail(id) {

        const modalElement = document.getElementById('modal-detail');

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        const konten = document.getElementById('konten-detail');

        konten.innerHTML = `
            <div class="text-center py-4">
                Memuat detail permintaan...
            </div>
        `;

        modal.show();

        try {

            const hasil = await requestAPI(`${API_URL}/${id}`);

            permintaanAktif = hasil.data;

            renderDetail(permintaanAktif);

        } catch (error) {

            konten.innerHTML = `
                <div class="alert alert-danger">
                    ${escapeHTML(error.message)}
                </div>
            `;
        }
    }


    // =========================================================
    // RENDER DETAIL DAN RIWAYAT STATUS
    // =========================================================

    function renderDetail(data) {

        const konten = document.getElementById('konten-detail');

        const riwayat = data.riwayat_status || [];

        const pilihanStatus = [
            'diajukan',
            'diverifikasi',
            'ditolak',
            'disetujui',
            'dikerjakan',
            'selesai'
        ];

        let html = `
            <div class="mb-4">
                <div class="label-kecil mb-1">Nomor permintaan</div>
                <h5>${escapeHTML(data.nomor)}</h5>
            </div>

            <div class="mb-3">
                <div class="label-kecil mb-1">Judul</div>
                <div>${escapeHTML(data.judul)}</div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="label-kecil mb-1">Jenis</div>
                    <div>${escapeHTML(data.jenis)}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Status</div>
                    <div>${escapeHTML(data.status)}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Prioritas</div>
                    <div>${escapeHTML(data.prioritas || '-')}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Target tanggal</div>
                    <div>${formatTanggal(data.target_tanggal)}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Perangkat daerah</div>
                    <div>${escapeHTML(data.perangkat_daerah?.nama ?? '-')}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Pemohon</div>
                    <div>${escapeHTML(data.pemohon?.nama ?? '-')}</div>
                </div>

                <div class="col-md-6">
                    <div class="label-kecil mb-1">Developer</div>
                    <div>${escapeHTML(data.developer?.nama ?? '-')}</div>
                </div>
            </div>

            <hr>

            <div class="mb-4">
                <div class="label-kecil mb-1">Deskripsi</div>
                <div style="white-space: pre-wrap;">${escapeHTML(data.deskripsi)}</div>
            </div>
        `;


        // Alasan penolakan jika tersedia.
        if (data.alasan_penolakan) {
            html += `
                <div class="alert alert-warning">
                    <strong>Alasan penolakan:</strong><br>
                    ${escapeHTML(data.alasan_penolakan)}
                </div>
            `;
        }


        // Riwayat perubahan status.
        html += `
            <hr>

            <h6 class="mb-3">Riwayat status</h6>
        `;

        if (riwayat.length) {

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
                                        <td>${escapeHTML(item.status_dari || '-')}</td>
                                        <td>${escapeHTML(item.status_ke)}</td>
                                        <td>${escapeHTML(item.oleh || '-')}</td>
                                        <td>${escapeHTML(item.catatan || '-')}</td>
                                        <td>${item.waktu ? new Date(item.waktu.replace(' ', 'T') + '+00:00').toLocaleString('id-ID', {
                                            timeZone: 'Asia/Jakarta',
                                            day: '2-digit',
                                            month: 'long',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit',
                                            second: '2-digit'
                                        }) : '-'}</td>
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


        // Form perubahan status hanya untuk admin dan developer.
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

                    <button type="submit" id="btn-ubah-status" class="btn btn-dark">
                        Simpan perubahan status
                    </button>

                </form>
            `;
        }

        konten.innerHTML = html;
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

            const hasil = await requestAPI(
                `${API_URL}/${permintaanAktif.id}/status`,
                {
                    method: 'PATCH',
                    body: JSON.stringify({
                        status: statusBaru,
                        catatan: catatan
                    })
                }
            );

            permintaanAktif = hasil.data;

            renderDetail(permintaanAktif);

            await muatPermintaan();

        } catch (error) {

            pesanStatus.textContent = error.message;
            pesanStatus.classList.remove('d-none');

            tombol.disabled = false;
            tombol.textContent = 'Simpan perubahan status';
        }
    }


    // =========================================================
    // POST /api/permintaan
    // Membuat permintaan baru khusus operator.
    // =========================================================

    async function tambahPermintaan(event) {

        event.preventDefault();

        const tombol = document.getElementById('btn-simpan');

        const pesanTambah = document.getElementById('pesan-tambah');

        const data = {
            judul: document.getElementById('tambah-judul').value.trim(),
            jenis: document.getElementById('tambah-jenis').value,
            deskripsi: document.getElementById('tambah-deskripsi').value.trim(),
            target_tanggal: document.getElementById('tambah-target').value
        };

        tombol.disabled = true;
        tombol.textContent = 'Menyimpan...';

        pesanTambah.classList.add('d-none');

        try {

            await requestAPI(API_URL, {
                method: 'POST',
                body: JSON.stringify(data)
            });

            formTambah.reset();

            bootstrap.Modal
                .getOrCreateInstance(document.getElementById('modal-tambah'))
                .hide();

            halaman = 1;

            await muatPermintaan();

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

    // Filter status.
    filterStatus.addEventListener('change', function () {
        halaman = 1;
        muatPermintaan();
    });


    // Pagination sebelumnya.
    tombolSebelum.addEventListener('click', function () {
        if (halaman > 1) {
            halaman--;
            muatPermintaan();
        }
    });


    // Pagination berikutnya.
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


    // Klik tombol detail pada tabel.
    tabel.addEventListener('click', function (event) {

        const tombol = event.target.closest('.btn-detail');

        if (!tombol) {
            return;
        }

        lihatDetail(tombol.dataset.id);
    });


    // Submit form tambah permintaan.
    formTambah.addEventListener('submit', tambahPermintaan);


    // Submit form perubahan status.
    document.getElementById('konten-detail').addEventListener('submit', function (event) {

        if (event.target.id === 'form-status') {
            ubahStatus(event);
        }

    });


    // Bersihkan pesan saat modal tambah dibuka.
    document.getElementById('modal-tambah').addEventListener('show.bs.modal', function () {
        document.getElementById('pesan-tambah').classList.add('d-none');
    });


    // =========================================================
    // INISIALISASI HALAMAN
    // =========================================================

    muatPermintaan();

});
</script>

<?= $this->endSection() ?>