
<?php
require_once __DIR__ . '/config/koneksi.php';

$daftarJurusan = [
    'TAB'  => 'Teknik Alat Berat',
    'TKR'  => 'Teknik Kendaraan Ringan',
    'TBKR' => 'Teknik Bodi Kendaraan Ringan',
    'TSM'  => 'Teknik Sepeda Motor',
    'TPM'  => 'Teknik Pemesinan',
    'TPL'  => 'Teknik Pengelasan',
    'TKJ'  => 'Teknik Komputer dan Jaringan',
    'RPL'  => 'Rekayasa Perangkat Lunak',
    'DKV'  => 'Desain Komunikasi Visual'
];

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$jurusanTerpilih = strtoupper(trim($_GET['jurusan'] ?? ''));

if (!array_key_exists($jurusanTerpilih, $daftarJurusan)) {
    $jurusanTerpilih = '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Formulir Pendaftaran | PPDB SMK PGRI 2 Ponorogo</title>

    <meta name="description" content="Formulir pendaftaran peserta didik baru SMK PGRI 2 Ponorogo.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #102b50;
            --primary-light: #205b91;
            --accent: #ffc857;
            --background: #f5f7fb;
            --text: #243247;
            --muted: #718096;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
            background: var(--background);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR - DISESUAIKAN DENGAN INDEX.PHP */
        .navbar {
            background: rgba(16, 43, 80, .97);
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: white !important;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: .3px;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            object-fit: contain;
            flex: 0 0 43px;
        }

        .brand-text small {
            display: block;
            font-size: 10px;
            font-weight: 500;
            color: #c5d6e9;
            margin-top: 3px;
        }

        .navbar .nav-link {
            color: #dce9f8;
            font-size: 13px;
            font-weight: 600;
            margin-left: 15px;
            transition: .3s;
        }

        .navbar .nav-link:hover {
            color: var(--accent);
        }

        .navbar .btn-nav {
            background: var(--accent);
            color: var(--primary);
            border-radius: 8px;
            padding: 10px 18px;
            font-weight: 800;
            font-size: 12px;
            margin-left: 18px;
            transition: .3s;
            display: inline-block;
        }

        .navbar .btn-nav:hover {
            background: #ffb928;
            transform: translateY(-2px);
            color: var(--primary);
        }

        /* HEADER */
        .page-header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #102b50 0%, #174675 55%, #2874a8 100%);
            color: white;
            padding: 65px 0 100px;
        }

        .page-header::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -80px;
            top: -120px;
            box-shadow:
                0 0 0 40px rgba(255,255,255,.025),
                0 0 0 80px rgba(255,255,255,.02);
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .header-label {
            display: inline-block;
            color: var(--accent);
            border: 1px solid rgba(255,200,87,.5);
            background: rgba(255,200,87,.1);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 18px;
        }

        .page-header h1 {
            font-size: clamp(28px, 4vw, 40px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .page-header p {
            color: #d4e2f1;
            margin-bottom: 0;
            font-size: 13px;
            line-height: 1.8;
            max-width: 650px;
        }

        /* FORM */
        .form-wrapper {
            position: relative;
            z-index: 3;
            margin-top: -48px;
            padding-bottom: 70px;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(16,43,80,.08);
            overflow: hidden;
        }

        .form-card-header {
            background: white;
            padding: 28px 32px;
            border-bottom: 1px solid #edf0f5;
        }

        .form-card-header h2 {
            font-size: 19px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 7px;
        }

        .form-card-header p {
            font-size: 12px;
            color: var(--muted);
            margin: 0;
        }

        .form-card-body {
            padding: 32px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 11px;
            font-size: 14px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 22px;
        }

        .section-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #fff4d9;
            color: #9a6700;
            font-size: 12px;
            font-weight: 800;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #34445c;
            margin-bottom: 8px;
        }

        .required {
            color: #dc3545;
        }

        .form-control,
        .form-select {
            border: 1px solid #dfe5ed;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            color: var(--text);
            min-height: 46px;
        }

        textarea.form-control {
            min-height: 105px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px rgba(32,91,145,.10);
        }

        .form-text {
            font-size: 11px;
            color: var(--muted);
            margin-top: 7px;
        }

        .section-divider {
            border: 0;
            border-top: 1px solid #edf0f5;
            margin: 32px 0;
        }

        .info-box {
            background: #f7f9fc;
            border: 1px solid #e8edf4;
            border-radius: 10px;
            padding: 17px;
            font-size: 12px;
            color: #58677c;
            line-height: 1.9;
        }

        .info-box strong {
            color: var(--primary);
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: var(--primary);
            color: white;
            border: none;
            padding: 13px 24px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-primary-custom:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dfe5ed;
            color: #58677c;
            background: white;
            padding: 13px 22px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-outline-custom:hover {
            background: #f4f6fa;
            color: var(--primary);
        }

        /* MODAL */
        .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-header {
            background: var(--primary);
            color: white;
            padding: 20px 24px;
            border: none;
        }

        .modal-title {
            font-size: 16px;
            font-weight: 800;
        }

        .modal-body {
            padding: 24px;
        }

        .summary-table {
            width: 100%;
            font-size: 12px;
        }

        .summary-table td {
            padding: 10px 5px;
            border-bottom: 1px solid #edf0f5;
            vertical-align: top;
        }

        .summary-table td:first-child {
            width: 38%;
            color: var(--muted);
            font-weight: 600;
        }

        .summary-table td:last-child {
            color: var(--primary);
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        /* FOOTER */
        footer {
            background: #091c34;
            color: #d4e2f1;
            padding: 30px 0;
            font-size: 11px;
            line-height: 1.9;
        }

        footer strong {
            color: white;
        }

        /* RESPONSIVE */
        @media(max-width: 991px) {
            .navbar .nav-link {
                margin: 7px 0;
            }

            .navbar .btn-nav {
                display: inline-block;
                margin: 10px 0 5px;
            }
        }

        @media(max-width: 768px) {
            .page-header {
                padding: 50px 0 85px;
            }

            .form-card-header,
            .form-card-body {
                padding: 23px 20px;
            }
        }

        @media(max-width: 576px) {
            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch !important;
            }

            .form-actions a,
            .form-actions button {
                width: 100%;
                text-align: center;
            }

            .page-header h1 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>


<!-- NAVBAR SAMA DENGAN INDEX.PHP -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="index.php">
            <img class="brand-icon" src="logo-smk.png" alt="Logo SMK PGRI 2 Ponorogo">

            <div class="brand-text">
                SMK PGRI 2 PONOROGO
                <small>PENERIMAAN PESERTA DIDIK BARU</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu"
                aria-controls="navbarMenu"
                aria-expanded="false"
                aria-label="Buka navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="index.php#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#informasi">Informasi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#statistik-jurusan">Statistik</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#data-pendaftar">Data Pendaftar</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#jurusan">Jurusan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="index.php#alur">Alur Pendaftaran</a>
                </li>

                <li class="nav-item">
                    <a class="btn-nav" href="formulir.php">
                        DAFTAR SEKARANG →
                    </a>
                </li>

            </ul>
        </div>

    </div>
</nav>


<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <div class="header-content">

            <span class="header-label">
                PENERIMAAN PESERTA DIDIK BARU
            </span>

            <h1>Formulir Pendaftaran</h1>

            <p>
                Lengkapi data diri dengan benar untuk melakukan
                pendaftaran calon peserta didik baru SMK PGRI 2 Ponorogo.
            </p>

        </div>
    </div>
</section>

<!-- FORMULIR -->
<main class="form-wrapper">
    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <div class="form-card">

                    <div class="form-card-header">
                        <h2>Data Calon Peserta Didik</h2>
                        <p>Pastikan seluruh informasi yang dimasukkan sudah benar.</p>
                    </div>

                    <div class="form-card-body">

                        <form action="konfirmasi.php"
                              method="POST"
                              id="formPendaftaran"
                              onsubmit="return validasiForm(event)">

                            <!-- DATA PRIBADI -->
                            <div class="section-title">
                                <span class="section-number">01</span>
                                Data Pribadi
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="nama_lengkap">
                                        Nama Lengkap <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="nama_lengkap"
                                           id="nama_lengkap"
                                           class="form-control"
                                           placeholder="Masukkan nama lengkap"
                                           maxlength="100"
                                           autocomplete="name"
                                           required
                                           oninput="validasiNama(this)">

                                    <div class="form-text" id="namaHelp">
                                        Gunakan nama sesuai dokumen resmi.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="nisn">
                                        NISN <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="nisn"
                                           id="nisn"
                                           class="form-control"
                                           placeholder="Masukkan 10 digit NISN"
                                           maxlength="10"
                                           inputmode="numeric"
                                           autocomplete="off"
                                           required
                                           oninput="validasiNISN(this)">

                                    <div class="form-text" id="nisnHelp">
                                        NISN harus terdiri dari tepat 10 angka.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="tempat_lahir">
                                        Tempat Lahir <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="tempat_lahir"
                                           id="tempat_lahir"
                                           class="form-control"
                                           placeholder="Contoh: Ponorogo"
                                           maxlength="50"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="tanggal_lahir">
                                        Tanggal Lahir <span class="required">*</span>
                                    </label>

                                    <input type="date"
                                           name="tanggal_lahir"
                                           id="tanggal_lahir"
                                           class="form-control"
                                           max="<?= date('Y-m-d') ?>"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="jenis_kelamin">
                                        Jenis Kelamin <span class="required">*</span>
                                    </label>

                                    <select name="jenis_kelamin"
                                            id="jenis_kelamin"
                                            class="form-select"
                                            required>

                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki">Laki-laki</option>
                                        <option value="Perempuan">Perempuan</option>

                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="no_hp">
                                        Nomor HP <span class="required">*</span>
                                    </label>

                                    <input type="tel"
                                           name="no_hp"
                                           id="no_hp"
                                           class="form-control"
                                           placeholder="Contoh: 081234567890"
                                           maxlength="15"
                                           inputmode="numeric"
                                           autocomplete="tel"
                                           required
                                           onkeyup="validasiHP(this)">

                                    <div class="form-text" id="hpHelp">
                                        Masukkan nomor HP yang masih aktif.
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="alamat">
                                        Alamat Lengkap <span class="required">*</span>
                                    </label>

                                    <textarea name="alamat"
                                              id="alamat"
                                              class="form-control"
                                              placeholder="Masukkan alamat lengkap"
                                              required></textarea>
                                </div>

                            </div>

                            <hr class="section-divider">

                            <!-- DATA PENDIDIKAN -->
                            <div class="section-title">
                                <span class="section-number">02</span>
                                Data Pendidikan
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="asal_sekolah">
                                        Asal Sekolah <span class="required">*</span>
                                    </label>

                                    <input type="text"
                                           name="asal_sekolah"
                                           id="asal_sekolah"
                                           class="form-control"
                                           placeholder="Nama SMP/MTs asal"
                                           maxlength="100"
                                           required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="jurusan">
                                        Pilihan Jurusan <span class="required">*</span>
                                    </label>

                                    <select name="jurusan"
                                            id="jurusan"
                                            class="form-select"
                                            required
                                            onchange="tampilkanJurusan(this)">

                                        <option value="">-- Pilih Jurusan --</option>

                                        <?php foreach ($daftarJurusan as $kode => $nama): ?>
                                            <option value="<?= e($kode) ?>"
                                                <?= $jurusanTerpilih === $kode ? 'selected' : '' ?>>
                                                <?= e($nama) ?> (<?= e($kode) ?>)
                                            </option>
                                        <?php endforeach; ?>

                                    </select>

                                    <div class="form-text" id="jurusanHelp">
                                        Pilih satu jurusan yang diminati.
                                    </div>
                                </div>

                            </div>

                            <!-- INFORMASI -->
                            <div class="info-box mt-4">

                                <strong>Informasi Pendaftaran</strong><br>

                                1. Pastikan semua data diisi dengan benar.<br>
                                2. NISN wajib terdiri dari 10 digit angka dan belum pernah digunakan.<br>
                                3. Nomor HP harus aktif dan terdiri dari 10 sampai 15 digit.<br>
                                4. Periksa kembali data sebelum mengirimkan pendaftaran.<br>
                                5. Data yang telah dikirim akan disimpan ke database.

                            </div>

                            <!-- TOMBOL -->
                            <div class="d-flex justify-content-between align-items-center gap-3 mt-4 form-actions">

                                <a href="index.php" class="btn-outline-custom">
                                    ← Kembali
                                </a>

                                <button type="submit"
                                        class="btn-primary-custom"
                                        id="btnKonfirmasi">
                                    Periksa Data Pendaftaran →
                                </button>

                            </div>

                        </form>

                    </div>
                </div>

                <p class="text-center mt-4 text-secondary" style="font-size:11px;">
                    <span class="required">*</span> Wajib diisi.
                </p>

            </div>
        </div>

    </div>
</main>

<!-- FOOTER -->
<footer>
    <div class="container text-center">

        <strong>PPDB SMK PGRI 2 Ponorogo</strong><br>

        Sistem Penerimaan Peserta Didik Baru Berbasis Web

        <div class="mt-2">
            &copy; <?= date('Y') ?> SMK PGRI 2 Ponorogo. Semua Hak Dilindungi.
        </div>

    </div>
</footer>

<!-- MODAL KONFIRMASI -->
<div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">
                    Periksa Data Pendaftaran
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Tutup">
                </button>

            </div>

            <div class="modal-body">

                <p class="text-secondary" style="font-size:12px;">
                    Pastikan data berikut sudah benar sebelum melanjutkan.
                </p>

                <table class="summary-table">
                    <tbody id="ringkasanData"></tbody>
                </table>

                <div class="alert alert-warning mt-3 mb-0" style="font-size:12px;">
                    Periksa kembali seluruh informasi sebelum mengirimkan formulir.
                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light btn-sm"
                        data-bs-dismiss="modal">
                    Periksa Kembali
                </button>

                <button type="button"
                        class="btn btn-primary btn-sm"
                        style="background:var(--primary);border:none;"
                        onclick="kirimFormulir()">
                    Ya, Lanjutkan
                </button>

            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const form = document.getElementById('formPendaftaran');

    // VALIDASI NAMA
    function validasiNama(input) {
        const help = document.getElementById('namaHelp');
        const nama = input.value.trim();

        if (nama.length < 3) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');

            help.textContent = 'Nama minimal terdiri dari 3 karakter.';
            help.style.color = '#dc3545';
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');

            help.textContent = 'Nama sudah memenuhi ketentuan.';
            help.style.color = '#198754';
        }
    }

    // VALIDASI NISN
    function validasiNISN(input) {
        input.value = input.value.replace(/\D/g, '').slice(0, 10);

        const help = document.getElementById('nisnHelp');

        if (!/^\d{10}$/.test(input.value)) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');

            help.textContent = 'NISN harus terdiri dari tepat 10 angka.';
            help.style.color = '#dc3545';
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');

            help.textContent = 'Format NISN sudah benar.';
            help.style.color = '#198754';
        }
    }

    // VALIDASI NOMOR HP
    function validasiHP(input) {
        input.value = input.value.replace(/\D/g, '').slice(0, 15);

        const help = document.getElementById('hpHelp');

        if (!/^\d{10,15}$/.test(input.value)) {
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');

            help.textContent = 'Nomor HP harus terdiri dari 10 sampai 15 digit.';
            help.style.color = '#dc3545';
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');

            help.textContent = 'Format nomor HP sudah benar.';
            help.style.color = '#198754';
        }
    }

    // TAMPILKAN JURUSAN
    function tampilkanJurusan(select) {
        const help = document.getElementById('jurusanHelp');

        if (select.value !== '') {
            help.textContent = 'Jurusan dipilih: ' +
                select.options[select.selectedIndex].text;

            help.style.color = '#198754';
        } else {
            help.textContent = 'Pilih satu jurusan yang diminati.';
            help.style.color = '';
        }
    }

    // VALIDASI FORMULIR
    function validasiForm(event) {
        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return false;
        }

        const nama = document.getElementById('nama_lengkap');
        const nisn = document.getElementById('nisn');
        const hp = document.getElementById('no_hp');
        const tanggal = document.getElementById('tanggal_lahir');

        if (nama.value.trim().length < 3) {
            alert('Nama lengkap minimal 3 karakter.');
            nama.focus();
            return false;
        }

        if (!/^\d{10}$/.test(nisn.value)) {
            alert('NISN harus terdiri dari tepat 10 digit angka.');
            nisn.focus();
            return false;
        }

        if (!/^\d{10,15}$/.test(hp.value)) {
            alert('Nomor HP harus terdiri dari 10 sampai 15 digit angka.');
            hp.focus();
            return false;
        }

        const tanggalHariIni = '<?= date('Y-m-d') ?>';

        if (tanggal.value > tanggalHariIni) {
            alert('Tanggal lahir tidak boleh melebihi tanggal hari ini.');
            tanggal.focus();
            return false;
        }

        tampilkanRingkasan();

        const modal = new bootstrap.Modal(
            document.getElementById('modalKonfirmasi')
        );

        modal.show();

        return false;
    }

    // MENGAMANKAN TEKS HTML
    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    // MENAMPILKAN RINGKASAN DATA
    function tampilkanRingkasan() {
        const data = new FormData(form);
        const jurusan = document.getElementById('jurusan');

        const daftar = [
            ['Nama Lengkap', data.get('nama_lengkap')],
            ['NISN', data.get('nisn')],
            ['Tempat Lahir', data.get('tempat_lahir')],
            ['Tanggal Lahir', data.get('tanggal_lahir')],
            ['Jenis Kelamin', data.get('jenis_kelamin')],
            ['Nomor HP', data.get('no_hp')],
            ['Alamat', data.get('alamat')],
            ['Asal Sekolah', data.get('asal_sekolah')],
            ['Jurusan', jurusan.selectedOptions[0].text]
        ];

        document.getElementById('ringkasanData').innerHTML =
            daftar.map(function(item) {
                return `
                    <tr>
                        <td>${escapeHTML(item[0])}</td>
                        <td>${escapeHTML(item[1] || '-')}</td>
                    </tr>
                `;
            }).join('');
    }

    // KIRIM FORMULIR SETELAH KONFIRMASI
    function kirimFormulir() {
        form.submit();
    }

    // TAMPILKAN INFORMASI JURUSAN TERPILIH
    document.addEventListener('DOMContentLoaded', function() {
        const jurusan = document.getElementById('jurusan');

        if (jurusan.value !== '') {
            tampilkanJurusan(jurusan);
        }
    });
</script>

</body>
</html>
