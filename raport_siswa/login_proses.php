<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $error = "Username atau password salah";

    try {
        // 1. Login ADMIN
        $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && ($password === $admin['password'] || password_verify($password, $admin['password']))) {
            $_SESSION['id_admin'] = $admin['id_admin'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['level'] = 'admin';
            header('Location: admin.php');
            exit;
        }

        // 2. Login GURU
        $stmt = $pdo->prepare("SELECT * FROM guru WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $guru = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($guru && ($password === $guru['password'] || password_verify($password, $guru['password']))) {
            $_SESSION['id_guru'] = $guru['id_guru'];
            $_SESSION['username'] = $guru['username'];
            $_SESSION['nama_guru'] = $guru['nama_guru'];
            $_SESSION['level'] = 'guru';
            header('Location: walas.php');
            exit;
        }

        // 3. Login SISWA
        $stmt = $pdo->prepare("SELECT * FROM siswa WHERE username = :username");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($siswa && ($password === $siswa['password'] || password_verify($password, $siswa['password']))) {
            $_SESSION['id_siswa'] = $siswa['id_siswa'];
            $_SESSION['nama_siswa'] = $siswa['nama_siswa'];
            $_SESSION['nis'] = $siswa['nis'];
            $_SESSION['level'] = 'siswa';
            header('Location: siswa.php');
            exit;
        }

        // Jika tidak ditemukan
        $error = "Username atau password tidak cocok";
    } catch (PDOException $e) {
        $error = "Database error: " . $e->getMessage();
    }
}
?>

<!-- Tampilan Form Login -->
<!DOCTYPE html>
<html>
<head>
    <title>Login Raport Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Login Aplikasi Raport</h2>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="mt-3">
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>
</body>
</html>
