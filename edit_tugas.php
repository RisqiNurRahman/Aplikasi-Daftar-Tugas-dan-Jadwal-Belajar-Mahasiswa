<?php
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama untuk ditampilkan di form
$stmt = mysqli_prepare($koneksi, "SELECT id, nama_tugas, id_matkul, deskripsi, tanggal_diberikan, deadline, prioritas, status FROM tugas WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$t = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$t) {
    header('Location: Tugas.php');
    exit;
}

// Pilihan mata kuliah diambil dari tabel mata_kuliah
$daftar_matkul = mysqli_fetch_all(mysqli_query($koneksi, "SELECT id,kode, matkul FROM mata_kuliah ORDER BY matkul"), MYSQLI_ASSOC);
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
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Dashboard.php" aria-current="page">
          <i class ="bi bi-house-door-fill"></i>Beranda</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Matkul.php">
          <i class="bi bi-book"></i>Mata Kuliah</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active text-start px-3 d-flex align-items-center gap-2" href="Tugas.php">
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
    <form action="proses_edit_tugas.php" method="post">
      <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">

      <div class="row g-3">
        <h3 class="mb-3">Edit Tugas</h3>

        <div class="col-md-6">
          <label for="namaTugas" class="form-label fw-semibold">Nama Tugas</label>
          <input type="text" class="form-control" id="namaTugas" name="nama_tugas" maxlength="100" placeholder="Masukkan nama tugas" value="<?= htmlspecialchars($t['nama_tugas']) ?>" required>
        </div>

        <div class="col-md-6">
          <label for="mataKuliah" class="form-label fw-semibold">Mata Kuliah</label>
          <select class="form-select" id="mataKuliah" name="id_matkul" required>
            <option value="" disabled>Masukkan Mata Kuliah</option>
            <?php foreach ($daftar_matkul as $mk): ?>
              <option value="<?= (int) $mk['id'] ?>"<?= (int) $t['id_matkul'] === (int) $mk['id'] ? ' selected' : '' ?>><?= htmlspecialchars($mk["kode"]) ?> - <?= htmlspecialchars($mk['matkul']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12">
          <label for="deskripsi" class="form-label fw-semibold">Deskripsi</label>
          <textarea class="form-control" id="deskripsi" name="deskripsi" rows="6" placeholder="Masukkan deskripsi tugas..."><?= htmlspecialchars($t['deskripsi'] ?? '') ?></textarea>
        </div>

        <div class="col-md-3">
          <label for="tanggalTambah" class="form-label fw-semibold">Tanggal Diberikan</label>
          <input type="date" class="form-control" id="tanggalTambah" name="tanggal_diberikan" min="2020-01-01" max="2100-12-31" value="<?= htmlspecialchars($t['tanggal_diberikan']) ?>" required>
        </div>
        <div class="col-md-3">
          <label for="deadline" class="form-label fw-semibold">Deadline</label>
          <input type="date" class="form-control" id="deadline" name="deadline" min="2020-01-01" max="2100-12-31" value="<?= htmlspecialchars($t['deadline']) ?>" required>
        </div>

        <div class="col-md-3">
          <label for="prioritas" class="form-label fw-semibold">Prioritas</label>
          <select class="form-select" id="prioritas" name="prioritas" required>
            <option value="" disabled>Pilih prioritas</option>
            <?php foreach (['Tinggi', 'Sedang', 'Rendah'] as $p): ?>
              <option value="<?= $p ?>"<?= $t['prioritas'] === $p ? ' selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label for="status" class="form-label fw-semibold">Status</label>
          <select class="form-select" id="status" name="status" required>
            <option value="" disabled>Pilih status</option>
            <?php foreach (['Belum dikerjakan', 'Sedang dikerjakan', 'Selesai'] as $s): ?>
              <option value="<?= $s ?>"<?= $t['status'] === $s ? ' selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Tombol -->
        <div class="col-12 d-flex justify-content-end gap-4 mt-4">
          <a href="Tugas.php" class="btn btn-secondary px-4">Batal</a>
          <button type="submit" class="btn btn-primary px-4">Simpan</button>
        </div>

      </div>
    </form>
  </main>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
  const diberikan = document.querySelector('[name="tanggal_diberikan"]');
  const deadline  = document.querySelector('[name="deadline"]');

  diberikan.form.addEventListener('submit', function (e) {
    if (diberikan.value && deadline.value && diberikan.value > deadline.value) {
      e.preventDefault();
      alert('Tanggal diberikan tidak boleh setelah deadline!');
    }
  });
</script>
</body>
</html>