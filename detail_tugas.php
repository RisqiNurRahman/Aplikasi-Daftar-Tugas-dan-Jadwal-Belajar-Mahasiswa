<?php
include 'koneksi.php';

// Ubah 2026-10-10 menjadi "10/10/2026"
function tgl($d) {
    $t = strtotime($d);
    return $t ? date("d/m/Y", $t) : "-";
}

$warna_prioritas = ["Tinggi" => "danger", "Sedang" => "warning", "Rendah" => "success"];
$warna_status = ["Belum dikerjakan" => "warning", "Sedang dikerjakan" => "primary", "Selesai" => "success"];

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi,
    "SELECT t.id, t.nama_tugas, t.deskripsi, t.tanggal_diberikan, t.deadline, t.prioritas, t.status, m.matkul
     FROM tugas t LEFT JOIN mata_kuliah m ON m.id = t.id_matkul WHERE t.id = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$t = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$t) {
    header('Location: Tugas.php');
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

    .modal-hapus {
      border: 2px solid #000;
      border-radius: 30px;
    }

    /* Tampilan HP: sidebar pindah ke atas */
    @media (max-width: 767.98px) {
      .sidebar {
        position: static;
        width: 100%;
        height: auto;
      }
      .sidebar h4 {
        padding: 0.75rem 0 !important;
        margin-bottom: 0 !important;
      }
      .sidebar .nav {
        flex-direction: row !important;
        flex-wrap: wrap;
        justify-content: center;
      }
      .navbar-atas,
      .konten {
        margin-left: 0;
      }
      .konten {
        padding: 16px;
      }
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
    <h3 class="mb-4">Detail Tugas</h3>

    <div class="card">
      <div class="card-body px-4 py-4">

        <div class="d-flex justify-content-between align-items-start gap-3">
          <h3 class="fw-bold mb-3"><?= htmlspecialchars($t['nama_tugas']) ?></h3>
          <span class="badge text-bg-<?= $warna_prioritas[$t['prioritas']] ?? 'secondary' ?> fs-6 fw-semibold px-3 py-2"><?= htmlspecialchars($t['prioritas']) ?></span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
          <span class="badge text-bg-secondary fs-6 fw-semibold px-3 py-2"><?= htmlspecialchars($t['matkul'] ?? '-') ?></span>
          <span class="text-secondary"><?= tgl($t['deadline']) ?></span>
          <span class="badge text-bg-<?= $warna_status[$t['status']] ?? 'secondary' ?> fs-6 fw-semibold px-3 py-2"><?= htmlspecialchars($t['status']) ?></span>
        </div>
        <hr class="my-4">
        <h6 class="fw-bold">Deskripsi</h6>
        <p class="text-secondary mb-3"><?= trim((string) $t['deskripsi']) === '' ? '-' : nl2br(htmlspecialchars($t['deskripsi'])) ?></p>
      </div>
    </div>

    <div class="d-flex justify-content-between mt-4">
      <a href="Tugas.php" class="btn btn-outline-secondary px-4 py-2">Kembali</a>
      <div class="d-flex gap-2">
        <a href="edit_tugas.php?id=<?= (int) $t['id'] ?>" class="btn btn-secondary px-4 py-2">Edit</a>
        <button type="button" class="btn btn-danger px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalHapus">Hapus</button>
      </div>
    </div>
  </main>

  <div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content modal-hapus">
        <div class="modal-body text-center py-5 px-4">
          <h4 class="mb-4" id="judulHapus">Hapus Tugas</h4>
          <p class="small mb-4">Apa kamu yakin ingin menghapus tugas ini?</p>

          <div class="d-flex justify-content-center gap-5">
            <button type="button" class="btn btn-light border border-dark btn-sm px-4" data-bs-dismiss="modal">Batal</button>
            <form action="hapus_tugas.php" method="POST">
              <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm px-4">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>