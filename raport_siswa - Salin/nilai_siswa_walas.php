<?php
// Selalu mulai sesi di baris paling atas
session_start();

// Sertakan file konfigurasi untuk koneksi database
// Pastikan file config.php berisi koneksi PDO yang valid
include 'config.php';

// --- FUNGSI BANTUAN (HELPER FUNCTION) ---

/**
 * Menghitung nilai akhir (NA) dan grade berdasarkan komponen nilai.
 * @param int $uts Nilai UTS
 * @param int $uas Nilai UAS
 * @param int $tugas Nilai Tugas
 * @return array Mengembalikan array asosiatif yang berisi 'na' dan 'grade'.
 */
function hitungNilai(int $uts, int $uas, int $tugas): array
{
    $na = round(($uts + $uas + $tugas) / 3, 2);

    if ($na >= 90) {
        $grade = 'A';
    } elseif ($na >= 80) {
        $grade = 'B';
    } elseif ($na >= 70) {
        $grade = 'C';
    } elseif ($na >= 50) {
        $grade = 'D';
    } else {
        $grade = 'E';
    }

    return ['na' => $na, 'grade' => $grade];
}

// --- BAGIAN LOGIKA & PEMROSESAN FORM (CONTROLLER) ---

// Pastikan id_guru ada di session. Jika tidak, gunakan nilai default atau hentikan.
// Menggunakan '1' sebagai fallback jika session tidak ditemukan.
$id_guru = $_SESSION['id_guru'] ?? 1;

// Periksa apakah ada permintaan POST dari form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Proses form TAMBAH NILAI
    if (isset($_POST['tambah_nilai'])) {
        $id_siswa = $_POST['id_siswa'];
        $id_mapel = $_POST['id_mapel'];
        $uts = (int)$_POST['uts'];
        $uas = (int)$_POST['uas'];
        $tugas = (int)$_POST['tugas'];

        // Hitung nilai akhir dan grade menggunakan fungsi
        $hasil_nilai = hitungNilai($uts, $uas, $tugas);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO nilai (id_siswa, id_mapel, uts, uas, tugas, na, grade) 
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$id_siswa, $id_mapel, $uts, $uas, $tugas, $hasil_nilai['na'], $hasil_nilai['grade']]);
            
            $_SESSION['pesan_sukses'] = "Nilai siswa berhasil ditambahkan.";
        } catch (PDOException $e) {
            // Tangani error, misalnya jika nilai untuk mapel yang sama sudah ada
            $_SESSION['pesan_error'] = "Gagal menambahkan nilai. Error: " . $e->getMessage();
        }
    }

    // Proses form UPDATE NILAI
    if (isset($_POST['update_nilai'])) {
        $id_nilai = $_POST['id_nilai'];
        $uts = (int)$_POST['uts'];
        $uas = (int)$_POST['uas'];
        $tugas = (int)$_POST['tugas'];

        // Hitung ulang nilai akhir dan grade
        $hasil_nilai = hitungNilai($uts, $uas, $tugas);

        try {
            $stmt = $pdo->prepare(
                "UPDATE nilai SET uts = ?, uas = ?, tugas = ?, na = ?, grade = ? 
                 WHERE id_nilai = ?"
            );
            $stmt->execute([$uts, $uas, $tugas, $hasil_nilai['na'], $hasil_nilai['grade'], $id_nilai]);

            $_SESSION['pesan_sukses'] = "Nilai siswa berhasil diperbarui.";
        } catch (PDOException $e) {
            $_SESSION['pesan_error'] = "Gagal memperbarui nilai. Error: " . $e->getMessage();
        }
    }
    
    // Redirect untuk mencegah re-submit form saat halaman di-refresh
    header('Location: nilai_siswa_walas.php');
    exit();
}


// --- BAGIAN PENGAMBILAN DATA (MODEL) ---

try {
    // 1. Ambil daftar siswa yang menjadi perwalian guru yang sedang login
    $stmt_siswa = $pdo->prepare("SELECT id_siswa, nis, nama_siswa, kelas FROM siswa WHERE id_guru = :id_guru ORDER BY nama_siswa ASC");
    $stmt_siswa->execute([':id_guru' => $id_guru]);
    $siswa_list = $stmt_siswa->fetchAll(PDO::FETCH_ASSOC);

    // 2. Ambil semua data mata pelajaran untuk digunakan di form tambah nilai
    $mapel_list = $pdo->query("SELECT id_mapel, nama_mapel FROM mapel ORDER BY nama_mapel ASC")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Jika gagal mengambil data, hentikan eksekusi dan tampilkan pesan error
    die("Error: Tidak dapat mengambil data dari database. " . $e->getMessage());
}

