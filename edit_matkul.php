<?php
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama untuk ditampilkan di form
$stmt = mysqli_prepare($koneksi, "SELECT id, kode, matkul, dosen FROM mata_kuliah WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$m = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$m) {
    header('Location: Matkul.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TugasKu</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    * {
      --sidebar-width: 155px;
      --warna-utama: #0066CC;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: var(--sidebar-width);
      height: 100vh;
      background: var(--warna-utama);
    }

    .sidebar .nav-link {
      color: #fff;
      text-align: center;
      border-radius: 0;
    }

    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
    }

    .navbar-atas {
      margin-left: var(--sidebar-width);
      background: #dbeef8;
      border-bottom: 1px solid var(--warna-utama);
    }

    .konten {
      margin-left: var(--sidebar-width);
      padding: 20px 30px;
    }
  </style>
</head>
<body>

  <aside class="sidebar d-flex flex-column text-center">
    <h4 class="text-white py-4 mb-4">TugasKu</h4>
    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link  text-start px-3 d-flex align-items-center gap-2" href="Dashboard.php" aria-current="page">
          <i class ="bi bi-house-door-fill"></i>Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active text-start px-3 d-flex align-items-center gap-2" href="Matkul.php">
          <i class="bi bi-book"></i>Mata Kuliah</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Tugas.php">
          <i class="bi bi-check2-square"></i>Tugas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Jadwal.php">
          <i class="bi bi-calendar3"></i>Jadwal</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="rekap.php">
          <i class="bi bi-bar-chart-line"></i>Rekap</a>
      </li>
    </ul>
  </aside>

  <nav class="navbar navbar-atas py-1">
    <div class="container-fluid justify-content-end">
      <span class="navbar-text small text-dark">
        <i class="bi bi-person-circle me-1"></i>Mahasiswa
      </span>
    </div>
  </nav>

  <main class="konten">
    <div class="row g-4">
      <h3 class="mb-2">Edit Mata Kuliah</h3>

      <div class="form-card">
        <form id="formEdit" action="proses_edit_matkul.php" method="POST">
          <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">

          <div class="mb-3">
            <label for="kodeMatkul" class="form-label">Kode Mata Kuliah</label>
            <input type="text" class="form-control bg-light" id="kodeMatkul" name="kode" value="<?= htmlspecialchars($m['kode']) ?>" readonly tabindex="-1" style="pointer-events: none;">
          </div>

          <div class="mb-3">
            <label for="namaMatkul" class="form-label">Nama Mata Kuliah</label>
            <input type="text" class="form-control" id="namaMatkul" name="nama_matkul" maxlength="100" value="<?= htmlspecialchars($m['matkul']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="namaDosen" class="form-label">Nama Dosen</label>
            <input type="text" class="form-control" id="namaDosen" name="nama_dosen" maxlength="40" value="<?= htmlspecialchars($m['dosen']) ?>" required>
          </div>

          <div class="modal-footer d-flex gap-3">
            <a href="Matkul.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>