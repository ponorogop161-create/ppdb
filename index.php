
<?php
require_once __DIR__ . '/config/koneksi.php';

$jurusan = [
    ['TAB', 'Teknik Alat Berat', '🚜', 'Mempelajari pengoperasian dan perawatan alat berat.'],
    ['TKR', 'Teknik Kendaraan Ringan', '🚗', 'Mempelajari perawatan dan perbaikan kendaraan ringan.'],
    ['TBKR', 'Teknik Bodi Kendaraan Ringan', '🚘', 'Mempelajari perbaikan dan pengecatan bodi kendaraan.'],
    ['TSM', 'Teknik Sepeda Motor', '🏍️', 'Mempelajari teknologi dan perawatan sepeda motor.'],
    ['TPM', 'Teknik Pemesinan', '⚙️', 'Mempelajari proses produksi dan pengoperasian mesin.'],
    ['TPL', 'Teknik Pengelasan', '🔥', 'Mempelajari teknik pengelasan berbagai material.'],
    ['TKJ', 'Teknik Komputer dan Jaringan', '🌐', 'Mempelajari komputer, jaringan, dan teknologi informasi.'],
    ['RPL', 'Rekayasa Perangkat Lunak', '💻', 'Mempelajari pemrograman dan pengembangan aplikasi.'],
    ['DKV', 'Desain Komunikasi Visual', '🎨', 'Mempelajari desain grafis dan komunikasi visual.']
];

// ========================================
// STATISTIK PENDAFTAR
// ========================================

// Total seluruh pendaftar
$queryTotal = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM pendaftaran"
);

$totalPendaftar = (int) mysqli_fetch_assoc($queryTotal)['total'];

// Pendaftar hari ini
$queryHariIni = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM pendaftaran
     WHERE DATE(tanggal_daftar) = CURDATE()"
);

$pendaftarHariIni = (int) mysqli_fetch_assoc($queryHariIni)['total'];

// Statistik setiap jurusan
$statistikJurusan = [];

foreach ($jurusan as $item) {
    $statistikJurusan[$item[0]] = 0;
}

$queryJurusan = mysqli_query(
    $conn,
    "SELECT jurusan, COUNT(*) AS total
     FROM pendaftaran
     GROUP BY jurusan"
);

while ($data = mysqli_fetch_assoc($queryJurusan)) {
    if (isset($statistikJurusan[$data['jurusan']])) {
        $statistikJurusan[$data['jurusan']] = (int) $data['total'];
    }
}

// ========================================
// DATA PENDAFTAR TERBARU
// ========================================

$queryPendaftar = mysqli_query(
    $conn,
    "SELECT nama_lengkap, asal_sekolah, jurusan, tanggal_daftar
     FROM pendaftaran
     ORDER BY tanggal_daftar DESC
     LIMIT 10"
);

$daftarPendaftar = [];

while ($data = mysqli_fetch_assoc($queryPendaftar)) {
    $daftarPendaftar[] = $data;
}

// Daftar nama jurusan
$namaJurusan = [];

foreach ($jurusan as $item) {
    $namaJurusan[$item[0]] = $item[1];
}

// Fungsi menyamarkan nama pendaftar
function samarkanNama($nama)
{
    $bagian = preg_split('/\s+/', trim($nama));

    if (count($bagian) === 1) {
        return $bagian[0];
    }

    return $bagian[0] . ' ' . mb_substr($bagian[1], 0, 1) . '.';
}

