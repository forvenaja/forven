<?php
/**
 * Halaman profil untuk siswa.
 * Menampilkan data diri dan daftar nilai berdasarkan NIS yang tersimpan di session.
 */

// Selalu mulai sesi di paling atas halaman
session_start();

// 1. KEAMANAN: Pastikan siswa sudah login dengan memeriksa session
if (!isset($_SESSION['nis'])) {
    // Jika belum login, alihkan ke halaman login
    header('Location: login.php');
    exit(); // Hentikan eksekusi skrip
}

// Sertakan file konfigurasi database
include 'config.php';

// Inisialisasi variabel untuk menampung data
$data_siswa = null;
$nilai_list = [];
$nis = $_SESSION['nis'];

// 2. PENGAMBILAN DATA: Lakukan semua query di sini
try {
    // Ambil data siswa beserta nama wali kelasnya dengan JOIN
    $stmt_siswa = $pdo->prepare(
        "SELECT s.*, g.nama_guru 
         FROM siswa s 
         LEFT JOIN guru g ON s.id_guru = g.id_guru 
         WHERE s.nis = :nis"
    );
    $stmt_siswa->execute([':nis' => $nis]);
    $data_siswa = $stmt_siswa->fetch(PDO::FETCH_ASSOC);

    // Jika data siswa ditemukan, lanjutkan mengambil data nilai
    if ($data_siswa) {
        $stmt_nilai = $pdo->prepare(
           "SELECT m.nama_mapel, n.uts, n.uas, n.tugas, n.na, n.grade 
            FROM nilai n
            JOIN mapel m ON n.id_mapel = m.id_mapel
            WHERE n.id_siswa = :id_siswa 
            ORDER BY m.nama_mapel ASC"
        );
        $stmt_nilai->execute([':id_siswa' => $data_siswa['id_siswa']]);
        $nilai_list = $stmt_nilai->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {
    // 3. PENANGANAN ERROR: Tangani jika ada masalah dengan database
    die("Terjadi kesalahan saat mengambil data dari database: " . $e->getMessage());
}

// Fungsi bantuan untuk badge grade, diletakkan di sini agar tidak mengubah logika utama
function getGradeBadge($grade) {
    $badge_class = 'bg-secondary'; // Default
    switch ($grade) {
        case 'A': $badge_class = 'bg-success'; break;
        case 'B': $badge_class = 'bg-primary'; break;
        case 'C': $badge_class = 'bg-warning text-dark'; break;
        case 'D': $badge_class = 'bg-danger'; break;
        case 'E': $badge_class = 'bg-dark'; break;
    }
    return "<span class='badge fs-6 {$badge_class}'>{$grade}</span>";
}

?>
<!-- BAGIAN TAMPILAN (VIEW) - DESAIN ULANG -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - <?= htmlspecialchars($data_siswa['nama_siswa'] ?? 'Siswa'); ?></title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            background-color: #fff;
        }
        .profile-card {
            border-radius: 1rem;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
            background: linear-gradient(135deg, #6f42c1, #0d6efd);
            color: white;
        }
        .profile-picture {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid rgba(255,255,255,0.8);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            object-fit: cover;
        }
        .info-item {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
        }
        .info-item .label {
            font-size: 0.8rem;
            opacity: 0.8;
        }
        .info-item .value {
            font-size: 1rem;
            font-weight: 600;
        }
        .modal-header {
             background-color: #0d6efd;
             color: white;
        }
        .modal-header .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#"><i class="bi bi-book-half"></i> Portal Akademik</a>
        <a href="logout.php" class="btn btn-outline-danger d-flex align-items-center"><i class="bi bi-box-arrow-right me-2"></i> Logout</a>
      </div>
    </nav>

    <main class="container mt-4 mb-5">

        <?php if ($data_siswa): ?>
            <!-- Pesan Selamat Datang -->
            <div class="mb-4">
                <h3 class="fw-semibold">Selamat Datang, <?= htmlspecialchars(explode(' ', $data_siswa['nama_siswa'])[0]); ?>!</h3>
                <p class="text-muted">Ini adalah dasbor akademik pribadimu.</p>
            </div>

            <!-- Kartu Pelajar Digital -->
            <div class="profile-card p-4">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center">
                        <img src="https://via.placeholder.com/150" alt="Foto Profil" class="profile-picture mb-3 mb-md-0">
                    </div>
                    <div class="col-md-9">
                        <h2 class="fw-bold mb-1"><?= htmlspecialchars($data_siswa['nama_siswa']); ?></h2>
                        <p class="fs-5 mb-4">Siswa Aktif - Kelas <?= htmlspecialchars($data_siswa['kelas']); ?></p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="label">Nomor Induk Siswa (NIS)</div>
                                    <div class="value"><?= htmlspecialchars($data_siswa['nis']); ?></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="label">Jenis Kelamin</div>
                                    <div class="value"><?= $data_siswa['jk'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?></div>
                                </div>
                            </div>
                             <div class="col-md-6">
                                <div class="info-item">
                                    <div class="label">Wali Kelas</div>
                                    <div class="value"><i class="bi bi-person-check-fill"></i> <?= htmlspecialchars($data_siswa['nama_guru'] ?? 'Belum Ditentukan'); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tombol Aksi -->
            <div class="card mt-4">
                <div class="card-body text-center">
                    <h5 class="card-title">Rapor Nilai</h5>
                    <p class="card-text text-muted">Lihat rincian nilai akademik Anda untuk semua mata pelajaran.</p>
                     <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#detailNilaiModal">
                        <i class="bi bi-file-earmark-text-fill me-2"></i>Buka Rincian Nilai
                    </button>
                </div>
            </div>

            <!-- Modal Detail Nilai -->
            <div class="modal fade" id="detailNilaiModal" tabindex="-1" aria-labelledby="detailNilaiModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="detailNilaiModalLabel"><i class="bi bi-journal-text"></i> Rapor Nilai Akademik</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Mata Pelajaran</th>
                                <th scope="col" class="text-center">UTS</th>
                                <th scope="col" class="text-center">UAS</th>
                                <th scope="col" class="text-center">Tugas</th>
                                <th scope="col" class="text-center">Nilai Akhir</th>
                                <th scope="col" class="text-center">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($nilai_list)): ?>
                                <tr><td colspan="6" class="text-center fst-italic py-4">Belum ada data nilai yang diinput.</td></tr>
                            <?php else: ?>
                                <?php foreach ($nilai_list as $nilai): ?>
                                    <tr>
                                        <td class="fw-medium"><?= htmlspecialchars($nilai['nama_mapel']); ?></td>
                                        <td class="text-center"><?= htmlspecialchars($nilai['uts']); ?></td>
                                        <td class="text-center"><?= htmlspecialchars($nilai['uas']); ?></td>
                                        <td class="text-center"><?= htmlspecialchars($nilai['tugas']); ?></td>
                                        <td class="text-center fw-bold fs-5 text-primary"><?= htmlspecialchars($nilai['na']); ?></td>
                                        <td class="text-center"><?= getGradeBadge($nilai['grade']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                  </div>
                  <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                  </div>
                </div>
              </div>
            </div>

        <?php else: ?>
            <div class="alert alert-danger text-center" role="alert">
                <h4 class="alert-heading">Data Tidak Ditemukan!</h4>
                <p>Data siswa dengan NIS <strong><?= htmlspecialchars($nis); ?></strong> tidak dapat ditemukan. Silakan hubungi administrator sekolah.</p>
            </div>
        <?php endif; ?>
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>