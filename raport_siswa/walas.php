<?php
/**
 * Halaman Dashboard untuk Wali Kelas.
 * Menampilkan daftar siswa perwalian dan mengelola nilai mereka dengan fitur pencarian.
 */

// Selalu mulai sesi di baris paling atas
session_start();

// Keamanan: Pastikan guru sudah login
if (!isset($_SESSION['id_guru'])) {
    header('Location: login_guru.php'); // Arahkan ke login guru jika belum
    exit();
}

// Sertakan file konfigurasi database
include 'config.php';

// --- FUNGSI BANTUAN ---

function hitungNilai(int $uts, int $uas, int $tugas): array {
    $na = round(($uts + $uas + $tugas) / 3, 2);
    if ($na >= 90) $grade = 'A';
    elseif ($na >= 80) $grade = 'B';
    elseif ($na >= 70) $grade = 'C';
    elseif ($na >= 50) $grade = 'D';
    else $grade = 'E';
    return ['na' => $na, 'grade' => $grade];
}

function getGradeBadge($grade) {
    $badge_class = 'bg-secondary';
    switch ($grade) {
        case 'A': $badge_class = 'bg-success'; break;
        case 'B': $badge_class = 'bg-primary'; break;
        case 'C': $badge_class = 'bg-warning text-dark'; break;
        case 'D': $badge_class = 'bg-danger'; break;
        case 'E': $badge_class = 'bg-dark'; break;
    }
    return "<span class='badge {$badge_class}'>{$grade}</span>";
}


