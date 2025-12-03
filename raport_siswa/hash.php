<?php
require_once 'config.php';

// Fungsi hashing aman
function hashPasswordIfNeeded($table, $id_field, $password_field, $pdo) {
    try {
        // Ambil semua data
        $stmt = $pdo->query("SELECT $id_field, $password_field FROM $table");
        $data = $stmt->fetchAll();

        foreach ($data as $row) {
            $id = $row[$id_field];
            $password = $row[$password_field];

            // Hanya hash jika belum di-hash (tidak diawali dengan '$2y$')
            if (!str_starts_with($password, '$2y$')) {
                $hashed = password_hash($password, PASSWORD_DEFAULT);

                // Update password di database
                $update = $pdo->prepare("UPDATE $table SET $password_field = :hashed WHERE $id_field = :id");
                $update->execute([
                    ':hashed' => $hashed,
                    ':id' => $id
                ]);

                echo "✅ Password $table ID $id berhasil di-hash.<br>";
            } else {
                echo "✔️  Password $table ID $id sudah di-hash.<br>";
            }
        }
    } catch (PDOException $e) {
        echo "❌ Error pada tabel $table: " . $e->getMessage() . "<br>";
    }
}

// Jalankan untuk setiap tabel
hashPasswordIfNeeded('guru', 'id_guru', 'password', $pdo);
hashPasswordIfNeeded('siswa', 'id_siswa', 'password', $pdo);
hashPasswordIfNeeded('admin', 'id_admin', 'password', $pdo);

echo "<br><b>Selesai memproses semua password.</b>";
?>