// Fungsi format tanggal
function formatTanggal($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $timestamp = strtotime($tanggal);

    if (!$timestamp) {
        return '-';
    }

    return date('d', $timestamp) . ' ' .
           $bulan[(int) date('n', $timestamp)] . ' ' .
           date('Y', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PPDB Online | SMK PGRI 2 Ponorogo</title>

    <meta name="description" content="Sistem Pendaftaran Peserta Didik Baru Online SMK PGRI 2 Ponorogo. Temukan kompetensi keahlian dan daftarkan diri secara online.">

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

        /* NAVBAR */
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
        }

        .navbar .btn-nav:hover {
            background: #ffb928;
            transform: translateY(-2px);
        }

        /* HERO */
        .hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #102b50 0%, #174675 55%, #2874a8 100%);
            color: white;
            padding: 105px 0 100px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 500px;
            height: 500px;
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 50%;
            right: -150px;
            top: -180px;
            box-shadow: 0 0 0 50px rgba(255,255,255,.025),
                        0 0 0 100px rgba(255,255,255,.02);
        }

        .hero::after {
            content: "";
            position: absolute;
            width: 250px;
            height: 250px;
            background: rgba(255,255,255,.04);
            border-radius: 50%;
            bottom: -130px;
            left: 15%;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,200,87,.15);
            border: 1px solid rgba(255,200,87,.4);
            color: #ffda8b;
            border-radius: 50px;
            padding: 9px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .5px;
            margin-bottom: 25px;
        }

        .hero h1 {
            font-size: clamp(35px, 5vw, 55px);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -1.5px;
        }

        .hero h1 span {
            color: var(--accent);
        }

        .hero-description {
            color: #d4e2f1;
            font-size: 14px;
            line-height: 1.9;
            max-width: 570px;
            margin-top: 23px;
            margin-bottom: 22px;
        }

        /* SLOGAN */
        .hero-slogan {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 200, 87, .13);
            border: 1px solid var(--accent);
            color: var(--accent);
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 28px;
        }

        .hero-slogan span {
            font-size: 16px;
        }

        .btn-primary-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: var(--accent);
            color: var(--primary);
            padding: 15px 25px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 800;
            transition: .3s;
        }

        .btn-primary-custom:hover {
            background: #ffb928;
            color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(255,200,87,.2);
        }

        .btn-outline-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.4);
            color: white;
            padding: 14px 23px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-outline-custom:hover {
            background: white;
            color: var(--primary);
        }

        .hero-note {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 30px;
            color: #d4e2f1;
            font-size: 11px;
        }

        .hero-note span {
            color: var(--accent);
            font-size: 17px;
        }

        .hero-visual {
            position: relative;
            z-index: 2;
            padding: 25px;
        }

        .visual-main {
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 25px;
            padding: 40px 25px;
            text-align: center;
            backdrop-filter: blur(10px);
            box-shadow: 0 25px 60px rgba(0,0,0,.15);
        }

        .visual-icon {
            width: 210px;
            height: 210px;
            margin: 0 auto 20px;
            object-fit: contain;
        }

        .visual-main h3 {
            font-size: 25px;
            font-weight: 800;
        }

        .visual-main p {
            color: #d4e2f1;
            font-size: 12px;
        }

        .visual-tag {
            display: inline-block;
            margin-top: 12px;
            background: rgba(255,255,255,.12);
            padding: 9px 15px;
            border-radius: 50px;
            font-size: 11px;
            color: white;
        }

        /* SECTION */
        .section-padding {
            padding: 85px 0;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-label {
            display: inline-block;
            background: #e5eef8;
            color: var(--primary-light);
            border-radius: 50px;
            padding: 8px 15px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1px;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            color: var(--primary);
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.8;
            max-width: 600px;
            margin: auto;
        }

        /* STATISTIK UTAMA */
        .stats-wrapper {
            position: relative;
            z-index: 5;
            margin-top: -35px;
        }

        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 27px 15px;
            box-shadow: 0 10px 35px rgba(16,43,80,.08);
            height: 100%;
            text-align: center;
        }

        .stats-card h3 {
            color: var(--primary);
            font-size: 29px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .stats-card p {
            color: var(--muted);
            font-size: 11px;
            margin: 0;
        }

        .stats-card .stat-icon {
            font-size: 23px;
            margin-bottom: 8px;
        }

        /* STATISTIK JURUSAN */
        .jurusan-stat-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 13px;
            padding: 22px 15px;
            text-align: center;
            height: 100%;
            transition: .3s;
        }

        .jurusan-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(16,43,80,.08);
        }

        .jurusan-stat-card .icon {
            font-size: 25px;
            margin-bottom: 10px;
        }

        .jurusan-stat-card h4 {
            color: var(--primary);
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .jurusan-stat-card .kode {
            color: var(--primary-light);
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .jurusan-stat-card p {
            color: var(--muted);
            font-size: 11px;
            margin: 0;
            line-height: 1.6;
        }

        /* INFORMATION */
        .information-section {
            padding-top: 75px;
        }

        .feature-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 30px 25px;
            height: 100%;
            transition: .3s;
        }

        .feature-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 15px 35px rgba(16,43,80,.09);
            border-color: #d7e5f5;
        }

        .feature-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: #eaf2fb;
            color: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .feature-card h5 {
            color: var(--primary);
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
            margin: 0;
        }

        /* DATA PENDAFTAR */
        .pendaftar-section {
            background: #fff;
        }

        .pendaftar-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(16,43,80,.04);
        }

        .pendaftar-table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .pendaftar-table thead th {
            background: var(--primary);
            color: white;
            font-size: 11px;
            font-weight: 700;
            padding: 15px;
            white-space: nowrap;
            border: none;
        }

        .pendaftar-table thead th:first-child {
            border-radius: 8px 0 0 0;
        }

        .pendaftar-table thead th:last-child {
            border-radius: 0 8px 0 0;
        }

        .pendaftar-table tbody td {
            color: #526174;
            font-size: 11px;
            padding: 15px;
            border-color: #edf0f5;
        }

        .pendaftar-table tbody tr:hover {
            background: #f7f9fc;
        }

        .pendaftar-number {
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            background: #eaf2fb;
            color: var(--primary);
            font-weight: 800;
        }

        .pendaftar-name {
            color: var(--primary);
            font-weight: 800;
        }

        .pendaftar-major {
            display: inline-block;
            background: #eaf2fb;
            color: #205b91;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 800;
        }

        .empty-pendaftar {
            padding: 40px 15px;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
        }

        .empty-pendaftar .empty-icon {
            font-size: 35px;
            margin-bottom: 12px;
        }

        /* JURUSAN */
        .jurusan-section {
            background: white;
        }

        .major-card {
            background: #fff;
            border: 1px solid #edf0f5;
            border-radius: 15px;
            padding: 27px;
            height: 100%;
            transition: .3s;
        }

        .major-card:hover {
            transform: translateY(-6px);
            border-color: #c8d9ec;
            box-shadow: 0 15px 35px rgba(16,43,80,.08);
        }

        .major-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
        }

        .major-icon {
            width: 55px;
            height: 55px;
            border-radius: 14px;
            background: #edf4fb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .major-code {
            background: #f0f4f9;
            color: var(--primary-light);
            border-radius: 7px;
            padding: 7px 11px;
            font-size: 10px;
            font-weight: 800;
        }

        .major-card h5 {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            min-height: 35px;
        }

        .major-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
            min-height: 60px;
        }

        .major-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-light);
            font-size: 11px;
            font-weight: 800;
            transition: .3s;
        }

        .major-link:hover {
            color: #e29b12;
            gap: 13px;
        }

        /* ALUR */
        .steps-section {
            background: var(--background);
        }

        .step-card {
            text-align: center;
            padding: 20px;
            position: relative;
        }

        .step-number {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            border-radius: 18px;
            background: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(16,43,80,.15);
        }

        .step-card h5 {
            color: var(--primary);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .step-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.8;
        }

        /* CTA */
        .cta-section {
            background: linear-gradient(120deg, #102b50, #205b91);
            padding: 75px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .cta-section h2 {
            font-size: 31px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .cta-section p {
            color: #d4e2f1;
            font-size: 13px;
            margin-bottom: 28px;
        }

        /* FOOTER */
        footer {
            background: #091c34;
            color: #d4e2f1;
            padding: 55px 0 20px;
        }

        .footer-title {
            color: white;
            font-size: 15px;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .footer-brand img {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }

        .footer-text {
            color: #aebed1;
            font-size: 11px;
            line-height: 1.9;
        }

        .footer-link {
            display: block;
            color: #aebed1;
            font-size: 11px;
            margin-bottom: 12px;
            transition: .3s;
        }

        .footer-link:hover {
            color: var(--accent);
            padding-left: 4px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            margin-top: 35px;
            padding-top: 20px;
            color: #8fa4bc;
            font-size: 10px;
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

            .hero {
                padding: 75px 0;
            }

            .hero-visual {
                margin-top: 35px;
            }
        }

        @media(max-width: 768px) {
            .hero h1 {
                font-size: 36px;
            }

            .section-padding {
                padding: 65px 0;
            }

            .section-heading h2 {
                font-size: 25px;
            }

            .cta-section h2 {
                font-size: 25px;
            }

            .hero-buttons {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }

            .hero-buttons a {
                width: 100%;
            }

            .stats-wrapper {
                margin-top: 0;
                padding-top: 20px;
            }

            .pendaftar-card {
                padding: 15px;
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
                    <a class="nav-link" href="#beranda">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#informasi">Informasi</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#statistik-jurusan">Statistik</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#data-pendaftar">Data Pendaftar</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#jurusan">Jurusan</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#alur">Alur Pendaftaran</a>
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

<!-- HERO -->
<section class="hero" id="beranda">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7 hero-content">

                <div class="hero-label">
                    ✦ PENERIMAAN PESERTA DIDIK BARU
                </div>

                <h1>
                    Mulai Langkahmu,
                    <span>Raih Masa Depanmu!</span>
                </h1>

                <p class="hero-description">
                    Selamat datang di Sistem Informasi Pendaftaran
                    Peserta Didik Baru SMK PGRI 2 Ponorogo.
                    Temukan kompetensi keahlian yang sesuai dengan
                    minatmu dan lakukan pendaftaran secara online
                    dengan mudah dan praktis.
                </p>

                <div class="hero-slogan">
                    <span>✦</span>
                    TIDAK TERTIB TIDAK BAIK
                </div>

                <div class="hero-buttons d-flex flex-wrap gap-3">

                    <a href="formulir.php" class="btn-primary-custom">
                        MULAI PENDAFTARAN
                        <span>→</span>
                    </a>

                    <a href="#jurusan" class="btn-outline-custom">
                        LIHAT PILIHAN JURUSAN
                    </a>

                </div>

                <div class="hero-note">
                    <span>✓</span>
                    Sistem pendaftaran online yang mudah dan praktis.
                </div>

            </div>

            <div class="col-lg-5">
                <div class="hero-visual">

                    <div class="visual-main">

                        <img class="visual-icon" src="logo-smk.png" alt="Logo SMK PGRI 2 Ponorogo">

                        <h3>PPDB ONLINE</h3>

                        <p>SMK PGRI 2 Ponorogo</p>

                        <div class="visual-tag">
                            ✦ Langkah Awal Menuju Masa Depan
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- STATISTIK UTAMA -->
<section class="stats-wrapper">
    <div class="container">

        <div class="row g-3">

            <div class="col-6 col-lg-3">
                <div class="stats-card">
                    <div class="stat-icon">👥</div>
                    <h3><?= number_format($totalPendaftar) ?></h3>
                    <p>Total Pendaftar</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stats-card">
                    <div class="stat-icon">📅</div>
                    <h3><?= number_format($pendaftarHariIni) ?></h3>
                    <p>Pendaftar Hari Ini</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stats-card">
                    <div class="stat-icon">📚</div>
                    <h3>9</h3>
                    <p>Kompetensi Keahlian</p>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="stats-card">
                    <div class="stat-icon">💻</div>
                    <h3>Online</h3>
                    <p>Pendaftaran Digital</p>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- STATISTIK PER JURUSAN -->
<section class="section-padding information-section" id="statistik-jurusan">
    <div class="container">

        <div class="section-heading">

            <span class="section-label">DATA PENDAFTARAN</span>

            <h2>Statistik Pendaftar Per Jurusan</h2>

            <p>
                Jumlah calon peserta didik yang telah mendaftar
                pada masing-masing kompetensi keahlian.
            </p>

        </div>

        <div class="row g-3">

            <?php foreach ($jurusan as $item): ?>

                <div class="col-6 col-md-4 col-lg-4">
                    <div class="jurusan-stat-card">

                        <div class="icon">
                            <?= htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <h4>
                            <?= number_format($statistikJurusan[$item[0]]) ?>
                        </h4>

                        <div class="kode">
                            <?= htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') ?>
                        </div>

                        <p>
                            <?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </div>
                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<!-- DATA PENDAFTAR TERBARU -->
<section class="section-padding pendaftar-section" id="data-pendaftar">
    <div class="container">

        <div class="section-heading">

            <span class="section-label">DATA PENDAFTARAN</span>

            <h2>Data Pendaftar Terbaru</h2>

            <p>
                Daftar calon peserta didik yang telah melakukan
                pendaftaran melalui sistem PPDB online.
            </p>

        </div>

        <div class="pendaftar-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                <div>
                    <h5 style="color:#102b50;font-size:15px;font-weight:800;margin-bottom:5px;">
                        Daftar Calon Peserta Didik
                    </h5>

                    <p style="color:#718096;font-size:11px;margin:0;">
                        Menampilkan maksimal 10 pendaftar terakhir.
                    </p>
                </div>

                <span class="section-label mb-0">
                    TOTAL <?= number_format($totalPendaftar) ?> PENDAFTAR
                </span>

            </div>

            <div class="table-responsive">

                <table class="table pendaftar-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Pendaftar</th>
                            <th>Asal Sekolah</th>
                            <th>Pilihan Jurusan</th>
                            <th>Tanggal Daftar</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($daftarPendaftar)): ?>

                            <?php foreach ($daftarPendaftar as $index => $data): ?>

                                <tr>
                                    <td>
                                        <span class="pendaftar-number">
                                            <?= $index + 1 ?>
                                        </span>
                                    </td>

                                    <td>
                                        <span class="pendaftar-name">
                                            <?= htmlspecialchars(
                                                samarkanNama($data['nama_lengkap']),
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['asal_sekolah'],
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <span class="pendaftar-major">
                                            <?= htmlspecialchars(
                                                $namaJurusan[$data['jurusan']] ?? $data['jurusan'],
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            formatTanggal($data['tanggal_daftar']),
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5">
                                    <div class="empty-pendaftar">
                                        <div class="empty-icon">📋</div>
                                        <strong>Belum Ada Pendaftar</strong>
                                        <p class="mb-0 mt-2">
                                            Data pendaftar akan muncul setelah calon peserta didik melakukan pendaftaran.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>
</section>

<!-- INFORMASI -->
<section class="section-padding information-section" id="informasi">
    <div class="container">

        <div class="section-heading">

            <span class="section-label">INFORMASI PPDB</span>

            <h2>Kenali Sistem Pendaftaran Kami</h2>

            <p>
                Semua informasi dan proses pendaftaran tersedia
                dalam satu sistem yang mudah digunakan.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">

                    <div class="feature-icon">📋</div>

                    <h5>Pendaftaran Online</h5>

                    <p>
                        Calon peserta didik dapat mengisi data
                        pendaftaran melalui formulir online tanpa
                        harus mengisi formulir secara manual.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">

                    <div class="feature-icon">🎯</div>

                    <h5>Beragam Pilihan Jurusan</h5>

                    <p>
                        Tersedia sembilan kompetensi keahlian
                        yang dapat dipilih sesuai minat dan
                        ketertarikan calon peserta didik.
                    </p>

                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">

                    <div class="feature-icon">✅</div>

                    <h5>Konfirmasi Pendaftaran</h5>

                    <p>
                        Data yang telah diisi dapat diperiksa
                        kembali sebelum dikirim untuk mengurangi
                        kesalahan pengisian.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- JURUSAN -->
<section class="section-padding jurusan-section" id="jurusan">
    <div class="container">

        <div class="section-heading">

            <span class="section-label">KOMPETENSI KEAHLIAN</span>

            <h2>Temukan Jurusan Pilihanmu</h2>

            <p>
                Pilih kompetensi keahlian yang sesuai dengan
                minat, bakat, dan rencana masa depanmu.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach ($jurusan as $item): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="major-card">

                        <div class="major-top">

                            <div class="major-icon">
                                <?= htmlspecialchars($item[2], ENT_QUOTES, 'UTF-8') ?>
                            </div>

                            <span class="major-code">
                                <?= htmlspecialchars($item[0], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                        </div>

                        <h5>
                            <?= htmlspecialchars($item[1], ENT_QUOTES, 'UTF-8') ?>
                        </h5>

                        <p>
                            <?= htmlspecialchars($item[3], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <a href="formulir.php?jurusan=<?= urlencode($item[0]) ?>"
                           class="major-link">

                            PILIH JURUSAN
                            <span>→</span>

                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>
</section>

<!-- ALUR PENDAFTARAN -->
<section class="section-padding steps-section" id="alur">
    <div class="container">

        <div class="section-heading">

            <span class="section-label">LANGKAH PENDAFTARAN</span>

            <h2>Bagaimana Cara Mendaftar?</h2>

            <p>
                Ikuti langkah sederhana berikut untuk melakukan
                pendaftaran melalui sistem PPDB online.
            </p>

        </div>

        <div class="row g-4">

            <div class="col-md-6 col-lg-3">
                <div class="step-card">

                    <div class="step-number">01</div>

                    <h5>Buka Formulir</h5>

                    <p>
                        Klik tombol pendaftaran untuk membuka
                        halaman formulir PPDB.
                    </p>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">

                    <div class="step-number">02</div>

                    <h5>Isi Data Diri</h5>

                    <p>
                        Lengkapi seluruh informasi pribadi
                        dan pilih kompetensi keahlian.
                    </p>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">

                    <div class="step-number">03</div>

                    <h5>Periksa Data</h5>

                    <p>
                        Periksa kembali informasi yang telah
                        dimasukkan sebelum mengirim.
                    </p>

                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="step-card">

                    <div class="step-number">04</div>

                    <h5>Kirim Pendaftaran</h5>

                    <p>
                        Konfirmasikan data dan simpan hasil
                        pendaftaran yang ditampilkan.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <div class="container">

        <span class="section-label">
            WAKTUNYA MENENTUKAN MASA DEPAN
        </span>

        <h2>Siap Menjadi Bagian dari Kami?</h2>

        <p>
            Tentukan pilihanmu dan mulai proses pendaftaran
            melalui sistem PPDB online SMK PGRI 2 Ponorogo.
        </p>

        <a href="formulir.php" class="btn-primary-custom">
            DAFTAR SEKARANG
            <span>→</span>
        </a>

    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">

        <div class="row g-4">

            <div class="col-lg-5">

                <div class="footer-title footer-brand">
                    <img src="logo-smk.png" alt="Logo SMK PGRI 2 Ponorogo">
                    <span>SMK PGRI 2 PONOROGO</span>
                </div>

                <p class="footer-text">
                    Sistem Informasi Pendaftaran Peserta Didik Baru
                    (PPDB) Online. Platform pendaftaran untuk membantu
                    calon peserta didik dalam mengisi data dan memilih
                    kompetensi keahlian.
                </p>

            </div>

            <div class="col-6 col-lg-3">

                <div class="footer-title">
                    Navigasi
                </div>

                <a href="#beranda" class="footer-link">Beranda</a>
                <a href="#informasi" class="footer-link">Informasi PPDB</a>
                <a href="#statistik-jurusan" class="footer-link">Statistik Pendaftar</a>
                <a href="#data-pendaftar" class="footer-link">Data Pendaftar</a>
                <a href="#jurusan" class="footer-link">Pilihan Jurusan</a>
                <a href="#alur" class="footer-link">Alur Pendaftaran</a>

            </div>

            <div class="col-6 col-lg-4">

                <div class="footer-title">
                    Pendaftaran
                </div>

                <a href="formulir.php" class="footer-link">
                    Formulir Pendaftaran
                </a>

                <p class="footer-text">
                    Pilih jurusan sesuai minat dan lengkapi
                    data pendaftaran dengan benar.
                </p>

            </div>

        </div>

        <div class="footer-bottom text-center">
            &copy; <?= date('Y') ?> SMK PGRI 2 Ponorogo.
            Sistem PPDB Online.
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
