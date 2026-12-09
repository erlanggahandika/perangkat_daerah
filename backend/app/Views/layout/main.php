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
    document.getElementById('keluar-woi')?.addEventListener('click', async function () {
        const tombol = this;
        const token = localStorage.getItem('access_token');

        tombol.disabled = true;
        tombol.textContent = 'Keluar...';

        try {
            if (token) {
                await fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`
                    }
                });
            }
        } catch (error) {
            console.error('Gagal menghubungi API logout:', error);
        } finally {
            localStorage.removeItem('access_token');
            localStorage.removeItem('user');

            window.location.href = '/login';
        }
    });
</script>
<?php endif ?>
</body>
</html>
