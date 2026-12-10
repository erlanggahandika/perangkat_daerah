<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($judul ?? 'Permintaan Aplikasi') ?> · Diskominfo</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/swiss.css">
    <!-- Bootstrap 5 CSS -->
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet"
>
</head>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<body data-halaman="<?= esc($halaman, 'attr') ?>">
    <header class="kepala">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <div class="merek"><span class="kotak"></span>Diskominfo</div>
            <?php if ($halaman !== 'login'): ?>
            <div class="d-flex align-items-center gap-3 text-end">
                <div class="small"><strong id="nama-user"></strong><div id="peran-user" class="label-kecil"></div></div>
                <button type="button" id="keluar-woi" class="btn btn-garis">Keluar</button>
            </div>
            <?php endif ?>
        </div>
    </header>
    <main class="container py-4 py-md-5">
        <?= $this->renderSection('isi') ?>
    </main>
    <script src="/assets/vendor/jquery.min.js"></script>
    <script src="/assets/js/app.js"></script>
<?php if (($halaman ?? '') !== 'login'): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tombol = document.getElementById('keluar-woi');

    if (!tombol) {
        console.error('Tombol logout tidak ditemukan!');
        return;
    }

    tombol.addEventListener('click', async function () {
        const token = localStorage.getItem('access_token');

        console.log('Tombol logout diklik');
        console.log('Token tersedia:', !!token);

        tombol.disabled = true;
        tombol.textContent = 'Keluar...';

        try {
            const response = await fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            const hasil = await response.json();

            console.log('Respons logout:', response.status, hasil);

        } catch (error) {
            console.error('Logout API gagal:', error);

        } finally {
            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.replace('/login');
        }
    });
});

</script>
<?php endif ?>
</body>
</html>
