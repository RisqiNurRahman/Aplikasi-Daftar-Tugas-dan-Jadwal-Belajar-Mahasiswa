<?php
include 'koneksi.php';

// Pencarian nama matkul atau topik (form di bawah memakai method GET)
$cari = trim($_GET["cari"] ?? "");
$kata = "%" . addcslashes($cari, "%_\\") . "%";

// JOIN dipakai untuk mengambil nama matkul berdasarkan id_matkul
$stmt = mysqli_prepare($koneksi, "SELECT j.id, j.hari, j.tanggal, j.jam_mulai, j.jam_selesai, j.topik, m.matkul AS nama_matkul
    FROM jadwal j
    LEFT JOIN mata_kuliah m ON m.id = j.id_matkul
    WHERE COALESCE(m.matkul, '') LIKE ? OR COALESCE(j.topik, '') LIKE ?
    ORDER BY j.tanggal, j.jam_mulai");
mysqli_stmt_bind_param($stmt, "ss", $kata, $kata);
mysqli_stmt_execute($stmt);
$data = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TugasKu - Jadwal</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    :root {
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
      border-radius: 0;
      padding: 0.5rem 1rem;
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

    .modal-hapus {
      border: 2px solid #000;
      border-radius: 30px;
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
    <div class="d-flex justify-content-between align-items-start mb-3">
      <h2 class="fw-normal">Jadwal Belajar</h2>
      <a href="tambah_jadwal.php" class="btn btn-primary">+ Tambah Jadwal</a>
    </div>

    <form class="d-flex mt-3 mb-4" role="search" method="GET" action="Jadwal.php" style="max-width: 900px;">
      <input class="form-control me-2" type="search" name="cari" value="<?= htmlspecialchars($cari) ?>" placeholder="Cari Jadwal Belajar..." aria-label="Cari jadwal">
      <button class="btn btn-primary" type="submit" aria-label="Cari">
        <i class="bi bi-search"></i>
      </button>
    </form>

<div class="container-fluid my-4 px-6">
      <div class="card rounded-3 border overflow-hidden">
        <table class="table text-center align-middle mb-0">
          <thead style="--bs-table-bg: #f1f4f9; --bs-table-color: #212529;">
          <tr>
            <th>Hari</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Matkul</th>
            <th>Topik</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($data) === 0): ?>
            <tr>
              <td colspan="6">Belum ada data jadwal.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($data as $j): ?>
              <tr>
                <td class="py-3"><?= htmlspecialchars($j["hari"]) ?></td>
                <td class="py-3"><?= $j["tanggal"] ? date("d/m/Y", strtotime($j["tanggal"])) : "-" ?></td>
                <td class="py-3"><?= substr($j["jam_mulai"], 0, 5) ?> - <?= substr($j["jam_selesai"], 0, 5) ?></td>
                <td class="py-3"><?= htmlspecialchars($j["nama_matkul"] ?? "-") ?></td>
                <td class="py-3"><?= nl2br(htmlspecialchars($j["topik"] ?? "")) ?></td>
                <td class="py-3">
                  <div class="d-flex justify-content-center gap-2">
                    <a href="edit jadwal.php?id=<?= (int) $j["id"] ?>" class="btn btn-secondary">Edit</a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus" data-id="<?= (int) $j["id"] ?>">Hapus</button>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </main>

  <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-hapus">
        <div class="modal-body text-center py-5 px-4">
          <h4 class="mb-4" id="judulHapus">Hapus Jadwal</h4>
          <p class="small mb-4">Apa kamu yakin ingin menghapus jadwal ini?</p>

          <div class="d-flex justify-content-center gap-5">
            <button type="button" class="btn btn-light border border-dark btn-sm px-4" data-bs-dismiss="modal">Batal</button>
            <form action="hapus_jadwal.php" method="POST">
              <input type="hidden" name="id" id="hapus-id">
              <button type="submit" class="btn btn-danger btn-sm px-4">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Saat modal dibuka, isi id sesuai tombol Hapus yang diklik
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
      document.getElementById('hapus-id').value = event.relatedTarget.getAttribute('data-id');
    });
  </script>
</body>
</html>