// --- LOGIKA PEMROSESAN FORM ---
$id_guru = $_SESSION['id_guru'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Proses form TAMBAH NILAI
    if (isset($_POST['tambah_nilai'])) {
        $id_siswa = $_POST['id_siswa'];
        $id_mapel = $_POST['id_mapel'];
        $uts = (int)$_POST['uts'];
        $uas = (int)$_POST['uas'];
        $tugas = (int)$_POST['tugas'];

        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM nilai WHERE id_siswa = ? AND id_mapel = ?");
        $stmt_check->execute([$id_siswa, $id_mapel]);
        if ($stmt_check->fetchColumn() > 0) {
            $_SESSION['pesan_error'] = "Gagal: Nilai untuk mata pelajaran ini sudah ada.";
        } else {
            $hasil_nilai = hitungNilai($uts, $uas, $tugas);
            try {
                $stmt = $pdo->prepare("INSERT INTO nilai (id_siswa, id_mapel, uts, uas, tugas, na, grade) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id_siswa, $id_mapel, $uts, $uas, $tugas, $hasil_nilai['na'], $hasil_nilai['grade']]);
                $_SESSION['pesan_sukses'] = "Nilai berhasil ditambahkan.";
            } catch (PDOException $e) {
                $_SESSION['pesan_error'] = "Gagal menambahkan nilai: " . $e->getMessage();
            }
        }
    }

    // Proses form UPDATE NILAI
    if (isset($_POST['update_nilai'])) {
        $id_nilai = $_POST['id_nilai'];
        $uts = (int)$_POST['uts'];
        $uas = (int)$_POST['uas'];
        $tugas = (int)$_POST['tugas'];

        $hasil_nilai = hitungNilai($uts, $uas, $tugas);
        try {
            $stmt = $pdo->prepare("UPDATE nilai SET uts = ?, uas = ?, tugas = ?, na = ?, grade = ? WHERE id_nilai = ?");
            $stmt->execute([$uts, $uas, $tugas, $hasil_nilai['na'], $hasil_nilai['grade'], $id_nilai]);
            $_SESSION['pesan_sukses'] = "Nilai berhasil diperbarui.";
        } catch (PDOException $e) {
            $_SESSION['pesan_error'] = "Gagal memperbarui nilai: " . $e->getMessage();
        }
    }
    
    header('Location: walas.php');
    exit();
}


// --- PENGAMBILAN DATA UNTUK TAMPILAN ---
try {
    $stmt_guru = $pdo->prepare("SELECT nama_guru FROM guru WHERE id_guru = ?");
    $stmt_guru->execute([$id_guru]);
    $guru = $stmt_guru->fetch(PDO::FETCH_ASSOC);

    $stmt_siswa = $pdo->prepare("SELECT id_siswa, nis, nama_siswa, kelas FROM siswa WHERE id_guru = :id_guru ORDER BY nama_siswa ASC");
    $stmt_siswa->execute([':id_guru' => $id_guru]);
    $siswa_list = $stmt_siswa->fetchAll(PDO::FETCH_ASSOC);

    $mapel_list = $pdo->query("SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: Tidak dapat mengambil data dari database. " . $e->getMessage());
}

?>
<!-- BAGIAN TAMPILAN (VIEW) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Wali Kelas - <?= htmlspecialchars($guru['nama_guru'] ?? 'Guru'); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { background-color: #f0f2f5; font-family: 'Poppins', sans-serif; }
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); background-color: #ffffff; }
        .stat-card { border: none; border-radius: 0.75rem; box-shadow: 0 4px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
        .stat-card .card-body { display: flex; align-items: center; }
        .stat-card i { font-size: 2.5rem; padding: 1rem; border-radius: 50%; color: white; }
        .student-card { border: none; border-radius: 0.75rem; box-shadow: 0 4px 15px rgba(0,0,0,0.08); transition: all 0.3s ease; }
        .student-card:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.12); transform: translateY(-5px); }
        .modal-header { background-color: #0d6efd; color: white; }
        .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#"><i class="bi bi-person-workspace"></i> Dashboard Wali Kelas</a>
        <div class="d-flex align-items-center">
            <span class="navbar-text me-3">Selamat datang, <strong><?= htmlspecialchars($guru['nama_guru'] ?? 'Guru'); ?></strong></span>
            <a href="logout.php" class="btn btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
      </div>
    </nav>

    <main class="container mt-4 mb-5">
        
        <!-- Notifikasi -->
        <?php if (isset($_SESSION['pesan_sukses'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i> <?= htmlspecialchars($_SESSION['pesan_sukses']); ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
            <?php unset($_SESSION['pesan_sukses']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['pesan_error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i> <?= htmlspecialchars($_SESSION['pesan_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
            <?php unset($_SESSION['pesan_error']); ?>
        <?php endif; ?>

        <!-- Kartu Statistik -->
        <div class="row g-4 mb-4">
            <div class="col-md-6"><div class="card stat-card"><div class="card-body"><i class="bi bi-people-fill bg-primary me-4"></i><div><h5 class="card-title fw-bold"><?= count($siswa_list); ?> Siswa</h5><p class="card-text text-muted mb-0">Total siswa dalam perwalian.</p></div></div></div></div>
            <div class="col-md-6"><div class="card stat-card"><div class="card-body"><i class="bi bi-book-fill bg-success me-4"></i><div><h5 class="card-title fw-bold"><?= count($mapel_list); ?> Mata Pelajaran</h5><p class="card-text text-muted mb-0">Total mata pelajaran tersedia.</p></div></div></div></div>
        </div>
        
        <!-- === BAGIAN BARU: Judul dan Kotak Pencarian === -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-semibold mb-0">Daftar Siswa Perwalian</h3>
            <div class="w-50">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="searchInput" class="form-control" placeholder="Cari nama siswa...">
                </div>
            </div>
        </div>
        <!-- === AKHIR BAGIAN BARU === -->

        <!-- Daftar Siswa -->
        <div class="row g-4" id="studentListContainer">
            <?php if (empty($siswa_list)): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center"><i class="bi bi-info-circle-fill me-2"></i> Anda belum memiliki siswa perwalian.</div>
                </div>
            <?php else: ?>
                <?php foreach ($siswa_list as $siswa): ?>
                    <!-- PENAMBAHAN KELAS "student-item-wrapper" untuk target JS -->
                    <div class="col-md-6 col-lg-4 student-item-wrapper"> 
                        <div class="card student-card h-100">
                            <div class="card-body text-center d-flex flex-column">
                                <img src="https://via.placeholder.com/100" class="rounded-circle mx-auto mb-3" alt="Foto Siswa">
                                <h5 class="card-title fw-bold"><?= htmlspecialchars($siswa['nama_siswa']); ?></h5>
                                <p class="text-muted mb-2">NIS: <?= htmlspecialchars($siswa['nis']); ?></p>
                                <p class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill align-self-center mb-3">Kelas: <?= htmlspecialchars($siswa['kelas']); ?></p>
                                <div class="mt-auto">
                                    <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#detailModal-<?= $siswa['id_siswa']; ?>">
                                        <i class="bi bi-pencil-square me-1"></i> Kelola Nilai
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                 <!-- === BAGIAN BARU: Pesan "Tidak Ditemukan" untuk Pencarian === -->
                <div id="noResultsMessage" class="col-12 text-center" style="display: none;">
                    <div class="alert alert-warning">
                        <i class="bi bi-emoji-frown-fill me-2"></i> Siswa dengan nama tersebut tidak ditemukan.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- KUMPULAN MODAL (Tidak ada perubahan di sini) -->
    <?php foreach ($siswa_list as $siswa): ?>
        <!-- Modal Detail & Edit Nilai -->
        <div class="modal fade" id="detailModal-<?= $siswa['id_siswa']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clipboard2-data-fill me-2"></i>Kelola Nilai: <strong><?= htmlspecialchars($siswa['nama_siswa']); ?></strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th width="15%">UTS</th>
                            <th width="15%">UAS</th>
                            <th width="15%">Tugas</th>
                            <th class="text-center">Nilai Akhir</th>
                            <th class="text-center">Grade</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $stmt_nilai = $pdo->prepare("SELECT n.*, m.nama_mapel FROM nilai n JOIN mapel m ON n.id_mapel = m.id_mapel WHERE n.id_siswa = ? ORDER BY m.nama_mapel");
                    $stmt_nilai->execute([$siswa['id_siswa']]);
                    $nilai_list = $stmt_nilai->fetchAll(PDO::FETCH_ASSOC);
                    $mapel_sudah_dinilai = array_column($nilai_list, 'id_mapel');
                    if (empty($nilai_list)): ?>
                        <tr><td colspan="7" class="text-center fst-italic py-4">Belum ada data nilai untuk siswa ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($nilai_list as $nilai): ?>
                            <form method="POST">
                                <tr>
                                    <input type="hidden" name="id_nilai" value="<?= $nilai['id_nilai']; ?>">
                                    <td class="fw-medium"><?= htmlspecialchars($nilai['nama_mapel']); ?></td>
                                    <td><input type="number" name="uts" value="<?= $nilai['uts']; ?>" class="form-control" required min="0" max="100"></td>
                                    <td><input type="number" name="uas" value="<?= $nilai['uas']; ?>" class="form-control" required min="0" max="100"></td>
                                    <td><input type="number" name="tugas" value="<?= $nilai['tugas']; ?>" class="form-control" required min="0" max="100"></td>
                                    <td class="text-center fw-bold fs-5 text-primary"><?= $nilai['na']; ?></td>
                                    <td class="text-center"><?= getGradeBadge($nilai['grade']); ?></td>
                                    <td class="text-center"><button type="submit" name="update_nilai" class="btn btn-warning btn-sm"><i class="bi bi-arrow-repeat"></i></button></td>
                                </tr>
                            </form>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahNilaiModal-<?= $siswa['id_siswa']; ?>"><i class="bi bi-plus-circle-fill me-1"></i> Tambah Nilai Baru</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal Tambah Nilai -->
        <div class="modal fade" id="tambahNilaiModal-<?= $siswa['id_siswa']; ?>" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <form method="POST">
              <div class="modal-content">
                  <div class="modal-header bg-success">
                    <h5 class="modal-title"><i class="bi bi-journal-plus me-2"></i>Tambah Nilai - <?= htmlspecialchars($siswa['nama_siswa']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Mata Pelajaran</label>
                        <select name="id_mapel" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                            <?php 
                                $mapel_tersedia = false;
                                foreach ($mapel_list as $mapel) {
                                    if (!in_array($mapel['id_mapel'], $mapel_sudah_dinilai)) {
                                        $mapel_tersedia = true;
                                        echo "<option value='{$mapel['id_mapel']}'>" . htmlspecialchars($mapel['nama_mapel']) . "</option>";
                                    }
                                }
                                if (!$mapel_tersedia) echo '<option value="" disabled>Semua mapel telah dinilai</option>';
                            ?>
                        </select>
                    </div>
                    <div class="row g-3">
                        <div class="col-4"><label class="form-label">Nilai UTS</label><input type="number" name="uts" class="form-control" required min="0" max="100"></div>
                        <div class="col-4"><label class="form-label">Nilai UAS</label><input type="number" name="uas" class="form-control" required min="0" max="100"></div>
                        <div class="col-4"><label class="form-label">Nilai Tugas</label><input type="number" name="tugas" class="form-control" required min="0" max="100"></div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="tambah_nilai" class="btn btn-success">Simpan Nilai</button>
                  </div>
              </div>
            </form>
          </div>
        </div>
    <?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- === BAGIAN BARU: JavaScript untuk Fitur Pencarian === -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const studentItems = document.querySelectorAll('.student-item-wrapper');
    const noResultsMessage = document.getElementById('noResultsMessage');

    searchInput.addEventListener('keyup', function() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        studentItems.forEach(item => {
            const studentName = item.querySelector('.card-title').textContent.toLowerCase();
            
            if (studentName.includes(searchTerm)) {
                item.style.display = 'block'; // Tampilkan item jika cocok
                visibleCount++;
            } else {
                item.style.display = 'none'; // Sembunyikan jika tidak cocok
            }
        });

        // Tampilkan pesan jika tidak ada hasil
        if (visibleCount === 0 && studentItems.length > 0) {
            noResultsMessage.style.display = 'block';
        } else {
            noResultsMessage.style.display = 'none';
        }
    });
});
</script>
<!-- === AKHIR BAGIAN BARU === -->

</body>
</html>