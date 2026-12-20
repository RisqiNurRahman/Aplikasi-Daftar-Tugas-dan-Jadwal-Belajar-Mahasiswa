<?php
include 'koneksi.php';

// Halaman ini hanya boleh diakses lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_jadwal.php');
    exit;
}

// Supaya query yang gagal mengembalikan false, sehingga blok else bisa jalan
mysqli_report(MYSQLI_REPORT_OFF);

$hari      = trim($_POST['hari'] ?? '');
$tanggal   = trim($_POST['tanggal'] ?? '');
$mulai     = trim($_POST['mulai'] ?? '');
$selesai   = trim($_POST['selesai'] ?? '');
$id_matkul = (int) ($_POST['id_matkul'] ?? 0);
$topik     = trim($_POST['topik'] ?? '');

// Topik boleh kosong (kolomnya NULL), yang lain wajib
if ($hari === '' || $tanggal === '' || $mulai === '' || $selesai === '' || $id_matkul <= 0) {
    echo "<script>
        alert('Hari, tanggal, jam, dan mata kuliah wajib diisi');
        window.history.back();
    </script>";
    exit;
}

// Pastikan format tanggal benar (yyyy-mm-dd)
$cek_tanggal = DateTime::createFromFormat('Y-m-d', $tanggal);
if (!$cek_tanggal || $cek_tanggal->format('Y-m-d') !== $tanggal) {
    echo "<script>
        alert('Format tanggal tidak valid');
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
$stmt  = mysqli_prepare($koneksi, "INSERT INTO jadwal (hari, tanggal, jam_mulai, jam_selesai, id_matkul, topik) VALUES (?, ?, ?, ?, ?, ?)");
$input = false;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'ssssis', $hari, $tanggal, $mulai, $selesai, $id_matkul, $topik);
    $input = mysqli_stmt_execute($stmt);
}

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'Jadwal.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.history.back();
    </script>";
}
?>