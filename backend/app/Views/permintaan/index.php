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


<!-- =========================================================
     MODAL TAMBAH PERMINTAAN
========================================================= -->

<div class="modal fade" id="modal-tambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Buat permintaan baru</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <form id="form-tambah">
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="tambah-judul" class="form-label">
                            Judul permintaan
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
                    </div>

                    <div class="mb-3">
                        <label for="tambah-jenis" class="form-label">
                            Jenis permintaan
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
                            Deskripsi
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
                            Target tanggal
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
                            Lampiran dokumen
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
                    </div>

                    <div id="pesan-tambah" class="alert alert-danger d-none"></div>

                </div>

                <div class="modal-footer">
                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Batal
                    </button>

                    <button
                        type="submit"
                        id="btn-simpan"
                        class="btn btn-dark"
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

    const peran = pengguna.peran || '';
    const bolehTambah = peran === 'operator';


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
                        <a
                            href="/permintaan/${encodeURIComponent(item.id)}"
                            class="btn btn-sm btn-outline-dark"
                        >
                            Detail
                        </a>
                    </td>
                </tr>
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

        const inputLampiran = document.getElementById('tambah-lampiran');
        const files = inputLampiran.files;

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

            // 4. Tutup modal.
            bootstrap.Modal
                .getOrCreateInstance(document.getElementById('modal-tambah'))
                .hide();

            // 5. Muat ulang daftar.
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

    filterStatus.addEventListener('change', function () {
        halaman = 1;
        muatPermintaan();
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


    formTambah.addEventListener('submit', tambahPermintaan);


    document.getElementById('modal-tambah').addEventListener('show.bs.modal', function () {
        document.getElementById('pesan-tambah').classList.add('d-none');
    });


    // =========================================================
    // INISIALISASI
    // =========================================================

    muatPermintaan();

});
</script>

<?= $this->endSection() ?>