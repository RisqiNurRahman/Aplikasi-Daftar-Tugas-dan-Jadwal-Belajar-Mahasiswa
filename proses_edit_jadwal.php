<?php
include 'koneksi.php';

// Halaman ini hanya boleh diakses lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Jadwal.php');
    exit;
}

mysqli_report(MYSQLI_REPORT_OFF);

$id        = (int) ($_POST['id'] ?? 0);
$hari       = trim($_POST['hari'] ?? '');
$mulai     = trim($_POST['mulai'] ?? '');
$selesai   = trim($_POST['selesai'] ?? '');
$id_matkul = (int) ($_POST['id_matkul'] ?? 0);
$topik     = trim($_POST['topik'] ?? '');

if ($hari === '' || $mulai === '' || $selesai === '' || $id_matkul <= 0) {
    echo "<script>
        alert('Hari, jam, dan mata kuliah wajib diisi');
        window.history.back();
    </script>";
    exit;
}

if ($selesai <= $mulai) {
    echo "<script>
        alert('Jam selesai harus lebih besar dari jam mulai');
        window.history.back();
    </script>";
    exit;
}

$topik = $topik === '' ? null : $topik;

// Tanda ? diisi terpisah supaya aman dari SQL injection
$stmt  = mysqli_prepare($koneksi, "UPDATE jadwal SET hari = ?, jam_mulai = ?, jam_selesai = ?, id_matkul = ?, topik = ? WHERE id = ?");
$input = false;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sssisi', $hari, $mulai, $selesai, $id_matkul, $topik, $id);
    $input = mysqli_stmt_execute($stmt);
}

if ($input) {
    echo "<script>
        alert('Data Berhasil Diubah');
        window.location.href = 'Jadwal.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Mengubah Data');
        window.history.back();
    </script>";
}
?>
