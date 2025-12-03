<?php
include 'config.php';

// Query untuk mengambil data mapel
$query_mapel = "SELECT * FROM tb_mapel";
$stmt = $pdo->prepare($query_mapel);
$stmt->execute();
$mapel_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menangani form tambah mapel
if (isset($_POST['submit'])) {
    $id_mapel = $_POST['id_mapel'];
    $nama_mapel = $_POST['nama_mapel'];

    try {
        $query = "INSERT INTO tb_mapel (id_mapel, nama_mapel) VALUES (:id_mapel, :nama_mapel)";
        $stmt_insert = $pdo->prepare($query);
        $stmt_insert->bindParam(':id_mapel', $id_mapel);
        $stmt_insert->bindParam(':nama_mapel', $nama_mapel);

        if ($stmt_insert->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data mapel berhasil ditambahkan!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menambahkan data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Menangani form edit mapel
if (isset($_POST['update'])) {
    $id_mapel = $_POST['id_mapel'];
    $nama_mapel = $_POST['nama_mapel'];

    try {
        $query = "UPDATE tb_mapel SET nama_mapel = :nama_mapel WHERE id_mapel = :id_mapel";
        $stmt_update = $pdo->prepare($query);
        $stmt_update->bindParam(':id_mapel', $id_mapel);
        $stmt_update->bindParam(':nama_mapel', $nama_mapel);

        if ($stmt_update->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data mapel berhasil diperbarui!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat memperbarui data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

// Menangani penghapusan data mapel
if (isset($_GET['delete'])) {
    $id_mapel = $_GET['delete'];
    try {
        $query = "DELETE FROM tb_mapel WHERE id_mapel = :id_mapel";
        $stmt_delete = $pdo->prepare($query);
        $stmt_delete->bindParam(':id_mapel', $id_mapel);

        if ($stmt_delete->execute()) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses',
                        text: 'Data mapel berhasil dihapus!',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = 'mapel.php';
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: 'Terjadi kesalahan saat menghapus data.',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mapel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<div class="container mt-5">
    <h1>Data Mapel</h1>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Mapel</button>

    <!-- Modal Tambah Mapel -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Tambah Mapel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="id_mapel" class="form-label">ID Mapel</label>
                            <input type="number" name="id_mapel" id="id_mapel" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_mapel" class="form-label">Nama Mapel</label>
                            <input type="text" name="nama_mapel" id="nama_mapel" class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" name="submit">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Data Mapel -->
    <table class="table table-hover mt-3">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Mapel</th>
                <th>Nama Mapel</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($mapel_list as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($row['id_mapel']); ?></td>
                    <td><?= htmlspecialchars($row['nama_mapel']); ?></td>
                    <td>
                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_mapel']; ?>">Edit</button>
                        <a href="?delete=<?= $row['id_mapel']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Delete</a>
                    </td>
                </tr>

                <!-- Modal Edit -->
                <div class="modal fade" id="editModal<?= $row['id_mapel']; ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel">Edit Mapel</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="" method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="id_mapel" value="<?= $row['id_mapel']; ?>">
                                    <div class="mb-3">
                                        <label for="nama_mapel" class="form-label">Nama Mapel</label>
                                        <input type="text" name="nama_mapel" class="form-control" value="<?= htmlspecialchars($row['nama_mapel']); ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="update">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
