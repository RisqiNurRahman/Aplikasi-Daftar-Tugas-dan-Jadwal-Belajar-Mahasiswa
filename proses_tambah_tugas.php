<?php
include 'koneksi.php';

// Halaman ini hanya boleh diakses lewat form (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah_tugas.php');
    exit;
}

// Supaya query yang gagal mengembalikan false, sehingga blok else bisa jalan
mysqli_report(MYSQLI_REPORT_OFF);

$nama_tugas        = trim($_POST['nama_tugas'] ?? '');
$id_matkul         = (int) ($_POST['id_matkul'] ?? 0);
$deskripsi         = trim($_POST['deskripsi'] ?? '');
$tanggal_diberikan = trim($_POST['tanggal_diberikan'] ?? '');
$deadline          = trim($_POST['deadline'] ?? '');
$prioritas         = trim($_POST['prioritas'] ?? '');
$status            = trim($_POST['status'] ?? '');

// Deskripsi boleh kosong (disimpan sebagai NULL)
if ($deskripsi === '') {
    $deskripsi = null;
}

function tanggal_valid($t) {
    $d = DateTime::createFromFormat('Y-m-d', $t);
    return $d && $d->format('Y-m-d') === $t;
}
foreach ([$tanggal_diberikan, $deadline] as $tgl) {
    if ($tgl < '2020-01-01' || $tgl > '2100-12-31') {
        gagal('Tahun harus antara 2020 dan 2100');
    }
}
function gagal($pesan) {
    echo "<script>
        alert('$pesan');
        window.history.back();
    </script>";
    exit;
}

if ($nama_tugas === '' || $id_matkul <= 0 || $tanggal_diberikan === '' || $deadline === '' || $prioritas === '' || $status === '') {
    gagal('Semua data wajib diisi');
}
if (!in_array($prioritas, ['Tinggi', 'Sedang', 'Rendah'], true)) {
    gagal('Prioritas tidak valid');
}
if (!in_array($status, ['Belum dikerjakan', 'Sedang dikerjakan', 'Selesai'], true)) {
    gagal('Status tidak valid');
}
if (!tanggal_valid($tanggal_diberikan) || !tanggal_valid($deadline)) {
    gagal('Format tanggal tidak valid');
}
if ($deadline < $tanggal_diberikan) {
    gagal('Deadline tidak boleh sebelum tanggal diberikan');
}

// Pastikan mata kuliah yang dipilih memang ada
$cek = mysqli_prepare($koneksi, "SELECT id FROM mata_kuliah WHERE id = ?");
mysqli_stmt_bind_param($cek, 'i', $id_matkul);
mysqli_stmt_execute($cek);
if (!mysqli_fetch_assoc(mysqli_stmt_get_result($cek))) {
    gagal('Mata kuliah tidak ditemukan');
}

// Tanda ? diisi terpisah supaya aman dari SQL injection
$stmt  = mysqli_prepare($koneksi, "INSERT INTO tugas (nama_tugas, id_matkul, 
                    deskripsi, tanggal_diberikan, deadline, prioritas, status) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)");
$input = false;
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'sisssss', $nama_tugas, $id_matkul, $deskripsi,
                             $tanggal_diberikan, $deadline, $prioritas, $status);
    $input = mysqli_stmt_execute($stmt);
}

if ($input) {
    echo "<script>
        alert('Data Berhasil Disimpan');
        window.location.href = 'Tugas.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal Menyimpan Data');
        window.history.back();
    </script>";
}
?>