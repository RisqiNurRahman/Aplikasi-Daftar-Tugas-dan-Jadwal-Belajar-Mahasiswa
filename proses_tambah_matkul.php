```php
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_matkul.php');
    exit;
}
mysqli_report(MYSQLI_REPORT_OFF);

$kode   = trim($_POST['kode'] ?? '');
$matkul = trim($_POST['nama_matkul'] ?? '');
$dosen  = trim($_POST['nama_dosen'] ?? '');

function peringatan($pesan, $tujuan)
{
    echo "<script>
        alert('$pesan');
        window.location.href = '$tujuan';
    </script>";
    exit;
}

if ($kode === '' || $matkul === '' || $dosen === '') {
    peringatan('Semua data wajib diisi', 'tambah_matkul.php');
}

$cek = mysqli_prepare($koneksi, "SELECT kode FROM mata_kuliah WHERE kode = ? LIMIT 1");
if (!$cek) {
    peringatan('Gagal Memeriksa Data', 'tambah_matkul.php');
}
mysqli_stmt_bind_param($cek, 's', $kode);
if (!mysqli_stmt_execute($cek)) {
    peringatan('Gagal Memeriksa Data', 'tambah_matkul.php');
}
mysqli_stmt_store_result($cek);
$sudahAda = mysqli_stmt_num_rows($cek) > 0;
mysqli_stmt_close($cek);

if ($sudahAda) {
    peringatan('Data sudah ada! Kode mata kuliah sudah terdaftar', 'tambah_matkul.php');
}

$stmt  = mysqli_prepare($koneksi, "INSERT INTO mata_kuliah (kode, matkul, dosen) VALUES (?, ?, ?)");
$input = false;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sss', $kode, $matkul, $dosen);
    $input = mysqli_stmt_execute($stmt);
}

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'Matkul.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.location.href = 'tambah_matkul.php';
    </script>";
}
?>

```

