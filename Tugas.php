<?php
include 'koneksi.php';

// Ubah 2026-10-10 menjadi "10 Okt 2026"
function tgl($d) {
    $t = strtotime($d);
    return $t ? date("d/m/Y", $t) : "-";
}

// Warna card dan badge sesuai prioritas / status
$warna_prioritas = ["Tinggi" => "danger", "Sedang" => "warning", "Rendah" => "success"];
$warna_status = ["Belum dikerjakan" => "warning", "Sedang dikerjakan" => "primary", "Selesai" => "success"];

// Daftar tugas beserta nama mata kuliahnya (yang Selesai ditaruh paling bawah)
$data = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT t.id, t.nama_tugas, t.id_matkul, t.deadline, t.prioritas, t.status, m.matkul, m.kode
     FROM tugas t LEFT JOIN mata_kuliah m ON m.id = t.id_matkul
     ORDER BY (t.status = 'Selesai') ASC, t.deadline ASC"), MYSQLI_ASSOC);

// Pilihan filter mata kuliah diambil dari tabel mata_kuliah (otomatis ikut bertambah)
$daftar_matkul = mysqli_fetch_all(mysqli_query($koneksi,
    "SELECT id,kode, matkul FROM mata_kuliah ORDER BY matkul"), MYSQLI_ASSOC);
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

    <div class="d-flex justify-content-between align-items-start mb-3">
      <h2 class="fw-normal">Tugas</h2>
      <a href="tambah_tugas.php" class="btn btn-primary">+ Tambah Tugas</a>
    </div>

    <form class="d-flex mt-3 mb-4" role="search" id="formCari" style="max-width: 900px;">
      <input class="form-control me-2" type="search" id="inputCari" placeholder="Cari nama tugas..." aria-label="Cari tugas">
      <button class="btn btn-primary" type="submit" aria-label="Cari">
        <i class="bi bi-search"></i>
      </button>
    </form>

    <div class="d-flex flex-wrap gap-3 align-items-start mb-3">

      <div class="dropdown" data-filter="matkul">
        <button class="btn bg-white border border-2 dropdown-toggle" style="width: 289px; max-width: 100%;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="label-filter">Semua Mata Kuliah</span>
        </button>
        <ul class="dropdown-menu w-100">
          <li><a class="dropdown-item active" href="#" data-value="">Semua Mata Kuliah</a></li>
          <?php foreach ($daftar_matkul as $mk): ?>
            <li><a class="dropdown-item" href="#" data-value="<?= (int) $mk["id"] ?>"><?= htmlspecialchars($mk["kode"]) ?> - <?= htmlspecialchars($mk["matkul"]) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="dropdown" data-filter="prioritas">
        <button class="btn bg-white border border-2 dropdown-toggle" style="width: 289px; max-width: 100%;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="label-filter">Semua Prioritas</span>
        </button>
        <ul class="dropdown-menu w-100">
          <li><a class="dropdown-item active" href="#" data-value="">Semua Prioritas</a></li>
          <li><a class="dropdown-item" href="#" data-value="Tinggi">Tinggi</a></li>
          <li><a class="dropdown-item" href="#" data-value="Sedang">Sedang</a></li>
          <li><a class="dropdown-item" href="#" data-value="Rendah">Rendah</a></li>
        </ul>
      </div>

      <div class="dropdown" data-filter="status">
        <button class="btn bg-white border border-2 dropdown-toggle" style="width: 289px; max-width: 100%;" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="label-filter">Semua Status</span>
        </button>
        <ul class="dropdown-menu w-100">
          <li><a class="dropdown-item active" href="#" data-value="">Semua Status</a></li>
          <li><a class="dropdown-item" href="#" data-value="Belum dikerjakan">Belum dikerjakan</a></li>
          <li><a class="dropdown-item" href="#" data-value="Sedang dikerjakan">Sedang dikerjakan</a></li>
          <li><a class="dropdown-item" href="#" data-value="Selesai">Selesai</a></li>
        </ul>
      </div>

    </div>

    <?php if (count($data) === 0): ?>
      <div class="text-center text-secondary py-5">Belum ada tugas.</div>
    <?php endif; ?>

    <?php foreach ($data as $t): ?>
      <div class="card shadow border-0 border-start border-<?= $warna_prioritas[$t["prioritas"]] ?? "secondary" ?> border-5 mb-4 kartu-tugas"
           data-nama="<?= htmlspecialchars(mb_strtolower($t["nama_tugas"])) ?>"
           data-matkul="<?= (int) $t["id_matkul"] ?>"
           data-prioritas="<?= htmlspecialchars($t["prioritas"]) ?>"
           data-status="<?= htmlspecialchars($t["status"]) ?>">
        <div class="card-body px-4 py-4">
          <div class="row align-items-center g-3">

            <div class="col-xl-7">
              <h4 class="fw-bold fs-4 mb-2"><?= htmlspecialchars($t["nama_tugas"]) ?></h4>

              <div class="d-flex flex-wrap gap-4 text-secondary">
                <span><i class="bi bi-book me-2"></i><?= htmlspecialchars($t["kode"] ?? "-") ?> - <?= htmlspecialchars($t["matkul"] ?? "-") ?></span>
                <span><i class="bi bi-calendar-event me-2"></i><?= tgl($t["deadline"]) ?></span>
              </div>

              <div class="mt-3">
                <span class="badge text-bg-<?= $warna_prioritas[$t["prioritas"]] ?? "secondary" ?> fs-6 fw-semibold px-3 py-2 me-2"><?= htmlspecialchars($t["prioritas"]) ?></span>
                <span class="badge text-bg-<?= $warna_status[$t["status"]] ?? "secondary" ?> fs-6 fw-semibold px-3 py-2"><?= htmlspecialchars($t["status"]) ?></span>
              </div>
            </div>

            <div class="col-xl-5">
              <div class="d-flex flex-wrap gap-2 justify-content-xl-end">
                <a href="detail_tugas.php?id=<?= (int) $t["id"] ?>" class="btn btn-primary px-4 py-2">Detail</a>
                <a href="edit_tugas.php?id=<?= (int) $t["id"] ?>" class="btn btn-secondary px-4 py-2">Edit</a>
                <button type="button" class="btn btn-danger px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalHapus" data-id="<?= (int) $t["id"] ?>">Hapus</button>
              </div>
            </div>

          </div>
        </div>
      </div>
    <?php endforeach; ?>

    <!-- Muncul kalau pencarian / filter tidak menemukan hasil -->
    <div id="kosongFilter" class="text-center text-secondary py-5 d-none">
      Tidak ada tugas yang sesuai dengan pencarian atau filter.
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
    const kartu = document.querySelectorAll('.kartu-tugas');
    const inputCari = document.getElementById('inputCari');
    const kosongFilter = document.getElementById('kosongFilter');
    const filter = { matkul: '', prioritas: '', status: '' };

    // Tampilkan kartu yang cocok dengan kata kunci DAN ketiga filter
    function terapkan() {
      const kata = inputCari.value.trim().toLowerCase();
      let tampil = 0;

      kartu.forEach(function (k) {
        const cocok =
          k.dataset.nama.includes(kata) &&
          (filter.matkul === '' || k.dataset.matkul === filter.matkul) &&
          (filter.prioritas === '' || k.dataset.prioritas === filter.prioritas) &&
          (filter.status === '' || k.dataset.status === filter.status);

        k.classList.toggle('d-none', !cocok);
        if (cocok) tampil++;
      });

      kosongFilter.classList.toggle('d-none', kartu.length === 0 || tampil > 0);
    }

    // Pencarian: langsung saat mengetik, tombol kaca pembesar tidak memuat ulang halaman
    inputCari.addEventListener('input', terapkan);
    document.getElementById('formCari').addEventListener('submit', function (e) {
      e.preventDefault();
      terapkan();
    });

    // Dropdown filter
    document.querySelectorAll('.dropdown[data-filter]').forEach(function (dd) {
      dd.querySelectorAll('.dropdown-item').forEach(function (item) {
        item.addEventListener('click', function (e) {
          e.preventDefault();
          filter[dd.dataset.filter] = item.dataset.value;
          dd.querySelector('.label-filter').textContent = item.textContent;
          dd.querySelectorAll('.dropdown-item').forEach(function (i) { i.classList.remove('active'); });
          item.classList.add('active');
          terapkan();
        });
      });
    });

    // Saat modal hapus dibuka, isi id sesuai tombol Hapus yang diklik
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function (event) {
      document.getElementById('hapus-id').value = event.relatedTarget.getAttribute('data-id');
    });
  </script>
</body>
</html>