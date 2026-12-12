
<?php
require_once __DIR__ . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: formulir.php');
    exit;
}

// Mengambil data formulir
$nama = trim($_POST['nama_lengkap'] ?? '');
$nisn = trim($_POST['nisn'] ?? '');
$tempat = trim($_POST['tempat_lahir'] ?? '');
$tanggal = trim($_POST['tanggal_lahir'] ?? '');
$jk = trim($_POST['jenis_kelamin'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$sekolah = trim($_POST['asal_sekolah'] ?? '');
$hp = trim($_POST['no_hp'] ?? '');
$jurusan = trim($_POST['jurusan'] ?? '');

$daftarJurusan = [
    'TAB', 'TKR', 'TBKR', 'TSM', 'TP',
    'TPL', 'TKJ', 'RPL', 'DKV'
];

// Validasi ulang di sisi server
$date = DateTime::createFromFormat('!Y-m-d', $tanggal);

$valid =
    $nama !== '' &&
    mb_strlen($nama) <= 100 &&
    preg_match('/^[0-9]{10}$/', $nisn) &&
    $tempat !== '' &&
    mb_strlen($tempat) <= 50 &&
    $date &&
    $date->format('Y-m-d') === $tanggal &&
    $tanggal <= date('Y-m-d') &&
    in_array($jk, ['Laki-laki', 'Perempuan'], true) &&
    $alamat !== '' &&
    $sekolah !== '' &&
    mb_strlen($sekolah) <= 100 &&
    preg_match('/^[0-9]{1,15}$/', $hp) &&
    in_array($jurusan, $daftarJurusan, true);

if (!$valid) {
    echo "<script>
        alert('Data tidak valid. Silakan periksa kembali formulir.');
        window.location.href = 'formulir.php';
    </script>";
    exit;
}

// Query INSERT menggunakan prepared statement
$sql = "INSERT INTO pendaftaran
        (nama_lengkap, nisn, tempat_lahir, tanggal_lahir,
         jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssssss",
    $nama,
    $nisn,
    $tempat,
    $tanggal,
    $jk,
    $alamat,
    $sekolah,
    $hp,
    $jurusan
);

if (mysqli_stmt_execute($stmt)) {

    $idPendaftaran = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    header("Location: hasil.php?id=" . $idPendaftaran);
    exit;

} else {

    $errorCode = mysqli_stmt_errno($stmt);

    mysqli_stmt_close($stmt);

    if ($errorCode === 1062) {
        header('Location: hasil.php?status=duplikat');
        exit;
    }

    error_log("Gagal menyimpan pendaftaran. MySQL error: " . $errorCode);

    header('Location: hasil.php?status=gagal');
    exit;
}