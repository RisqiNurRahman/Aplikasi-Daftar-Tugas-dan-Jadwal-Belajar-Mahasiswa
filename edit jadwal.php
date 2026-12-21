<?php
include 'koneksi.php';

$id = (int) ($_GET['id'] ?? 0);

// Ambil data lama untuk ditampilkan di form
$stmt = mysqli_prepare($koneksi, "SELECT id, hari, tanggal, jam_mulai, jam_selesai, id_matkul, topik FROM jadwal WHERE id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$j = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$j) {
    header('Location: Jadwal.php');
    exit;
}

$matkul = mysqli_query($koneksi, "SELECT id, matkul FROM mata_kuliah ORDER BY matkul");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TugasKu - Edit Jadwal</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root { --sidebar-width: 155px; --warna-utama: #0066CC; }
    .sidebar { position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh; background: var(--warna-utama); }
    .sidebar .nav-link { color: #fff; text-align: center; border-radius: 0; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255, 255, 255, 0.25); color: #fff; }
    .navbar-atas { margin-left: var(--sidebar-width); background: #dbeef8; border-bottom: 1px solid var(--warna-utama); }
    .konten { margin-left: var(--sidebar-width); padding: 20px 30px; }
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
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Matkul.php">
          <i class="bi bi-book"></i>Mata Kuliah</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Tugas.php">
          <i class="bi bi-check2-square"></i>Tugas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active text-start px-3 d-flex align-items-center gap-2" href="Jadwal.php">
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
    <form action="proses_edit_jadwal.php" method="POST">
      <input type="hidden" name="id" value="<?= (int) $j['id'] ?>">

      <div class="row g-4">
        <h3 class="mb-2">Edit Jadwal</h3>

        <div class="col-md-4">
          <label for="hari" class="form-label fw-semibold fs-5">Hari</label>
          <select class="form-select" id="hari" name="hari" required>
            <option value="" disabled>Pilih Hari</option>
            <?php foreach (["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"] as $h): ?>
              <option <?= $h === $j['hari'] ? 'selected' : '' ?>><?= $h ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label for="tanggal" class="form-label fw-semibold fs-5">Tanggal</label>
          <input type="date" class="form-control" id="tanggal" name="tanggal"
                 value="<?= htmlspecialchars($j['tanggal'] ?? '') ?>" required>
        </div>

        <div class="col-md-4">
          <label for="mulai" class="form-label fw-semibold fs-5">Jam</label>
          <div class="input-group">
            <input type="time" class="form-control" id="mulai" name="mulai" value="<?= substr($j['jam_mulai'], 0, 5) ?>" aria-label="Jam mulai" required>
            <span class="input-group-text">-</span>
            <input type="time" class="form-control" id="selesai" name="selesai" value="<?= substr($j['jam_selesai'], 0, 5) ?>" aria-label="Jam selesai" required>
          </div>
        </div>

        <div class="col-12">
          <label for="matkul" class="form-label fw-semibold fs-5">Mata Kuliah</label>
          <select class="form-select" id="matkul" name="id_matkul" required>
            <option value="" disabled>Pilih Mata Kuliah</option>
            <?php while ($m = mysqli_fetch_assoc($matkul)): ?>
              <option value="<?= (int) $m['id'] ?>" <?= (int) $m['id'] === (int) $j['id_matkul'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($m['matkul']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-12">
          <label for="topik" class="form-label fw-semibold fs-5">Topik</label>
          <textarea class="form-control" id="topik" name="topik" rows="5" placeholder="Masukkan topik belajar..."><?= htmlspecialchars($j['topik'] ?? '') ?></textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-4 mt-4">
          <a href="Jadwal.php" class="btn btn-secondary px-4">Batal</a>
          <button type="submit" class="btn btn-primary px-4">Simpan</button>
        </div>
      </div>
    </form>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>