<?php
include 'config.php';

if (isset($_GET['id'])) {
    $nis = $_GET['id'];

    try {
        $query = "DELETE FROM tb_siswa WHERE nis = :nis";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':nis', $nis);

        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            header('Location: index.php?status=error');
            exit;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: index.php');
    exit;
}
?>
