<?php
include 'koneksi.php';

// Rekap tugas per mata kuliah.
// LEFT JOIN supaya matkul yang belum punya tugas tetap muncul (angkanya 0).
$data = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT m.matkul,
            COUNT(t.id) AS total,
            COALESCE(SUM(t.status = 'Selesai'), 0) AS selesai,
            COALESCE(SUM(t.status <> 'Selesai'), 0) AS belum
     FROM mata_kuliah m
     LEFT JOIN tugas t ON t.id_matkul = m.id
     GROUP BY m.id, m.matkul
     ORDER BY m.matkul"), MYSQLI_ASSOC);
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
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Tugas.php">
          <i class="bi bi-check2-square"></i>Tugas</a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-start px-3 d-flex align-items-center gap-2" href="Jadwal.php">
          <i class="bi bi-calendar3"></i>Jadwal</a>
      </li>
      <li class="nav-item">
        <a class="nav-link active text-start px-3 d-flex align-items-center gap-2" href="rekap.php">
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
      <div class="d-flex justify-content-between align-items-start mb-3">
        <h2 class="fw-normal">Rekap</h2>
      </div>

    <div class="container-fluid my-4 px-6">
      <div class="card rounded-3 border overflow-hidden">
        <table class="table text-center align-middle mb-0">
          <thead style="--bs-table-bg: #f1f4f9; --bs-table-color: #212529;">
          <tr>
            <th>No</th>
            <th>Matkul</th>
            <th>Total Tugas</th>
            <th>Selesai</th>
            <th>Belum Selesai</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($data) === 0): ?>
            <tr>
              <td colspan="5" class="text-secondary py-4">Belum ada data mata kuliah.</td>
            </tr>
          <?php endif; ?>

          <?php foreach ($data as $i => $r): ?>
            <tr>
              <td class="py-3"><?= $i + 1 ?></td>
              <td class="text-start ps-4"><?= htmlspecialchars($r["matkul"]) ?></td>
              <td class="py-3"><?= (int) $r["total"] ?></td>
              <td class="py-3"><?= (int) $r["selesai"] ?></td>
              <td class="py-3"><?= (int) $r["belum"] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>