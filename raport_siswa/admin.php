<?php
session_start();
require_once 'config.php';

// == PENAMBAHAN BARU ==
// Pastikan direktori upload ada, jika tidak, buat direktori tersebut.
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}


// Fungsi untuk membangun URL redirect dengan mempertahankan filter
function buildRedirectUrl($page, $searchTerm, $walasFilter = '') {
    $url = $_SERVER['PHP_SELF'] . "?page=" . $page;
    if (!empty($searchTerm)) {
        $url .= "&search=" . urlencode($searchTerm);
    }
    // Hanya tambahkan filter walas jika halamannya adalah view_students
    if (!empty($walasFilter) && $page === 'view_students') {
        $url .= "&walas=" . urlencode($walasFilter);
    }
    return $url;
}

// Fungsi simpan data (diadaptasi untuk redirect yang lebih baik)
function processAndRedirect($pdo, $query, $data, $successMsg, $redirectUrl) {
    try {
        $stmt = $pdo->prepare($query);
        $stmt->execute($data);
        $_SESSION['pesan'] = $successMsg;
    } catch (PDOException $e) {
        $_SESSION['pesan_error'] = "Error: " . $e->getMessage();
    }
    header("Location: " . $redirectUrl);
    exit();
}

// Proses form POST untuk Tambah dan Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchTerm = $_POST['search_term'] ?? '';
    $walasFilter = $_POST['walas_filter'] ?? '';

    if (isset($_POST['submit_siswa'])) {
        $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $redirectUrl = buildRedirectUrl('view_students', $searchTerm, $walasFilter);
        processAndRedirect($pdo, "INSERT INTO siswa (nama_siswa, jk, nis, kelas, username, password, id_guru) VALUES (?, ?, ?, ?, ?, ?, ?)", [$_POST['nama_siswa'], $_POST['jk'], $_POST['nis'], $_POST['kelas'], $_POST['username'], $passwordHash, $_POST['id_guru']], "Data siswa berhasil ditambahkan!", $redirectUrl);
    }
    if (isset($_POST['submit_guru'])) {
        $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $redirectUrl = buildRedirectUrl('view_teachers', $searchTerm);
        processAndRedirect($pdo, "INSERT INTO guru (nama_guru, username, password) VALUES (?, ?, ?)", [$_POST['nama_guru'], $_POST['username'], $passwordHash], "Data guru berhasil ditambahkan!", $redirectUrl);
    }
    if (isset($_POST['update_siswa'])) {
        $sql = "UPDATE siswa SET nama_siswa = ?, jk = ?, nis = ?, kelas = ?, username = ?, id_guru = ? WHERE id_siswa = ?";
        $params = [$_POST['nama_siswa'], $_POST['jk'], $_POST['nis'], $_POST['kelas'], $_POST['username'], $_POST['id_guru'], $_POST['id_siswa']];
        if (!empty($_POST['password'])) {
            $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE siswa SET nama_siswa = ?, jk = ?, nis = ?, kelas = ?, username = ?, password = ?, id_guru = ? WHERE id_siswa = ?";
            $params = [$_POST['nama_siswa'], $_POST['jk'], $_POST['nis'], $_POST['kelas'], $_POST['username'], $passwordHash, $_POST['id_guru'], $_POST['id_siswa']];
        }
        $redirectUrl = buildRedirectUrl('view_students', $searchTerm, $walasFilter);
        processAndRedirect($pdo, $sql, $params, "Data siswa berhasil diperbarui!", $redirectUrl);
    }
    if (isset($_POST['update_guru'])) {
        $sql = "UPDATE guru SET nama_guru = ?, username = ? WHERE id_guru = ?";
        $params = [$_POST['nama_guru'], $_POST['username'], $_POST['id_guru']];
        if (!empty($_POST['password'])) {
            $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE guru SET nama_guru = ?, username = ?, password = ? WHERE id_guru = ?";
            $params = [$_POST['nama_guru'], $_POST['username'], $passwordHash, $_POST['id_guru']];
        }
        $redirectUrl = buildRedirectUrl('view_teachers', $searchTerm);
        processAndRedirect($pdo, $sql, $params, "Data guru berhasil diperbarui!", $redirectUrl);
    }

    // == PENAMBAHAN BARU: Proses form POST untuk Galeri ==
    if (isset($_POST['submit_photo'])) {
        $judul = $_POST['judul'];
        $deskripsi = $_POST['deskripsi'];
        $redirectUrl = buildRedirectUrl('view_gallery', '');

        if (isset($_FILES['nama_file']) && $_FILES['nama_file']['error'] == 0) {
            $file = $_FILES['nama_file'];
            $fileName = time() . '_' . basename($file['name']);
            $targetPath = $uploadDir . $fileName;

            // Validasi tipe file (opsional tapi direkomendasikan)
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($file['type'], $allowedTypes)) {
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    processAndRedirect($pdo, "INSERT INTO galeri (judul, deskripsi, nama_file) VALUES (?, ?, ?)", [$judul, $deskripsi, $fileName], "Foto berhasil ditambahkan ke galeri!", $redirectUrl);
                } else {
                    $_SESSION['pesan_error'] = "Gagal memindahkan file yang diunggah.";
                }
            } else {
                $_SESSION['pesan_error'] = "Tipe file tidak valid. Hanya JPG, PNG, dan GIF yang diizinkan.";
            }
        } else {
            $_SESSION['pesan_error'] = "Tidak ada file yang diunggah atau terjadi error.";
        }
        header("Location: " . $redirectUrl);
        exit();
    }
}