?>
<!-- BAGIAN TAMPILAN (VIEW) -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai Siswa Wali Kelas</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Style tambahan -->
    <style>
        body { background-color: #f8f9fa; }
        .card { box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="container mt-5 mb-5">

    <h2 class="mb-4 text-center">Data Nilai Siswa Perwalian</h2>

    <!-- Notifikasi Sukses -->
    <?php if (isset($_SESSION['pesan_sukses'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['pesan_sukses']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['pesan_sukses']); ?>
    <?php endif; ?>

    <!-- Notifikasi Error -->
    <?php if (isset($_SESSION['pesan_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['pesan_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['pesan_error']); ?>
    <?php endif; ?>

    <!-- Tabel Daftar Siswa -->
    <div class="card">
        <div class="card-header">
            Daftar Siswa
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">NIS</th>
                        <th scope="col">Nama Siswa</th>
                        <th scope="col">Kelas</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($siswa_list)): ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data siswa yang diampu.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($siswa_list as $siswa): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= htmlspecialchars($siswa['nis']); ?></td>
                            <td><?= htmlspecialchars($siswa['nama_siswa']); ?></td>
                            <td><?= htmlspecialchars($siswa['kelas']); ?></td>
                            <td class="text-center">
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal-<?= $siswa['id_siswa']; ?>">
                                    Kelola Nilai
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- === KUMPULAN MODAL (Generated per Siswa) === -->
    <?php foreach ($siswa_list as $siswa): ?>
        
        <!-- 1. Modal Detail dan Edit Nilai Siswa -->
        <div class="modal fade" id="detailModal-<?= $siswa['id_siswa']; ?>" tabindex="-1" aria-labelledby="detailModalLabel-<?= $siswa['id_siswa']; ?>" aria-hidden="true">
          <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel-<?= $siswa['id_siswa']; ?>">Detail Nilai: <strong><?= htmlspecialchars($siswa['nama_siswa']); ?></strong></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <table class="table table-striped">
                    <thead class="table-dark sticky-top">
                        <tr>
                            <th>Mata Pelajaran</th>
                            <th width="15%">UTS</th>
                            <th width="15%">UAS</th>
                            <th width="15%">Tugas</th>
                            <th>Nilai Akhir</th>
                            <th>Grade</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    // Ambil data nilai untuk siswa yang bersangkutan
                    $stmt_nilai = $pdo->prepare(
                        "SELECT n.id_nilai, n.uts, n.uas, n.tugas, n.na, n.grade, m.nama_mapel 
                         FROM nilai n 
                         JOIN mapel m ON n.id_mapel = m.id_mapel 
                         WHERE n.id_siswa = ? ORDER BY m.nama_mapel"
                    );
                    $stmt_nilai->execute([$siswa['id_siswa']]);
                    $nilai_list = $stmt_nilai->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (empty($nilai_list)):
                    ?>
                        <tr><td colspan="7" class="text-center fst-italic py-3">Belum ada data nilai untuk siswa ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($nilai_list as $nilai): ?>
                            <form method="POST">
                                <tr>
                                    <input type="hidden" name="id_nilai" value="<?= $nilai['id_nilai']; ?>">
                                    <td><?= htmlspecialchars($nilai['nama_mapel']); ?></td>
                                    <td><input type="number" name="uts" value="<?= $nilai['uts']; ?>" class="form-control form-control-sm" required min="0" max="100"></td>
                                    <td><input type="number" name="uas" value="<?= $nilai['uas']; ?>" class="form-control form-control-sm" required min="0" max="100"></td>
                                    <td><input type="number" name="tugas" value="<?= $nilai['tugas']; ?>" class="form-control form-control-sm" required min="0" max="100"></td>
                                    <td class="fw-bold"><?= $nilai['na']; ?></td>
                                    <td class="fw-bold"><?= $nilai['grade']; ?></td>
                                    <td class="text-center">
                                        <button type="submit" name="update_nilai" class="btn btn-warning btn-sm">Update</button>
                                    </td>
                                </tr>
                            </form>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
              </div>
              <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahNilaiModal-<?= $siswa['id_siswa']; ?>">
                    + Tambah Nilai Baru
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Modal Tambah Nilai -->
        <div class="modal fade" id="tambahNilaiModal-<?= $siswa['id_siswa']; ?>" tabindex="-1" aria-labelledby="tambahNilaiModalLabel-<?= $siswa['id_siswa']; ?>" aria-hidden="true">
          <div class="modal-dialog">
            <form method="POST">
              <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="tambahNilaiModalLabel-<?= $siswa['id_siswa']; ?>">Tambah Nilai untuk <?= htmlspecialchars($siswa['nama_siswa']); ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <input type="hidden" name="id_siswa" value="<?= $siswa['id_siswa']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Mata Pelajaran</label>
                        <select name="id_mapel" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Mata Pelajaran --</option>
                            <?php foreach ($mapel_list as $mapel): ?>
                                <option value="<?= $mapel['id_mapel']; ?>"><?= htmlspecialchars($mapel['nama_mapel']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UTS</label>
                        <input type="number" name="uts" class="form-control" required min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai UAS</label>
                        <input type="number" name="uas" class="form-control" required min="0" max="100" placeholder="0-100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nilai Tugas</label>
                        <input type="number" name="tugas" class="form-control" required min="0" max="100" placeholder="0-100">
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

<!-- Bootstrap JS Bundle (termasuk Popper.js) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>