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
<div id="pesan" class="galat d-none" role="alert"></div>
<div class="table-responsive">
    <table class="table tabel">
        <thead>
            <tr><th>Nomor</th><th>Judul</th><th>Perangkat daerah</th><th>Prioritas</th><th>Status</th><th>Target</th></tr>
        </thead>
        <tbody id="isi-tabel"></tbody>
    </table>
</div>
<div class="d-flex justify-content-between align-items-center">
    <button type="button" id="btn-sebelum" class="btn btn-garis">Sebelumnya</button>
    <span id="info-halaman" class="label-kecil"></span>
    <button type="button" id="btn-berikut" class="btn btn-garis">Berikutnya</button>
</div>
<?= $this->endSection() ?>
