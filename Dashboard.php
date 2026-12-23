<?php
include 'koneksi.php';

// Zona waktu WIB supaya "hari ini" sesuai jam lokal
date_default_timezone_set("Asia/Jakarta");

// Ubah 2026-10-10 menjadi "10/10/2026"
function tgl($d)
{
  $t = strtotime($d);
  return $t ? date("d/m/Y", $t) : "-";
}
$hari_nav = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
$bulan_nav = [1 => "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
$waktu_nav = new DateTime("now", new DateTimeZone("Asia/Jakarta"));
$tgl_navbar = $hari_nav[(int) $waktu_nav->format("w")] . ", "
  . $waktu_nav->format("j") . " "
  . $bulan_nav[(int) $waktu_nav->format("n")] . " "
  . $waktu_nav->format("Y");

$warna_prioritas = ["Tinggi" => "danger", "Sedang" => "warning", "Rendah" => "success"];

// Jumlah tugas (hitungan "belum selesai" sama seperti di halaman Rekap: status selain Selesai)
$ringkas = mysqli_fetch_assoc(mysqli_query(
  $koneksi,
  "SELECT COUNT(*) AS total,
            COALESCE(SUM(status <> 'Selesai'), 0) AS belum,
            COALESCE(SUM(status = 'Selesai'), 0) AS selesai
     FROM tugas"
));

// 5 tugas terdekat yang belum selesai, diurutkan dari deadline paling dekat
$tugas_terdekat = mysqli_fetch_all(mysqli_query(
  $koneksi,
  "SELECT t.id, t.nama_tugas, t.deadline, t.prioritas, m.matkul
     FROM tugas t LEFT JOIN mata_kuliah m ON m.id = t.id_matkul
     WHERE t.status <> 'Selesai'
     ORDER BY t.deadline ASC
     LIMIT 5"
), MYSQLI_ASSOC);

// Jadwal hari ini (nama hari disamakan dengan isi kolom jadwal.hari)
$nama_hari = [1 => "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];
$hari_ini = $nama_hari[(int) date("N")];

$stmt = mysqli_prepare(
  $koneksi,
  "SELECT j.jam_mulai, j.jam_selesai, j.topik, m.matkul AS nama_matkul
     FROM jadwal j LEFT JOIN mata_kuliah m ON m.id = j.id_matkul
     WHERE j.hari = ?
     ORDER BY j.jam_mulai"
);
mysqli_stmt_bind_param($stmt, "s", $hari_ini);
mysqli_stmt_execute($stmt);
$jadwal_hari_ini = mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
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
        <a class="nav-link active text-start px-3 d-flex align-items-center gap-2" href="Dashboard.php"
          aria-current="page">
          <i class="bi bi-house-door-fill"></i>Beranda</a>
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
    <h1 class="fw-normal">Halo, Mahasiswa</h1>
    <p class="text-secondary mb-0"><?= $tgl_navbar ?></p>


    <section>
      <div class="container-fluid my-5 px-5">
        <div class="row g-5 mb-4">
          <div class="col-md-4">

            <div class="card rounded-4 border shadow-sm h-100">
              <div class="card-body d-flex align-items-center gap-3 p-4">
                <div
                  class="rounded-3 bg-primary-subtle text-primary-emphasis d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                  style="width: 52px; height: 52px;">
                  <i class="bi bi-journal-text"></i>
                </div>
                <div>
                  <h2 class="fs-2 fw-bold lh-1 mb-1"><?= (int) $ringkas["total"] ?></h2>
                  <p class="mb-0 text-secondary">Total Tugas</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card rounded-4 border shadow-sm h-100">
              <div class="card-body d-flex align-items-center gap-3 p-4">
                <div
                  class="rounded-3 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                  style="width: 52px; height: 52px;">
                  <i class="bi bi-clock-history"></i>
                </div>
                <div>
                  <h2 class="fs-2 fw-bold lh-1 mb-1"><?= (int) $ringkas["belum"] ?></h2>
                  <p class="mb-0 text-secondary">Belum Selesai</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card rounded-4 border shadow-sm h-100">
              <div class="card-body d-flex align-items-center gap-3 p-4">
                <div
                  class="rounded-3 bg-success-subtle text-success-emphasis d-flex align-items-center justify-content-center fs-4 flex-shrink-0"
                  style="width: 52px; height: 52px;">
                  <i class="bi bi-check-circle"></i>
                </div>
                <div>
                  <h2 class="fs-2 fw-bold lh-1 mb-1"><?= (int) $ringkas["selesai"] ?></h2>
                  <p class="mb-0 text-secondary">Selesai</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>


      <div class="row g-5">
        <div class="col-md-6">
          <div class="card rounded-4 border shadow-sm  overflow-hidden">
            <div class="card-header bg-white fw-semibold fs-5 px-4 py-3">Tugas Terdekat</div>
            <div class="card-body p-3">
              <?php if (count($tugas_terdekat) === 0): ?>
                <div class="text-secondary text-center py-5">Tidak ada tugas yang belum selesai.</div>
              <?php else: ?>
                <div class="d-grid gap-2">
                  <?php foreach ($tugas_terdekat as $t): ?>
                    <?php
                    $sisa_hari = (strtotime($t["deadline"]) - strtotime("today")) / 86400;
                    $dekat_deadline = $sisa_hari >= 0 && $sisa_hari <= 3;
                    $lewat_deadline = $sisa_hari < 0;
                    ?>
                    <div class="border rounded-3 px-3 py-3 d-flex justify-content-between align-items-center gap-3">
                      <div>
                        <a href="detail_tugas.php?id=<?= (int) $t["id"] ?>"
                          class="fw-semibold fs-5 text-dark text-decoration-none"><?= htmlspecialchars($t["nama_tugas"]) ?></a>
                        <div class="small text-secondary">
                          <?= htmlspecialchars($t["matkul"] ?? "-") ?> &middot; <i class="bi bi-calendar-event"></i>
                          <?= tgl($t["deadline"]) ?>
                        </div>
                      </div>
                      <div class="d-flex gap-2">
                        <?php if ($lewat_deadline): ?>
                          <span class="badge rounded-pill text-bg-danger">Lewat Deadline</span>
                        <?php elseif ($dekat_deadline): ?>
                          <span class="badge rounded-pill text-bg-danger">Deadline</span>
                        <?php endif; ?>
                        <span
                          class="badge rounded-pill text-bg-<?= $warna_prioritas[$t["prioritas"]] ?? "secondary" ?>"><?= htmlspecialchars($t["prioritas"]) ?></span>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <div class="col-md-6">
          <div class="card rounded-3 border shadow-sm  overflow-hidden">
            <div class="card-header bg-white fw-semibold fs-5 px-4 py-3">Jadwal Hari Ini (<?= $hari_ini ?>)</div>
            <div class="card-body p-3">
              <?php if (count($jadwal_hari_ini) === 0): ?>
                <div class="text-secondary text-center py-5">Tidak ada jadwal belajar hari ini (<?= $hari_ini ?>).</div>
              <?php else: ?>
                <div class="d-grid gap-2">
                  <?php foreach ($jadwal_hari_ini as $j): ?>
                    <div class="border rounded-3 px-3 py-3 d-flex justify-content-between align-items-center gap-3">
                      <div class="fw-semibold fs-5"><?= htmlspecialchars($j["nama_matkul"] ?? "-") ?></div>
                      <div class="small text-secondary">
                        <i class="bi bi-clock"></i> <?= substr($j["jam_mulai"], 0, 5) ?> -
                        <?= substr($j["jam_selesai"], 0, 5) ?>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>