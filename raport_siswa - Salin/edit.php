<style>
    /* Reset Default Margin dan Padding */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    /* Body */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f4f6f9;
        color: #333;
        padding: 20px;
    }

    /* Heading */
    .h1 {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #007bff;
    }

    /* Container untuk Form */
    form {
        background-color: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Row dan Label */
    .row.mb-3 {
        margin-bottom: 15px;
    }

    /* Label */
    label {
        font-size: 14px;
        color: #555;
        font-weight: 600;
    }

    /* Input Fields */
    input[type="text"],
    input[type="number"],
    input[type="password"],
    select.form-select,
    input[type="file"] {
        width: 100%;
        padding: 10px;
        font-size: 14px;
        border: 1px solid #ddd;
        border-radius: 4px;
        background-color: #f9f9f9;
        transition: border-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="password"]:focus,
    select.form-select:focus,
    input[type="file"]:focus {
        border-color: #007bff;
        outline: none;
    }

   
    button[type="submit"],
    button[type="button"] {
        padding: 10px 20px;
        font-size: 14px;
        border: none;
        border-radius: 4px;
        background-color: #007bff;
        color: white;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button[type="submit"]:hover,
    button[type="button"]:hover {
        background-color: #0056b3;
    }

   
    img {
        border-radius: 50%;
        margin-top: 10px;
        border: 2px solid #ddd;
    }

    
    .modal-footer {
        padding-top: 20px;
        padding-bottom: 0;
    }

    
    .col {
        display: flex;
        flex-direction: column;
    }

    
    @media (max-width: 768px) {
        .form-control {
            font-size: 12px;
        }

        .h1 {
            font-size: 20px;
        }

        .row.mb-3 label {
            font-size: 12px;
        }
    }

   
    input[type="file"] {
        padding: 5px;
        border: 1px solid #ccc;
    }

    input[type="number"],
    input[type="text"],
    input[type="password"],
    select {
        padding: 10px;
    }

    input[type="number"]:focus,
    input[type="text"]:focus,
    input[type="password"]:focus,
    select:focus {
        box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.5);
    }
</style>

<?php
include 'koneksi.php';


if (isset($_GET['id'])) {
    $nis = $_GET['id'];

    
    $query = "SELECT s.nis, s.nama, s.id_kelas, s.jk, s.user, s.pass, s.foto, k.nama_kelas
              FROM tb_siswa s
              LEFT JOIN tb_kelas k ON s.id_kelas = k.id_kelas
              WHERE s.nis = :nis";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nis', $nis);
    $stmt->execute();
    $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$siswa) {
        echo "Data siswa tidak ditemukan!";
        exit;
    }
    
    
    $kelas_query = "SELECT * FROM tb_kelas";
    $kelas_stmt = $pdo->prepare($kelas_query);
    $kelas_stmt->execute();
    $kelas_list = $kelas_stmt->fetchAll(PDO::FETCH_ASSOC);

} else {
    echo "Parameter NIS tidak ditemukan!";
    exit;
}


if (isset($_POST['submit'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $id_kelas = $_POST['id_kelas'];
    $jk = $_POST['jk'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $foto = $_FILES['foto'];

    
    if ($foto['error'] == 0) {
        
        $target_dir = 'uploads/';
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);  
        }

        
        $file_ext = pathinfo($foto['name'], PATHINFO_EXTENSION);
        $foto_name = time() . '-' . basename($foto['name']);
        $target_file = $target_dir . $foto_name;

        
        $allowed_ext = ['jpg', 'jpeg', 'png'];
        if (in_array(strtolower($file_ext), $allowed_ext)) {
            if (!move_uploaded_file($foto['tmp_name'], $target_file)) {
                echo "Gagal mengunggah foto.";
                exit;
            }
        } else {
            echo "Format file foto tidak valid!";
            exit;
        }
    } else {
        
        $foto_name = $siswa['foto'];
    }

    
    $query = "UPDATE tb_siswa SET
              nama = :nama,
              id_kelas = :id_kelas,
              jk = :jk,
              user = :user,
              pass = :pass,
              foto = :foto
              WHERE nis = :nis";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':nis', $nis);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':id_kelas', $id_kelas);
    $stmt->bindParam(':jk', $jk);
    $stmt->bindParam(':user', $user);

    
    if (!empty($pass)) {
        $stmt->bindParam(':pass', password_hash($pass, PASSWORD_DEFAULT));
    } else {
       
        $stmt->bindParam(':pass', $siswa['pass']);
    }
    
    $stmt->bindParam(':foto', $foto_name);

    if ($stmt->execute()) {
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: 'Data siswa berhasil diperbarui!',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = 'index.php?page=siswa';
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
}
?>


<div class="h1">Edit Data Siswa</div>
<form action="" method="POST" enctype="multipart/form-data">
    <div class="row mb-3">
        <label for="nis" class="col-3">NIS</label>
        <div class="col"><input type="number" name="nis" id="nis" class="form-control" value="<?php echo htmlspecialchars($siswa['nis']); ?>" readonly></div>
    </div>
    <div class="row mb-3">
        <label for="nama" class="col-3">Nama Siswa</label>
        <div class="col"><input type="text" name="nama" id="nama" class="form-control" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required></div>
    </div>
    <div class="row mb-3">
        <div class="col">
            <label for="id_kelas" class="form-label">Kelas</label>
            <select class="form-select" name="id_kelas" id="id_kelas" required>
                <option value="" disabled>Pilih Kelas</option>
                <?php foreach ($kelas_list as $kelas): ?>
                    <option value="<?= $kelas['id_kelas']; ?>" <?= $kelas['id_kelas'] == $siswa['id_kelas'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($kelas['nama_kelas']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="row mb-3">
        <label for="jk" class="col-3">Jenis Kelamin</label>
        <div class="col">
            <select name="jk" id="jk" class="form-select" required>
                <option value="laki laki" <?= $siswa['jk'] == 'laki laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="perempuan" <?= $siswa['jk'] == 'perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>
    </div>
    <div class="row mb-3">
        <label for="user" class="col-3">Username</label>
        <div class="col"><input type="text" name="user" id="user" class="form-control" value="<?php echo htmlspecialchars($siswa['user']); ?>" required></div>
    </div>
    <div class="row mb-3">
        <label for="pass" class="col-3">Password</label>
        <div class="col"><input type="password" name="pass" id="pass" class="form-control" required></div>
    </div>
    <div class="row mb-3">
        <label for="foto" class="col-3">Foto</label>
        <div class="col">
            <input type="file" name="foto" id="foto" class="form-control">
            <br>
            <img src="uploads/<?php echo htmlspecialchars($siswa['foto']); ?>" width="100" height="100" alt="Foto Siswa">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" name="submit">Update Data</button>
    </div>
</form>
