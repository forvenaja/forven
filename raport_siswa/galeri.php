<?php
include 'config.php';

// Definisikan path ke folder tempat gambar diunggah.
// Sesuaikan nama folder ini jika berbeda.
$uploadDir = 'uploads/';

// Siapkan array untuk menampung data galeri
$galleries = [];

try {
    // Buat query untuk mengambil semua data dari tabel galeri, diurutkan dari yang terbaru
    $stmt = $pdo->query("SELECT judul, deskripsi, nama_file FROM galeri ORDER BY tanggal_upload DESC");
    
    // Ambil semua data sebagai array asosiatif
    $galleries = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // Jika terjadi error saat koneksi atau query, hentikan eksekusi dan tampilkan pesan
    // (Ini lebih baik untuk debugging, bisa diubah menjadi pesan yang lebih ramah pengguna)
    die("Error: Tidak dapat mengambil data dari galeri. " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto - SMKN 2 Magelang (Inspirasi)</title>
    <style>
        /* Gaya Umum */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f2f5; /* Warna latar belakang lembut */
            color: #333;
        }

        /* Header */
        header {
            background-color: #2c3e50; /* Warna biru tua seperti navigasi SMKN 2 Magelang */
            color: white;
            padding: 20px 0;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: relative; /* Penambahan baru: untuk posisi tombol login */
        }

        /* == PENAMBAHAN BARU: Gaya untuk Tombol Login == */
        .login-button {
            position: absolute;
            top: 50%;
            right: 25px;
            transform: translateY(-50%);
            background-color: #3498db; /* Warna biru yang cerah */
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: background-color 0.3s ease;
        }

        .login-button:hover {
            background-color: #2980b9; /* Warna biru sedikit lebih gelap saat hover */
        }
        /* == AKHIR PENAMBAHAN BARU == */

        header .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            max-width: 960px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header .logo {
            max-height: 70px; /* Ukuran logo yang lebih proporsional */
            margin-right: 20px;
            border-radius: 5px; /* Sedikit lengkungan pada logo */
        }

        header h1 {
            margin: 0;
            font-size: 2.5em;
            font-weight: 600;
        }

        /* Kontainer Galeri */
        .gallery-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Kolom responsif */
            gap: 25px; /* Jarak antar gambar */
        }

        /* Item Galeri */
        .gallery-item {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); /* Bayangan lebih halus */
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .gallery-item:hover {
            transform: translateY(-5px); /* Efek melayang saat hover */
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .gallery-item img {
            width: 100%;
            height: 220px; /* Tinggi gambar yang konsisten */
            object-fit: cover; /* Memastikan gambar terisi penuh tanpa distorsi */
            display: block;
        }

        .gallery-item .description {
            padding: 15px;
            text-align: center;
            font-size: 1em;
            color: #555;
            line-height: 1.5;
        }

        .gallery-item .description h3 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #2c3e50;
            font-size: 1.2em;
        }

        /* Gaya untuk pesan jika galeri kosong */
        .empty-gallery-message {
            grid-column: 1 / -1; /* Membuat pesan mencakup semua kolom grid */
            text-align: center;
            padding: 50px 20px;
            color: #777;
            font-style: italic;
        }

        /* Responsif */
        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8em;
            }
            header .logo {
                max-height: 50px;
            }
            .gallery-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            }
            /* == PENAMBAHAN BARU: Responsif untuk tombol login == */
            .login-button {
                padding: 6px 12px;
                font-size: 0.9em;
                right: 15px;
            }
        }

        @media (max-width: 480px) {
            header .logo-container {
                flex-direction: column;
            }
            header .logo {
                margin-bottom: 10px;
                margin-right: 0;
            }
            header h1 {
                font-size: 1.5em;
            }
            .gallery-grid {
                grid-template-columns: 1fr; /* Satu kolom di layar sangat kecil */
            }
            .gallery-item img {
                height: 180px;
            }
             /* == PENAMBAHAN BARU: Responsif untuk tombol login di layar kecil == */
            .login-button {
                position: static; /* Ubah posisi menjadi statis */
                transform: none; /* Hapus transformasi */
                display: inline-block; /* Agar bisa diberi margin */
                margin-top: 15px; /* Beri jarak dari judul */
            }
        }
    </style>
</head>
<body>

    <header>
        <!-- == PENAMBAHAN BARU: Tombol Login == -->
        <!-- Ubah 'login.php' jika nama file login Anda berbeda -->
        <a href="login.php" class="login-button">Login</a>

        <div class="logo-container">
            <img src="logo smk.jpg" alt="Logo SMKN 2 Magelang" class="logo">
            <h1>Galeri Foto SMKN 2 Magelang</h1>
        </div>
    </header>

    <div class="gallery-container">
        <div class="gallery-grid">
            
            <?php if (empty($galleries)): ?>
                <!-- Tampilkan pesan ini jika tidak ada data di tabel galeri -->
                <div class="empty-gallery-message">
                    <p>Saat ini belum ada foto yang diunggah ke galeri.</p>
                </div>
            <?php else: ?>
                <!-- Lakukan perulangan untuk setiap foto yang ada di database -->
                <?php foreach ($galleries as $foto): ?>
                    <div class="gallery-item">
                        <!-- Path gambar: folder upload + nama file dari database -->
                        <!-- htmlspecialchars digunakan untuk keamanan -->
                        <img src="<?= htmlspecialchars($uploadDir . $foto['nama_file']) ?>" alt="<?= htmlspecialchars($foto['judul']) ?>">
                        <div class="description">
                            <h3><?= htmlspecialchars($foto['judul']) ?></h3>
                            <p><?= htmlspecialchars($foto['deskripsi']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>