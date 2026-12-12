
<?php
require_once __DIR__ . '/config/koneksi.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulir.php');
    exit;
}

// Mengambil data formulir
$nama    = trim($_POST['nama_lengkap'] ?? '');
$nisn    = trim($_POST['nisn'] ?? '');
$tempat  = trim($_POST['tempat_lahir'] ?? '');
$tanggal = trim($_POST['tanggal_lahir'] ?? '');
$jk      = trim($_POST['jenis_kelamin'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$sekolah = trim($_POST['asal_sekolah'] ?? '');
$hp      = trim($_POST['no_hp'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

// Daftar jurusan
$daftarJurusan = [
    'TAB'  => 'Teknik Alat Berat',
    'TKR'  => 'Teknik Kendaraan Ringan',
    'TBKR' => 'Teknik Bodi Kendaraan Ringan',
    'TSM'  => 'Teknik Sepeda Motor',
    'TP'   => 'Teknik Pemesinan',
    'TPL'  => 'Teknik Pengelasan',
    'TKJ'  => 'Teknik Komputer dan Jaringan',
    'RPL'  => 'Rekayasa Perangkat Lunak',
    'DKV'  => 'Desain Komunikasi Visual'
];

$errors = [];

// Validasi nama
if ($nama === '' || mb_strlen($nama) > 100) {
    $errors[] = 'Nama lengkap wajib diisi (maksimal 100 karakter).';
}

// Validasi NISN
if (!preg_match('/^[0-9]{10}$/', $nisn)) {
    $errors[] = 'NISN harus terdiri dari tepat 10 digit angka.';
}

// Validasi tempat lahir
if ($tempat === '' || mb_strlen($tempat) > 50) {
    $errors[] = 'Tempat lahir wajib diisi (maksimal 50 karakter).';
}

// Validasi tanggal lahir
$date = DateTime::createFromFormat('!Y-m-d', $tanggal);

if (!$date || $date->format('Y-m-d') !== $tanggal ||
    $tanggal > date('Y-m-d')) {
    $errors[] = 'Tanggal lahir tidak valid.';
}

// Validasi jenis kelamin
if (!in_array($jk, ['Laki-laki', 'Perempuan'], true)) {
    $errors[] = 'Jenis kelamin tidak valid.';
}

// Validasi alamat
if ($alamat === '') {
    $errors[] = 'Alamat wajib diisi.';
}

// Validasi asal sekolah
if ($sekolah === '' || mb_strlen($sekolah) > 100) {
    $errors[] = 'Asal sekolah wajib diisi (maksimal 100 karakter).';
}

// Validasi nomor HP
if (!preg_match('/^[0-9]{1,15}$/', $hp)) {
    $errors[] = 'Nomor HP harus berupa angka maksimal 15 digit.';
}

// Validasi jurusan
if (!array_key_exists($jurusan, $daftarJurusan)) {
    $errors[] = 'Pilihan jurusan tidak valid.';
}

if (!empty($errors)) {
    http_response_code(422);
}

// Data yang akan dikirim ke proses_pendaftaran.php
$dataPendaftaran = [
    'nama_lengkap' => $nama,
    'nisn' => $nisn,
    'tempat_lahir' => $tempat,
    'tanggal_lahir' => $tanggal,
    'jenis_kelamin' => $jk,
    'alamat' => $alamat,
    'asal_sekolah' => $sekolah,
    'no_hp' => $hp,
    'jurusan' => $jurusan
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Konfirmasi Pendaftaran | PPDB SMK PGRI 2 Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #102b50;
            --primary-light: #205b91;
            --accent: #ffc857;
            --bg: #f3f6fb;
            --text: #26364a;
            --muted: #718096;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(16, 43, 80, .98);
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
            text-decoration: none;
            transition: .3s;
        }

        .navbar .btn-nav:hover {
            background: #ffb928;
            transform: translateY(-2px);
        }

        /* HEADER */
        .page-header {
            background: linear-gradient(120deg, #102b50, #205b91);
            padding: 55px 20px 90px;
            color: white;
            text-align: center;
        }

        .header-label {
            display: inline-block;
            padding: 8px 16px;
            border: 1px solid rgba(255,255,255,.25);
            background: rgba(255,255,255,.1);
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 17px;
        }

        .page-header h1 {
            font-size: clamp(25px, 4vw, 36px);
            font-weight: 800;
            margin-bottom: 12px;
        }

        .page-header p {
            color: #d5e4f4;
            font-size: 14px;
            margin: 0;
        }

        /* CONTENT */
        .main-content {
            max-width: 850px;
            margin: -48px auto 70px;
            padding: 0 18px;
            position: relative;
        }

        .confirmation-card {
            background: white;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 0 12px 40px rgba(16,43,80,.09);
        }

        .status-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f5ed;
            color: #198754;
            border-radius: 50%;
            font-size: 29px;
            font-weight: bold;
            margin: 0 auto 17px;
        }

        .confirmation-title {
            text-align: center;
            color: var(--primary);
            font-size: 21px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .confirmation-subtitle {
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 28px;
        }

        .info-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 15px 17px;
            background: #fff8e8;
            border: 1px solid #ffe5a8;
            border-radius: 11px;
            color: #765516;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .info-alert strong {
            display: block;
            margin-bottom: 2px;
        }

        .section-heading {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
            border: 1px solid #e8edf4;
            border-radius: 11px;
            margin-bottom: 28px;
        }

        .data-table tr:not(:last-child) th,
        .data-table tr:not(:last-child) td {
            border-bottom: 1px solid #e8edf4;
        }

        .data-table th,
        .data-table td {
            padding: 14px 16px;
            font-size: 12px;
            vertical-align: top;
        }

        .data-table th {
            width: 34%;
            background: #f7f9fc;
            color: #64748b;
            font-weight: 700;
        }

        .data-table td {
            color: #26364a;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .jurusan-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #eaf2fb;
            color: var(--primary);
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
        }

        /* BUTTON */
        .button-area {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding-top: 22px;
            border-top: 1px solid #edf0f5;
        }

        .btn-back,
        .btn-submit {
            padding: 12px 22px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: .25s;
            border: none;
        }

        .btn-back {
            background: #edf1f6;
            color: #526174;
        }

        .btn-back:hover {
            background: #dfe6ef;
            color: var(--primary);
        }

        .btn-submit {
            background: var(--primary);
            color: white;
        }

        .btn-submit:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16,43,80,.2);
        }

        .error-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 10px 35px rgba(16,43,80,.08);
        }

        .error-card h4 {
            color: #dc3545;
            font-weight: 800;
        }

        /* FOOTER */
        footer {
            background: #102b50;
            color: #c5d6e9;
            text-align: center;
            padding: 23px 15px;
            font-size: 11px;
        }

        @media (max-width: 991px) {
            .navbar .nav-link {
                margin: 7px 0;
            }

            .navbar .btn-nav {
                display: inline-block;
                margin: 10px 0 5px;
            }
        }

        @media (max-width: 576px) {
            .page-header {
                padding: 42px 15px 75px;
            }

            .confirmation-card {
                padding: 22px 17px;
            }

            .data-table th,
            .data-table td {
                padding: 12px 10px;
                font-size: 11px;
            }

            .data-table th {
                width: 38%;
            }

            .button-area {
                flex-direction: column-reverse;
            }

            .btn-back,
            .btn-submit {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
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
                    <a class="nav-link" href="index.php#jurusan">Jurusan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#alur">Alur Pendaftaran</a>
                </li>
                <li class="nav-item">
                    <a class="btn-nav" href="formulir.php">DAFTAR SEKARANG →</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HEADER -->
<section class="page-header">
    <div class="container">
        <div class="header-label">PPDB SMK PGRI 2 PONOROGO</div>
        <h1>Konfirmasi Pendaftaran</h1>
        <p>Pastikan seluruh data yang kamu masukkan sudah benar.</p>
    </div>
</section>

<!-- CONTENT -->
<main class="main-content">

    <?php if (!empty($errors)): ?>

        <div class="error-card">
            <h4>Data Pendaftaran Tidak Valid</h4>
            <p class="text-secondary small">
                Periksa kembali beberapa data berikut sebelum melanjutkan.
            </p>

            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <a href="formulir.php" class="btn btn-primary">
                ← Kembali ke Formulir
            </a>
        </div>

    <?php else: ?>

        <div class="confirmation-card">

            <div class="status-icon">✓</div>

            <h2 class="confirmation-title">
                Periksa Kembali Data Anda
            </h2>

            <p class="confirmation-subtitle">
                Data berikut akan digunakan dalam proses pendaftaran peserta didik baru.
            </p>

            <div class="info-alert">
                <div>
                    <strong>Informasi Penting</strong>
                    Pastikan nama, NISN, tanggal lahir, nomor HP, dan pilihan jurusan sudah benar. Tekan tombol kirim jika seluruh data telah sesuai.
                </div>
            </div>

            <h5 class="section-heading">INFORMASI CALON PESERTA DIDIK</h5>

            <table class="data-table">
                <tr>
                    <th>Nama Lengkap</th>
                    <td><?= e($nama) ?></td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td><?= e($nisn) ?></td>
                </tr>
                <tr>
                    <th>Tempat Lahir</th>
                    <td><?= e($tempat) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?= e(date('d-m-Y', strtotime($tanggal))) ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= e($jk) ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= nl2br(e($alamat)) ?></td>
                </tr>
                <tr>
                    <th>Asal Sekolah</th>
                    <td><?= e($sekolah) ?></td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td><?= e($hp) ?></td>
                </tr>
                <tr>
                    <th>Pilihan Jurusan</th>
                    <td>
                        <span class="jurusan-badge">
                            <?= e($daftarJurusan[$jurusan]) ?>
                        </span>
                    </td>
                </tr>
            </table>

            <form action="proses_pendaftaran.php" method="POST">

                <?php foreach ($dataPendaftaran as $key => $value): ?>
                    <input type="hidden"
                           name="<?= e($key) ?>"
                           value="<?= e($value) ?>">
                <?php endforeach; ?>

                <div class="button-area">
                    <a href="formulir.php" class="btn-back">
                        ← Kembali
                    </a>

                    <button type="submit" class="btn-submit">
                        Kirim Pendaftaran →
                    </button>
                </div>

            </form>

        </div>

    <?php endif; ?>

</main>

<!-- FOOTER -->
<footer>
    &copy; <?= date('Y') ?> SMK PGRI 2 Ponorogo. Sistem Penerimaan Peserta Didik Baru.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