// Proses Hapus Data (via GET)
if (isset($_GET['action']) && str_starts_with($_GET['action'], 'delete_')) {
    $id = $_GET['id'] ?? 0;
    $searchTerm = $_GET['search'] ?? '';
    $walasFilter = $_GET['walas'] ?? '';

    if ($_GET['action'] == 'delete_siswa') {
        $redirectUrl = buildRedirectUrl('view_students', $searchTerm, $walasFilter);
        processAndRedirect($pdo, "DELETE FROM siswa WHERE id_siswa = ?", [$id], "Data siswa berhasil dihapus.", $redirectUrl);
    }
    if ($_GET['action'] == 'delete_guru') {
        $redirectUrl = buildRedirectUrl('view_teachers', $searchTerm);
        processAndRedirect($pdo, "DELETE FROM guru WHERE id_guru = ?", [$id], "Data guru berhasil dihapus.", $redirectUrl);
    }
    // == PENAMBAHAN BARU: Proses hapus untuk Galeri ==
    if ($_GET['action'] == 'delete_photo') {
        // Pertama, dapatkan nama file untuk dihapus dari server
        $stmt = $pdo->prepare("SELECT nama_file FROM galeri WHERE id_foto = ?");
        $stmt->execute([$id]);
        $foto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($foto) {
            $filePath = $uploadDir . $foto['nama_file'];
            if (file_exists($filePath)) {
                unlink($filePath); // Hapus file dari server
            }
        }
        $redirectUrl = buildRedirectUrl('view_gallery', '');
        processAndRedirect($pdo, "DELETE FROM galeri WHERE id_foto = ?", [$id], "Foto berhasil dihapus dari galeri.", $redirectUrl);
    }
}

$currentPage = $_GET['page'] ?? 'view_students';
$searchTerm = $_GET['search'] ?? '';
$walasFilter = $_GET['walas'] ?? '';

$data_siswa = [];
$guru_list = [];
$data_guru_tabel = [];
$edit_student_data = null;
$edit_teacher_data = null;
$show_modal_id = null;
$data_galeri = []; // == PENAMBAHAN BARU ==

