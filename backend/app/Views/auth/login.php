<?= $this->extend('layout/main') ?>

<?= $this->section('isi') ?>

<style>
    .login-page {
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding: 64px 0;
    }

    .login-title {
        font-size: clamp(3rem, 6vw, 5.5rem);
        font-weight: 800;
        letter-spacing: -0.075em;
        line-height: 0.98;
        color: #171717;
    }

    .login-description {
        margin-top: 28px;
        color: #737373;
        font-size: 14px;
        letter-spacing: 0.01em;
    }

    .login-form {
        border-top: 2px solid #171717;
        padding-top: 24px;
    }

    .login-label {
        display: block;
        margin-bottom: 10px;
        color: #404040;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .login-input {
        width: 100%;
        height: 52px;
        padding: 0 15px;
        border: 1px solid #d4d4d4;
        border-radius: 0;
        background: #fff;
        color: #171717;
        font-size: 14px;
        box-shadow: none;
        transition: border-color .2s, background .2s;
    }

    .login-input:focus {
        border-color: #171717;
        background: #fafafa;
        outline: none;
        box-shadow: 0 0 0 2px rgba(23, 23, 23, .08);
    }

    .login-input::placeholder {
        color: #a3a3a3;
    }

    .login-button {
        width: 100%;
        height: 54px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 18px;
        border: 1px solid #171717;
        border-radius: 0;
        background: #171717;
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.04em;
        transition: background .2s, color .2s;
    }

    .login-button:hover {
        background: #404040;
    }

    .login-button:disabled {
        opacity: .65;
        cursor: not-allowed;
    }

    .login-button .arrow {
        font-size: 20px;
        font-weight: 400;
    }

    .login-error {
        padding: 12px 14px;
        border-left: 3px solid #dc2626;
        background: #fef2f2;
        color: #991b1b;
        font-size: 13px;
    }

    .login-meta {
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #e5e5e5;
        color: #a3a3a3;
        font-size: 11px;
        letter-spacing: .04em;
    }

    @media (max-width: 991px) {
        .login-page {
            min-height: auto;
            padding: 48px 0;
        }

        .login-title {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container login-page">
    <div class="row g-5 g-lg-5 align-items-center w-100">

        <!-- Bagian Identitas -->
        <div class="col-lg-7">
            <div class="mb-4">
                <span class="label-kecil">DISKOMINFO · LAMPUNG UTARA</span>
            </div>

            <h1 class="login-title">
                Permintaan<br>
                pengembangan<br>
                aplikasi.
            </h1>

            <p class="login-description">
                Sistem pengelolaan permintaan pengembangan aplikasi
                dan layanan digital perangkat daerah Kabupaten Lampung Utara.
            </p>
        </div>

        <!-- Form Login -->
        <div class="col-lg-5">
            <form id="form-login" class="login-form" novalidate>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h5 fw-bold mb-0">Masuk</h2>
                    <span class="label-kecil">01 / AUTH</span>
                </div>

                <div
                    id="pesan"
                    class="login-error mb-4 d-none"
                    role="alert"
                ></div>

                <div class="mb-4">
                    <label for="username" class="login-label">
                        Username atau email
                    </label>

                    <input
                        type="text"
                        class="login-input"
                        id="username"
                        name="username"
                        maxlength="150"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <div class="mb-4">
                    <label for="password" class="login-label">
                        Password
                    </label>

                    <input
                        type="password"
                        class="login-input"
                        id="password"
                        name="password"
                        maxlength="255"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <div class="invalid-feedback"></div>
                </div>

                <button
                    type="submit"
                    id="tombol-login"
                    class="login-button"
                >
                    <span id="teks-tombol">Masuk ke sistem</span>
                    <span class="arrow">&rarr;</span>
                </button>

                <div class="login-meta d-flex justify-content-between">
                    <span>SISTEM INFORMASI</span>
                    <span>&copy; <?= date('Y') ?> DISKOMINFO</span>
                </div>

            </form>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Mengambil elemen form login.
    const form = document.getElementById('form-login');

    // Mengambil elemen untuk menampilkan pesan kesalahan.
    const pesan = document.getElementById('pesan');

    // Mengambil tombol login.
    const tombol = document.getElementById('tombol-login');

    // Mengambil teks di dalam tombol login.
    const teksTombol = document.getElementById('teks-tombol');

    // Mengambil input username.
    const username = document.getElementById('username');

    // Mengambil input password.
    const password = document.getElementById('password');

    // Menampilkan pesan kesalahan kepada pengguna.
    function tampilkanPesan(teks) {
        pesan.textContent = teks;
        pesan.classList.remove('d-none');
    }

    // Menyembunyikan pesan kesalahan.
    function sembunyikanPesan() {
        pesan.textContent = '';
        pesan.classList.add('d-none');
    }

    // Mengatur kondisi tombol selama proses login.
    function aturLoading(loading) {
        tombol.disabled = loading;
        teksTombol.textContent = loading
            ? 'Memproses...'
            : 'Masuk ke sistem';
    }

    // Menangani pengiriman form login.
    form.addEventListener('submit', async (event) => {

        // Mencegah form melakukan reload halaman.
        event.preventDefault();

        // Menghapus pesan kesalahan sebelumnya.
        sembunyikanPesan();

        // Menghapus status validasi input sebelumnya.
        username.classList.remove('is-invalid');
        password.classList.remove('is-invalid');

        // Memeriksa apakah username dan password sudah diisi.
        if (!username.value.trim() || !password.value) {

            // Menandai username jika masih kosong.
            if (!username.value.trim()) {
                username.classList.add('is-invalid');
            }

            // Menandai password jika masih kosong.
            if (!password.value) {
                password.classList.add('is-invalid');
            }

            // Menampilkan pesan validasi.
            tampilkanPesan('Username dan password wajib diisi.');

            // Menghentikan proses login.
            return;
        }

        // Mengaktifkan indikator loading.
        aturLoading(true);

        try {
            // Mengirim permintaan login ke API.
            const response = await fetch('/api/login', {
                // Menentukan metode HTTP yang digunakan.
                method: 'POST',

                // Menentukan format data yang dikirim dan diterima.
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },

                // Mengubah data username dan password menjadi JSON.
                body: JSON.stringify({
                    username: username.value.trim(),
                    password: password.value
                })
            });

            // Mengambil respons API dan mengubahnya menjadi objek JavaScript.
            const hasil = await response.json();

            // Memeriksa status HTTP dan status keberhasilan dari API.
            if (!response.ok || hasil.status !== true) {
                throw new Error(
                    hasil.message || 'Username atau password salah.'
                );
            }

            // Mengambil objek data dari respons API.
            const data = hasil.data;

            // Mengambil token autentikasi dari respons API.
            const token = data.token;

            // Mengambil informasi pengguna dari respons API.
            const user = data.user;

            // Memastikan token tersedia sebelum melanjutkan.
            if (!token) {
                throw new Error('Token autentikasi tidak ditemukan.');
            }

            // Menyimpan token autentikasi di localStorage.
            localStorage.setItem('access_token', token);

            // Menyimpan informasi pengguna di localStorage.
            localStorage.setItem('user', JSON.stringify(user));

            // Mengarahkan pengguna ke halaman permintaan.
            window.location.href = '/permintaan';

        } catch (error) {

            // Menampilkan pesan kesalahan jika login gagal.
            tampilkanPesan(
                error.message || 'Terjadi kesalahan saat menghubungi server.'
            );

            // Mengaktifkan kembali tombol login.
            aturLoading(false);
        }
    });
});
</script>

<?= $this->endSection() ?>