
<?php
require_once __DIR__ . '/config/koneksi.php';

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$status = $_GET['status'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$data = null;

if ($id && $id > 0) {
    $stmt = mysqli_prepare(
        $conn,
        "SELECT * FROM pendaftaran WHERE id = ? LIMIT 1"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);
    }
}

$namaJurusan = [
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
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pendaftaran | PPDB SMK PGRI 2 Ponorogo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101f3c;
            --navy-light: #1b3158;
            --accent: #ffc857;
            --text: #263449;
            --muted: #718096;
            --bg: #f4f6fa;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--text);
        }

        .navbar {
            background: var(--navy);
            padding: 16px 0;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 800;
            font-size: 18px;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            margin-right: 9px;
            border-radius: 10px;
            background: var(--accent);
            color: var(--navy);
            font-weight: 800;
        }

        .nav-link {
            color: rgba(255,255,255,.75) !important;
            font-size: 13px;
            font-weight: 600;
        }

        .nav-link:hover {
            color: var(--accent) !important;
        }

        .page-header {
            background: linear-gradient(135deg, var(--navy), var(--navy-light));
            color: white;
            padding: 45px 0 80px;
        }

        .header-label {
            display: inline-block;
            color: var(--accent);
            border: 1px solid rgba(255,200,87,.5);
            background: rgba(255,200,87,.1);
            padding: 7px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .page-header h1 {
            font-size: clamp(25px, 4vw, 35px);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .page-header p {
            color: rgba(255,255,255,.75);
            font-size: 13px;
            margin: 0;
        }

        .result-wrapper {
            max-width: 800px;
            margin: -42px auto 65px;
            padding: 0 15px;
        }

        .result-card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 12px 40px rgba(16,31,60,.08);
        }

        .result-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: #e9f8ef;
            font-size: 36px;
        }

        .result-icon.warning {
            background: #fff5dc;
        }

        .result-icon.danger {
            background: #fdeaea;
        }

        .result-card h2 {
            color: var(--navy);
            font-size: 23px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .result-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .registration-number {
            background: #fff9e9;
            border: 1px solid #f5dfaa;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
        }

        .registration-number span {
            display: block;
            color: #8a6a24;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .registration-number h3 {
            color: var(--navy);
            font-size: 25px;
            font-weight: 800;
            margin: 0;
            letter-spacing: 1px;
        }

        .section-title {
            color: var(--navy);
            font-size: 15px;
            font-weight: 800;
            margin: 25px 0 15px;
        }

        .table {
            font-size: 12px;
            border-color: #e8edf4;
        }

        .table th {
            width: 35%;
            background: #f5f7fb;
            color: #526176;
            font-weight: 700;
            padding: 12px;
        }

        .table td {
            padding: 12px;
            color: var(--text);
            overflow-wrap: anywhere;
        }

        .btn-primary-custom {
            background: var(--navy);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-custom:hover {
            background: var(--navy-light);
            color: white;
        }

        .btn-outline-custom {
            border: 1px solid #dfe5ed;
            color: #58677c;
            background: white;
            padding: 12px 20px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline-custom:hover {
            background: #f4f6fa;
            color: var(--navy);
        }

        .alert-custom {
            background: #f7f9fc;
            border: 1px solid #e8edf4;
            color: #58677c;
            padding: 15px;
            border-radius: 10px;
            font-size: 12px;
            line-height: 1.7;
        }

        footer {
            background: var(--navy);
            color: rgba(255,255,255,.65);
            padding: 25px 0;
            font-size: 12px;
        }

        footer strong {
            color: white;
        }

        @media (max-width: 576px) {
            .result-card {
                padding: 22px 17px;
            }

            .result-actions {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .result-actions a,
            .result-actions button {
                width: 100%;
                text-align: center;
            }

            .table th {
                width: 40%;
            }
        }

        @media print {
            body {
                background: white;
            }

            .navbar,
            .page-header,
            footer,
            .no-print {
                display: none !important;
            }

            .result-wrapper {
                max-width: 100%;
                margin: 0;
                padding: 0;
            }

            .result-card {
                box-shadow: none;
                padding: 10px;
            }

            .table {
                font-size: 11px;
            }

            .registration-number {
                background: white !important;
                border: 1px solid #ccc;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg no-print">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <span class="brand-icon">P</span> PPDB SMK PGRI 2
        </a>

        <button class="navbar-toggler bg-light" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#jurusan">Jurusan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formulir.php">Formulir Pendaftaran</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<section class="page-header no-print">
    <div class="container">
        <span class="header-label">PENERIMAAN PESERTA DIDIK BARU</span>
        <h1>Hasil Pendaftaran</h1>
        <p>Informasi hasil pendaftaran calon peserta didik baru.</p>
    </div>
</section>

<div class="result-wrapper">
    <div class="result-card">

        <?php if ($status === 'duplikat'): ?>

            <div class="text-center">
                <div class="result-icon warning">⚠️</div>
                <h2>NISN Sudah Terdaftar</h2>
                <p class="result-description">
                    NISN tersebut sudah digunakan untuk pendaftaran.
                    Silakan periksa kembali data Anda atau gunakan NISN yang benar.
                </p>

                <div class="alert-custom mt-4 mb-4">
                    Setiap calon peserta didik hanya dapat mendaftar menggunakan
                    NISN yang belum pernah digunakan.
                </div>

                <a href="formulir.php" class="btn-primary-custom">
                    Kembali ke Formulir
                </a>
            </div>

        <?php elseif ($status === 'gagal'): ?>

            <div class="text-center">
                <div class="result-icon danger">❌</div>
                <h2>Pendaftaran Gagal</h2>
                <p class="result-description">
                    Terjadi kesalahan ketika menyimpan data pendaftaran.
                    Silakan coba kembali beberapa saat lagi.
                </p>

                <a href="formulir.php" class="btn-primary-custom mt-3">
                    Kembali ke Formulir
                </a>
            </div>

        <?php elseif ($data): ?>

            <div class="text-center">
                <div class="result-icon">✅</div>
                <h2>Pendaftaran Berhasil!</h2>
                <p class="result-description">
                    Selamat! Data pendaftaran Anda berhasil disimpan ke database.
                    Simpan bukti pendaftaran ini sebagai arsip.
                </p>
            </div>

            <div class="registration-number text-center">
                <span>NOMOR PENDAFTARAN</span>
                <h3>PPDB-<?= str_pad($data['id'], 5, '0', STR_PAD_LEFT) ?></h3>
            </div>

            <h5 class="section-title">Informasi Pendaftar</h5>

            <table class="table table-bordered">
                <tr>
                    <th>Nama Lengkap</th>
                    <td><?= e($data['nama_lengkap']) ?></td>
                </tr>
                <tr>
                    <th>NISN</th>
                    <td><?= e($data['nisn']) ?></td>
                </tr>
                <tr>
                    <th>Tempat Lahir</th>
                    <td><?= e($data['tempat_lahir']) ?></td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td><?= e($data['tanggal_lahir']) ?></td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= e($data['jenis_kelamin']) ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= nl2br(e($data['alamat'])) ?></td>
                </tr>
                <tr>
                    <th>Asal Sekolah</th>
                    <td><?= e($data['asal_sekolah']) ?></td>
                </tr>
                <tr>
                    <th>Nomor HP</th>
                    <td><?= e($data['no_hp']) ?></td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>
                        <?= e($namaJurusan[$data['jurusan']] ?? $data['jurusan']) ?>
                        (<?= e($data['jurusan']) ?>)
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Daftar</th>
                    <td><?= e($data['tanggal_daftar']) ?></td>
                </tr>
            </table>

            <div class="alert-custom mt-4">
                <strong>Informasi:</strong><br>
                Pendaftaran Anda telah berhasil tersimpan.
                Silakan cetak bukti pendaftaran ini dan simpan dengan baik.
            </div>

            <div class="text-center mt-4 result-actions no-print">
                <button onclick="window.print()" class="btn-outline-custom">
                    Cetak Bukti Pendaftaran
                </button>

                <a href="index.php" class="btn-primary-custom">
                    Kembali ke Beranda
                </a>
            </div>

        <?php else: ?>

            <div class="text-center">
                <div class="result-icon warning">⚠️</div>
                <h2>Data Tidak Ditemukan</h2>
                <p class="result-description">
                    Data pendaftaran tidak ditemukan.
                    Pastikan nomor pendaftaran yang digunakan benar.
                </p>

                <a href="index.php" class="btn-primary-custom mt-3">
                    Kembali ke Beranda
                </a>
            </div>

        <?php endif; ?>

    </div>
</div>

<footer class="no-print">
    <div class="container text-center">
        <strong>PPDB SMK PGRI 2 Ponorogo</strong><br>
        Sistem Penerimaan Peserta Didik Baru Berbasis Web
        <div class="mt-2">© <?= date('Y') ?> SMK PGRI 2 Ponorogo. Semua Hak Dilindungi.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