$daftar_kelas = [
    "Kelas 10" => [ "10 PPLG 1", "10 PPLG 2", "10 PPLG 3", "10 MPLB 1", "10 MPLB 2", "10 MPLB 3", "10 AKL 1", "10 AKL 2", "10 AKL 3", "10 PM 1", "10 PM 2", ],
    "Kelas 11" => [ "11 PPLG 1", "11 PPLG 2", "11 PPLG 3", "11 MPLB 1", "11 MPLB 2", "11 MPLB 3", "11 AKL 1", "11 AKL 2", "11 AKL 3", "11 PM 1", "11 PM 2", ],
    "Kelas 12" => [ "12 PPLG 1", "12 PPLG 2", "12 PPLG 3", "12 MPLB 1", "12 MPLB 2", "12 MPLB 3", "12 AKL 1", "12 AKL 2", "12 AKL 3", "12 PM 1", "12 PM 2", ]
];


$total_siswa = $pdo->query("SELECT count(*) FROM siswa")->fetchColumn();
$total_guru = $pdo->query("SELECT count(*) FROM guru")->fetchColumn();
$total_foto = $pdo->query("SELECT count(*) FROM galeri")->fetchColumn(); // == PENAMBAHAN BARU ==
$guru_list = $pdo->query("SELECT * FROM guru ORDER BY nama_guru ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($currentPage === 'view_students') {
    $sql = "SELECT siswa.*, guru.nama_guru AS nama_wali_kelas FROM siswa LEFT JOIN guru ON siswa.id_guru = guru.id_guru";
    $params = []; $whereClauses = [];
    if (!empty($searchTerm)) { $whereClauses[] = "(siswa.nama_siswa LIKE ? OR siswa.nis LIKE ?)"; $params[] = "%{$searchTerm}%"; $params[] = "%{$searchTerm}%"; }
    if (!empty($walasFilter)) { $whereClauses[] = "siswa.id_guru = ?"; $params[] = $walasFilter; }
    if (!empty($whereClauses)) { $sql .= " WHERE " . implode(' AND ', $whereClauses); }
    $sql .= " ORDER BY nama_wali_kelas ASC, siswa.nama_siswa ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data_siswa = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM siswa WHERE id_siswa = ?");
        $stmt->execute([$_GET['id']]);
        $edit_student_data = $stmt->fetch(PDO::FETCH_ASSOC);
        if($edit_student_data) $show_modal_id = 'editStudentModal';
    }
} elseif ($currentPage === 'view_teachers') {
    $sql = "SELECT * FROM guru";
    $params = [];
    if (!empty($searchTerm)) { $sql .= " WHERE nama_guru LIKE ?"; $params[] = "%{$searchTerm}%"; }
    $sql .= " ORDER BY nama_guru ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $data_guru_tabel = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("SELECT * FROM guru WHERE id_guru = ?");
        $stmt->execute([$_GET['id']]);
        $edit_teacher_data = $stmt->fetch(PDO::FETCH_ASSOC);
        if($edit_teacher_data) $show_modal_id = 'editTeacherModal';
    }
