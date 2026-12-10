<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="<?= csrf_hash() ?>">

    <title>
        <?= esc($judul ?? 'Permintaan Aplikasi') ?> · Diskominfo
    </title>

    <!-- Bootstrap 5 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- CSS utama aplikasi -->
    <link rel="stylesheet" href="/assets/css/swiss.css">

    <style>
        /* =====================================================
           NAVBAR
        ===================================================== */

        .navbar-aplikasi {
            background: #fff;
            border-bottom: 1px solid var(--garis);
        }

        .navbar-aplikasi .container {
            min-height: 68px;
        }

        .navbar-merek {
            display: flex;
            align-items: center;
            gap: .65rem;
            color: var(--hitam);
            font-weight: 800;
            font-size: 1rem;
            text-decoration: none;
            white-space: nowrap;
        }

        .navbar-merek:hover {
            color: var(--hitam);
        }

        .navbar-merek .kotak {
            display: inline-block;
            width: 12px;
            height: 12px;
            background: var(--merah);
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .navbar-menu .nav-link {
            padding: .55rem .85rem;
            color: var(--abu);
            font-size: .82rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
            transition: .15s ease;
        }

        .navbar-menu .nav-link:hover {
            color: var(--hitam);
            background: #f5f5f5;
        }

        .navbar-menu .nav-link.active {
            color: var(--hitam);
            border-color: var(--hitam);
            background: #fff;
        }

        .navbar-kanan {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-pengguna {
            text-align: right;
            line-height: 1.4;
        }

        .navbar-pengguna strong {
            display: block;
            font-size: .8rem;
        }

        .navbar-pengguna span {
            font-size: .7rem;
            color: var(--abu);
            text-transform: capitalize;
        }

        @media (max-width: 767.98px) {

            .navbar-aplikasi .container {
                flex-wrap: wrap;
                padding-top: .8rem;
                padding-bottom: .8rem;
            }

            .navbar-menu {
                order: 3;
                width: 100%;
                overflow-x: auto;
                padding-top: .7rem;
                border-top: 1px solid var(--garis);
            }

            .navbar-menu .nav-link {
                white-space: nowrap;
            }

            .navbar-kanan {
                margin-left: auto;
            }

            .navbar-pengguna {
                display: none;
            }
        }
    </style>
</head>

<body data-halaman="<?= esc($halaman ?? '', 'attr') ?>">

    <!-- =====================================================
         NAVBAR
    ====================================================== -->

    <header class="navbar-aplikasi">

        <div class="container d-flex justify-content-between align-items-center gap-3">

            <!-- Merek -->
            <a href="/permintaan" class="navbar-merek">
                <span class="kotak"></span>
                Diskominfo
            </a>

            <?php if (($halaman ?? '') !== 'login'): ?>

                <!-- Menu navigasi -->
                <nav class="navbar-menu" aria-label="Navigasi utama">

                    <a
                        href="/permintaan"
                        id="nav-permintaan"
                        class="nav-link"
                    >
                        Permintaan
                    </a>

                    <!-- Khusus admin -->
                    <a
                        href="/users"
                        id="nav-kelola-user"
                        class="nav-link d-none"
                    >
                        Kelola User
                    </a>

                </nav>

                <!-- Informasi pengguna dan logout -->
                <div class="navbar-kanan">

                    <div class="navbar-pengguna">
                        <strong id="nama-user">Pengguna</strong>
                        <span id="peran-user"></span>
                    </div>

                    <button
                        type="button"
                        id="keluar-woi"
                        class="btn btn-garis"
                    >
                        Keluar
                    </button>

                </div>

            <?php endif ?>

        </div>

    </header>


    <!-- =====================================================
         KONTEN HALAMAN
    ====================================================== -->

    <main class="container py-4 py-md-5">

        <?= $this->renderSection('isi') ?>

    </main>


    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script src="/assets/vendor/jquery.min.js"></script>

    <script src="/assets/js/app.js"></script>


    <?php if (($halaman ?? '') !== 'login'): ?>

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            // =================================================
            // INFORMASI PENGGUNA
            // =================================================

            let pengguna = {};

            try {
                pengguna = JSON.parse(
                    localStorage.getItem('user')
                ) || {};
            } catch (error) {
                pengguna = {};
            }

            const peran = String(
                pengguna.peran || pengguna.role || ''
            ).trim().toLowerCase();

            const namaPengguna =
                pengguna.nama ||
                pengguna.username ||
                'Pengguna';

            const namaUser = document.getElementById('nama-user');
            const peranUser = document.getElementById('peran-user');

            const navPermintaan = document.getElementById('nav-permintaan');
            const navKelolaUser = document.getElementById('nav-kelola-user');

            // Tampilkan informasi pengguna.
            if (namaUser) {
                namaUser.textContent = namaPengguna;
            }

            if (peranUser) {
                peranUser.textContent = peran;
            }


            // =================================================
            // PENGATURAN NAVBAR BERDASARKAN ROLE
            // =================================================

            // Menu permintaan tersedia untuk pengguna yang login.
            if (navPermintaan) {
                navPermintaan.classList.remove('d-none');
            }

            // Menu Kelola User hanya untuk admin.
            if (peran === 'admin' && navKelolaUser) {
                navKelolaUser.classList.remove('d-none');
            }


            // =================================================
            // PENANDA MENU AKTIF
            // =================================================

            const path = window.location.pathname;

            if (navPermintaan && (
                path === '/permintaan' ||
                path.startsWith('/permintaan/')
            )) {
                navPermintaan.classList.add('active');
                navPermintaan.setAttribute('aria-current', 'page');
            }

            if (navKelolaUser && (
                path === '/users' ||
                path.startsWith('/users/')
            )) {
                navKelolaUser.classList.add('active');
                navKelolaUser.setAttribute('aria-current', 'page');
            }


            // =================================================
            // LOGOUT
            // =================================================

            const tombol = document.getElementById('keluar-woi');

            if (!tombol) {
                return;
            }

            tombol.addEventListener('click', async function () {

                const token = localStorage.getItem('access_token');

                tombol.disabled = true;
                tombol.textContent = 'Keluar...';

                try {

                    if (token) {

                        const response = await fetch('/api/logout', {
                            method: 'POST',

                            headers: {
                                'Accept': 'application/json',
                                'Authorization': 'Bearer ' + token
                            }
                        });

                        if (!response.ok) {
                            console.error(
                                'Logout API gagal:',
                                response.status
                            );
                        }
                    }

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