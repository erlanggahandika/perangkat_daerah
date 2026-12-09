<?= $this->extend('layout/main') ?>
<?= $this->section('isi') ?>
<a href="/permintaan" class="tautan">&larr; Kembali ke daftar</a>
<div id="pesan" class="galat d-none mt-4" role="alert"></div>
<div id="memuat" class="label-kecil mt-4">Memuat…</div>
<article id="detail" class="d-none mt-4" data-id="<?= esc($id, 'attr') ?>">
    <div id="d-nomor" class="label-kecil"></div>
    <h1 id="d-judul" class="judul mb-4"></h1>
    <div class="row g-4 g-lg-5">
        <div class="col-lg-7">
            <section class="garis-atas">
                <h2 class="label-kecil">Kebutuhan</h2>
                <p id="d-deskripsi" class="teks-bebas"></p>
                <div id="blok-alasan" class="d-none"><h2 class="label-kecil">Alasan penolakan</h2><p id="d-alasan" class="teks-bebas"></p></div>
            </section>
            <section class="garis-atas mt-4">
                <h2 class="label-kecil">Riwayat status</h2>
                <ol id="d-riwayat" class="riwayat"></ol>
            </section>
        </div>
        <div class="col-lg-5">
            <dl id="d-info" class="garis-atas info"></dl>
        </div>
    </div>
</article>
<?= $this->endSection() ?>