// == PENAMBAHAN BARU: Logika untuk mengambil data galeri ==
} elseif ($currentPage === 'view_gallery') {
    $sql = "SELECT * FROM galeri ORDER BY tanggal_upload DESC";
    if (!empty($searchTerm)) {
        $sql = "SELECT * FROM galeri WHERE judul LIKE ? OR deskripsi LIKE ? ORDER BY tanggal_upload DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["%{$searchTerm}%", "%{$searchTerm}%"]);
    } else {
        $stmt = $pdo->query($sql);
    }
    $data_galeri = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Portal Akademik</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary-color: #6a5af9; --primary-rgb: 106, 90, 249; --secondary-color: #f2f2f2; --text-color: #333; --text-muted: #888; }
        @keyframes gradient-animation { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
        body { font-family: 'Poppins', sans-serif; background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab); background-size: 400% 400%; animation: gradient-animation 15s ease infinite; overflow-x: hidden; }
        .sidebar { position: fixed; top: 1rem; bottom: 1rem; left: 1rem; z-index: 100; padding: 1rem; width: 280px; border-radius: 1rem; background-color: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2); }
        .sidebar-header { text-align: center; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(0,0,0,0.1); }
        .sidebar-header .brand { font-weight: 700; font-size: 1.5rem; color: var(--primary-color); }
        .sidebar .nav-link { color: #555; font-weight: 500; padding: .8rem 1.2rem; margin: .3rem 0; border-radius: .5rem; display: flex; align-items: center; transition: all .3s ease; }
        .sidebar .nav-link i { font-size: 1.2rem; margin-right: 1rem; transition: all .3s ease; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { background-color: var(--primary-color); color: white; transform: translateX(5px); box-shadow: 0 4px 15px rgba(var(--primary-rgb), 0.3); }
        .logout-link { position: absolute; bottom: 1.5rem; left: 1.5rem; right: 1.5rem; }
        .main-content { margin-left: 300px; padding: 2rem; }
        .content-header { color: white; }
        .content-header h1 { font-weight: 700; }
        .stat-card { background-color: rgba(255, 255, 255, 0.7); backdrop-filter: blur(5px); border-radius: 1rem; padding: 1.5rem; color: #333; transition: all .3s ease; border: 1px solid rgba(255, 255, 255, 0.2); }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }
        .stat-card .icon-circle { width: 60px; height: 60px; border-radius: 50%; display: grid; place-items: center; font-size: 2rem; }
        .stat-card h3 { font-weight: 800; }
        .main-card { background-color: white; border-radius: 1rem; border: none; box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1); }
        .modal-header { background-color: var(--primary-color); color: white; }
        .modal-header .btn-close { filter: invert(1) grayscale(100%) brightness(200%); }
        /* == PENAMBAHAN BARU: Style untuk Galeri == */
        .gallery-card { display: flex; flex-direction: column; height: 100%; }
        .gallery-card-img { width: 100%; height: 200px; object-fit: cover; }
        .gallery-card .card-body { flex-grow: 1; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header mb-4"><span class="brand"><i class="bi bi-mortarboard-fill"></i> Portal</span></div>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link <?= ($currentPage === 'view_students') ? 'active' : '' ?>" href="?page=view_students"><i class="bi bi-people-fill"></i> Data Siswa</a></li>
                <li class="nav-item"><a class="nav-link <?= ($currentPage === 'add_student') ? 'active' : '' ?>" href="?page=add_student"><i class="bi bi-person-plus-fill"></i> Input Siswa</a></li>
                <li class="nav-item"><a class="nav-link <?= ($currentPage === 'view_teachers') ? 'active' : '' ?>" href="?page=view_teachers"><i class="bi bi-person-video3"></i> Data Guru</a></li>
                <li class="nav-item"><a class="nav-link <?= ($currentPage === 'add_teacher') ? 'active' : '' ?>" href="?page=add_teacher"><i class="bi bi-person-badge"></i> Input Guru</a></li>
                <!-- == PENAMBAHAN BARU: Navigasi Galeri == -->
                <li class="nav-item"><a class="nav-link <?= ($currentPage === 'view_gallery') ? 'active' : '' ?>" href="?page=view_gallery"><i class="bi bi-images"></i> Galeri</a></li>
            </ul>
            <a href="logout.php" class="nav-link logout-link"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </nav>

        <!-- Main Content -->
        <main class="main-content flex-grow-1">
            <div class="content-header mb-5">
                <h1 class="display-4">Selamat Datang, Admin!</h1>
                <p class="lead">Kelola data akademik dengan mudah dan efisien.</p>
            </div>
            
            <!-- == PENAMBAHAN BARU: Stat Card untuk Galeri == -->
            <div class="row g-4 mb-5">
                <div class="col-md-4"><div class="stat-card d-flex align-items-center"><div class="icon-circle bg-primary bg-opacity-10 text-primary me-4"><i class="bi bi-people-fill"></i></div><div><p class="mb-0 text-muted">Total Siswa</p><h3 class="display-6"><?= $total_siswa ?></h3></div></div></div>
                <div class="col-md-4"><div class="stat-card d-flex align-items-center"><div class="icon-circle bg-success bg-opacity-10 text-success me-4"><i class="bi bi-person-video3"></i></div><div><p class="mb-0 text-muted">Total Guru</p><h3 class="display-6"><?= $total_guru ?></h3></div></div></div>
                <div class="col-md-4"><div class="stat-card d-flex align-items-center"><div class="icon-circle bg-warning bg-opacity-10 text-warning me-4"><i class="bi bi-image-fill"></i></div><div><p class="mb-0 text-muted">Total Foto Galeri</p><h3 class="display-6"><?= $total_foto ?></h3></div></div></div>
            </div>

            <?php if (isset($_SESSION['pesan'])): ?><div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['pesan']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php unset($_SESSION['pesan']); endif; ?>
            <?php if (isset($_SESSION['pesan_error'])): ?><div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['pesan_error']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php unset($_SESSION['pesan_error']); endif; ?>

            <div class="main-card">
                 <?php switch ($currentPage): case 'view_students': ?>
                    <div class="card-header bg-white p-4 border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0 fw-bold">Daftar Siswa</h4>
                            <form method="GET" action="" class="d-flex align-items-center gap-2" style="width:500px;">
                                <input type="hidden" name="page" value="view_students">
                                <select name="walas" class="form-select" onchange="this.form.submit()"><option value="">Semua Wali Kelas</option><?php foreach ($guru_list as $g): ?><option value="<?= $g['id_guru'] ?>" <?= $walasFilter == $g['id_guru'] ? 'selected' : '' ?>><?= htmlspecialchars($g['nama_guru']) ?></option><?php endforeach; ?></select>
                                <input type="text" name="search" class="form-control" placeholder="Cari Nama/NIS..." value="<?= htmlspecialchars($searchTerm) ?>">
                                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button>
                                <?php if (!empty($searchTerm) || !empty($walasFilter)): ?><a href="?page=view_students" class="btn btn-secondary" title="Reset Filter"><i class="bi bi-x"></i></a><?php endif; ?>
                            </form>
                        </div>
                    </div>
                    <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th class="p-3">#</th><th>Nama Siswa</th><th>L/P</th><th>NIS</th><th>Kelas</th><th>Wali Kelas</th><th class="text-end p-3">Aksi</th></tr></thead><tbody>
                    <?php if (empty($data_siswa)): ?>
                        <tr><td colspan="7" class="text-center text-muted fst-italic py-5">Data tidak ditemukan.</td></tr>
                    <?php else: ?>
                        <?php $no = 1; $current_walas = null; foreach($data_siswa as $s): if (empty($walasFilter) && $s['nama_wali_kelas'] !== $current_walas) { $current_walas = $s['nama_wali_kelas']; echo '<tr class="table-light"><td colspan="7" class="p-3 fw-bold text-primary">Wali Kelas: ' . htmlspecialchars($current_walas ?? 'Belum Ditentukan') . '</td></tr>'; $no = 1; } ?>
                        <tr>
                            <td class="p-3 fw-bold"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($s['nama_siswa']); ?></td>
                            <td><?= htmlspecialchars($s['jk']); ?></td>
                            <td><?= htmlspecialchars($s['nis']); ?></td>
                            <td><?= htmlspecialchars($s['kelas']); ?></td>
                            <td><span class="badge rounded-pill text-bg-light"><?= htmlspecialchars($s['nama_wali_kelas'] ?? '-'); ?></span></td>
                            <td class="text-end p-3">
                                <a href="?page=view_students&action=edit&id=<?= $s['id_siswa'] ?>&search=<?= urlencode($searchTerm) ?>&walas=<?= urlencode($walasFilter) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Edit</a>
                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-delete-url="?action=delete_siswa&id=<?= $s['id_siswa'] ?>&search=<?= urlencode($searchTerm) ?>&walas=<?= urlencode($walasFilter) ?>"><i class="bi bi-trash-fill"></i> Hapus</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody></table></div></div>
                <?php break; case 'add_student': ?>
                    <div class="card-header bg-white p-4 border-0"><h4 class="mb-0 fw-bold">Formulir Siswa Baru</h4></div>
                    <div class="card-body p-4"><form method="POST" action=""><h5 class="mb-3 text-primary fw-semibold">Biodata</h5><div class="row g-3"><div class="col-md-7"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_siswa" class="form-control" required></div><div class="col-md-5"><label class="form-label">Jenis Kelamin</label><select name="jk" class="form-select" required><option value="" disabled selected>Pilih...</option><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div><div class="col-md-6"><label class="form-label">NIS</label><input type="text" name="nis" class="form-control" required></div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-select" required>
                            <option value="" disabled selected>Pilih Kelas...</option>
                            <?php foreach ($daftar_kelas as $tingkat => $jurusan): ?>
                                <optgroup label="<?= $tingkat ?>">
                                    <?php foreach ($jurusan as $kelas): ?>
                                        <option value="<?= $kelas ?>"><?= $kelas ?></option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12"><label class="form-label">Wali Kelas</label><select name="id_guru" class="form-select" required><option value="" disabled selected>Pilih Wali Kelas...</option><?php foreach ($guru_list as $g): ?><option value="<?= $g['id_guru'] ?>"><?= htmlspecialchars($g['nama_guru']) ?></option><?php endforeach; ?></select></div></div><hr class="my-4"><h5 class="mb-3 text-primary fw-semibold">Akun Login</h5><div class="row g-3"><div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div><div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div></div><button type="submit" name="submit_siswa" class="btn btn-primary btn-lg w-100 mt-4"><i class="bi bi-save-fill me-2"></i>Simpan</button></form></div>
                <?php break; case 'view_teachers': ?>
                    <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center"><h4 class="mb-0 fw-bold">Daftar Guru</h4><form method="GET" action="" class="d-flex" style="width:300px;"><input type="hidden" name="page" value="view_teachers"><input type="text" name="search" class="form-control me-2" placeholder="Cari Nama Guru..." value="<?= htmlspecialchars($searchTerm) ?>"><button type="submit" class="btn btn-primary"><i class="bi bi-search"></i></button><?php if (!empty($searchTerm)): ?><a href="?page=view_teachers" class="btn btn-secondary ms-2"><i class="bi bi-x"></i></a><?php endif; ?></form></div>
                    <div class="card-body p-0"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th class="p-3">#</th><th>Nama Guru</th><th>Username</th><th class="text-end p-3">Aksi</th></tr></thead><tbody>
                    <?php if (empty($data_guru_tabel)): ?>
                         <tr><td colspan="4" class="text-center text-muted fst-italic py-5">Data tidak ditemukan.</td></tr>
                    <?php else: ?>
                    <?php $no=1; foreach($data_guru_tabel as $g): ?><tr><td class="p-3 fw-bold"><?= $no++; ?></td><td><?= htmlspecialchars($g['nama_guru']); ?></td><td><?= htmlspecialchars($g['username']); ?></td><td class="text-end p-3">
                        <a href="?page=view_teachers&action=edit&id=<?= $g['id_guru'] ?>&search=<?= urlencode($searchTerm) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i> Edit</a>
                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-delete-url="?action=delete_guru&id=<?= $g['id_guru'] ?>&search=<?= urlencode($searchTerm) ?>"><i class="bi bi-trash-fill"></i> Hapus</button>
                    </td></tr><?php endforeach; ?>
                    <?php endif; ?>
                    </tbody></table></div></div>
                <?php break; case 'add_teacher': ?>
                    <div class="card-header bg-white p-4 border-0"><h4 class="mb-0 fw-bold">Formulir Guru Baru</h4></div>
                    <div class="card-body p-4"><form method="POST" action=""><h5 class="mb-3 text-primary fw-semibold">Biodata & Akun Login</h5><div class="mb-3"><label class="form-label">Nama Lengkap Guru</label><input type="text" name="nama_guru" class="form-control" required></div><div class="row g-3"><div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" required></div><div class="col-md-6"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div></div><button type="submit" name="submit_guru" class="btn btn-primary btn-lg w-100 mt-4"><i class="bi bi-save-fill me-2"></i>Simpan</button></form></div>
                <?php break; ?>

                <!-- == PENAMBAHAN BARU: Tampilan Halaman Galeri == -->
                <?php case 'view_gallery': ?>
                    <div class="card-header bg-white p-4 border-0 d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold">Galeri Foto Sekolah</h4>
                        <div class="d-flex align-items-center gap-2">
                             <form method="GET" action="" class="d-flex" style="width:300px;">
                                <input type="hidden" name="page" value="view_gallery">
                                <input type="text" name="search" class="form-control me-2" placeholder="Cari Judul/Deskripsi..." value="<?= htmlspecialchars($searchTerm) ?>">
                                <button type="submit" class="btn btn-light"><i class="bi bi-search"></i></button>
                                <?php if (!empty($searchTerm)): ?><a href="?page=view_gallery" class="btn btn-secondary ms-2"><i class="bi bi-x"></i></a><?php endif; ?>
                            </form>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPhotoModal"><i class="bi bi-plus-circle-fill me-2"></i>Tambah Foto</button>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <?php if (empty($data_galeri)): ?>
                            <div class="text-center text-muted fst-italic py-5">
                                <i class="bi bi-image-alt display-4"></i>
                                <p class="mt-3">Galeri masih kosong. Silakan tambahkan foto pertama Anda!</p>
                            </div>
                        <?php else: ?>
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                                <?php foreach ($data_galeri as $foto): ?>
                                    <div class="col">
                                        <div class="card h-100 shadow-sm gallery-card">
                                            <img src="<?= $uploadDir . htmlspecialchars($foto['nama_file']) ?>" class="gallery-card-img" alt="<?= htmlspecialchars($foto['judul']) ?>">
                                            <div class="card-body">
                                                <h6 class="card-title fw-bold"><?= htmlspecialchars($foto['judul']) ?></h6>
                                                <p class="card-text small text-muted"><?= nl2br(htmlspecialchars($foto['deskripsi'])) ?></p>
                                            </div>
                                            <div class="card-footer bg-white border-0 p-2 text-end">
                                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal" data-delete-url="?action=delete_photo&id=<?= $foto['id_foto'] ?>">
                                                    <i class="bi bi-trash-fill"></i> Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php break; ?>
                <?php endswitch; ?>
            </div>
        </main>
    </div>

    <!-- Modal Edit Siswa -->
    <div class="modal fade" id="editStudentModal" tabindex="-1" aria-labelledby="editStudentModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editStudentModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Data Siswa</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form method="POST" action="">
            <div class="modal-body">
                <input type="hidden" name="id_siswa" value="<?= $edit_student_data['id_siswa'] ?? '' ?>">
                <input type="hidden" name="search_term" value="<?= htmlspecialchars($searchTerm) ?>">
                <input type="hidden" name="walas_filter" value="<?= htmlspecialchars($walasFilter) ?>">
                <h5 class="mb-3 text-primary fw-semibold">Biodata</h5>
                <div class="row g-3">
                    <div class="col-md-7"><label class="form-label">Nama Lengkap</label><input type="text" name="nama_siswa" class="form-control" value="<?= htmlspecialchars($edit_student_data['nama_siswa'] ?? '') ?>" required></div>
                    <div class="col-md-5"><label class="form-label">Jenis Kelamin</label><select name="jk" class="form-select" required><option value="L" <?= ($edit_student_data['jk'] ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= ($edit_student_data['jk'] ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option></select></div>
                    <div class="col-md-6"><label class="form-label">NIS</label><input type="text" name="nis" class="form-control" value="<?= htmlspecialchars($edit_student_data['nis'] ?? '') ?>" required></div>
                    <div class="col-md-6">
                        <label class="form-label">Kelas</label>
                        <select name="kelas" class="form-select" required>
                            <option value="">Pilih Kelas...</option>
                             <?php foreach ($daftar_kelas as $tingkat => $jurusan): ?>
                                <optgroup label="<?= $tingkat ?>">
                                    <?php foreach ($jurusan as $kelas): ?>
                                        <option value="<?= $kelas ?>" <?= (($edit_student_data['kelas'] ?? '') == $kelas) ? 'selected' : '' ?>>
                                            <?= $kelas ?>
                                        </option>
                                    <?php endforeach; ?>
                                </optgroup>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12"><label class="form-label">Wali Kelas</label><select name="id_guru" class="form-select" required><?php foreach ($guru_list as $g): ?><option value="<?= $g['id_guru'] ?>" <?= ($edit_student_data['id_guru'] ?? '') == $g['id_guru'] ? 'selected' : '' ?>><?= htmlspecialchars($g['nama_guru']) ?></option><?php endforeach; ?></select></div>
                </div>
                <hr class="my-4"><h5 class="mb-3 text-primary fw-semibold">Akun Login</h5>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= htmlspecialchars($edit_student_data['username'] ?? '') ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah"><small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update_siswa" class="btn btn-primary"><i class="bi bi-save-fill me-2"></i>Update Data</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal Edit Guru -->
    <div class="modal fade" id="editTeacherModal" tabindex="-1" aria-labelledby="editTeacherModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editTeacherModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Data Guru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
           <form method="POST" action="">
            <div class="modal-body">
                <input type="hidden" name="id_guru" value="<?= $edit_teacher_data['id_guru'] ?? '' ?>">
                <input type="hidden" name="search_term" value="<?= htmlspecialchars($searchTerm) ?>">
                <h5 class="mb-3 text-primary fw-semibold">Biodata & Akun Login</h5>
                <div class="mb-3"><label class="form-label">Nama Lengkap Guru</label><input type="text" name="nama_guru" class="form-control" value="<?= htmlspecialchars($edit_teacher_data['nama_guru'] ?? '') ?>" required></div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Username</label><input type="text" name="username" class="form-control" value="<?= htmlspecialchars($edit_teacher_data['username'] ?? '') ?>" required></div>
                    <div class="col-md-6"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah"><small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="update_guru" class="btn btn-primary"><i class="bi bi-save-fill me-2"></i>Update Data</button>
            </div>
           </form>
        </div>
      </div>
    </div>

    <!-- == PENAMBAHAN BARU: Modal Tambah Foto Galeri == -->
    <div class="modal fade" id="addPhotoModal" tabindex="-1" aria-labelledby="addPhotoModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addPhotoModalLabel"><i class="bi bi-image-plus-fill me-2"></i>Tambah Foto Baru</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
           <form method="POST" action="" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Foto</label>
                    <input type="text" class="form-control" id="judul" name="judul" required>
                </div>
                 <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Singkat</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="nama_file" class="form-label">Pilih File Gambar</label>
                    <input class="form-control" type="file" id="nama_file" name="nama_file" accept="image/*" required>
                     <small class="form-text text-muted">Format yang didukung: JPG, PNG, GIF.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="submit_photo" class="btn btn-primary"><i class="bi bi-save-fill me-2"></i>Simpan Foto</button>
            </div>
           </form>
        </div>
      </div>
    </div>


    <!-- Modal Konfirmasi Hapus (Dapat digunakan untuk semua)-->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title" id="confirmDeleteModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            Anda yakin ingin menghapus data ini secara permanen?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <a href="#" id="deleteConfirmButton" class="btn btn-danger">Ya, Hapus</a>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteModal = document.getElementById('confirmDeleteModal');
            if(confirmDeleteModal) {
                confirmDeleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const deleteUrl = button.getAttribute('data-delete-url');
                    const confirmButton = document.getElementById('deleteConfirmButton');
                    confirmButton.setAttribute('href', deleteUrl);
                });
            }

            <?php if ($show_modal_id): ?>
                const modalToOpen = new bootstrap.Modal(document.getElementById('<?= $show_modal_id ?>'));
                modalToOpen.show();

                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.delete('action');
                currentUrl.searchParams.delete('id');
                window.history.replaceState({}, document.title, currentUrl.href);
            <?php endif; ?>
        });
    </script>
</body>
</html>