<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Galeri: SMK Negeri 2 Magelang</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,.05);
        }
        .journal-title {
            font-family: 'Lora', serif;
            font-weight: 700;
            color: #212529;
        }
        .journal-meta {
            font-family: 'Poppins', sans-serif;
            font-size: 0.9rem;
            color: #6c757d;
        }
        .journal-content p {
            font-family: 'Lora', serif;
            line-height: 1.8;
            font-size: 1.1rem;
            text-align: justify;
        }
        .journal-content h2 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            color: #0d6efd;
            margin-top: 2rem;
            margin-bottom: 1rem;
            border-left: 4px solid #0d6efd;
            padding-left: 1rem;
        }
        .blockquote {
            border-left: 4px solid #ced4da;
            padding-left: 1.5rem;
            font-style: italic;
            color: #495057;
        }
        .gallery-img {
            border-radius: 0.75rem;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            margin-top: 1rem;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }
        .gallery-img:hover {
            transform: scale(1.03);
        }
        figcaption {
            font-size: 0.85rem;
            color: #6c757d;
            text-align: center;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>

    <!-- Header Navbar dengan Tambahan Tombol Login -->
    <nav class="navbar navbar-expand-lg sticky-top">
      <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="#">
          <i class="bi bi-images"></i>
          Galeri Jurnal
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="#">Tentang</a>
                </li>
                <!-- TOMBOL LOGIN YANG DITAMBAHKAN -->
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    <a class="btn btn-primary" href="login.php">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login Portal
                    </a>
                </li>
            </ul>
        </div>
      </div>
    </nav>

    <!-- Konten Jurnal (Tidak ada perubahan di sini) -->
    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <article>
                    <header class="mb-4 text-center">
                        <p class="journal-meta">Diterbitkan pada: 16 Juli 2025</p>
                        <h1 class="journal-title display-5">SMK Negeri 2 Magelang: Mencetak Generasi Kompeten di Jantung Kota Sejuta Bunga</h1>
                        <p class="lead text-muted">Sebuah Tinjauan Mendalam tentang Visi, Prestasi, dan Kontribusi SKANIDA untuk Dunia Kerja.</p>
                    </header>

                    <figure class="text-center">
                        <img src="https://images.unsplash.com/photo-1562774053-701939374585?q=80&w=2070&auto=format&fit=crop" class="img-fluid gallery-img" alt="Gedung Sekolah SMK N 2 Magelang">
                        <figcaption>Gedung utama SMK N 2 Magelang yang menjadi saksi lahirnya ribuan talenta profesional.</figcaption>
                    </figure>

                    <section class="journal-content">
                        <p>Di tengah pesatnya perkembangan industri dan teknologi, pendidikan vokasi memegang peranan krusial sebagai jembatan antara dunia pendidikan dan kebutuhan tenaga kerja. Salah satu institusi yang secara konsisten membuktikan komitmennya dalam misi ini adalah SMK Negeri 2 Magelang. Dikenal dengan sebutan "SKANIDA", sekolah ini telah menjadi ikon pendidikan kejuruan di Magelang, melahirkan lulusan yang tidak hanya terampil, tetapi juga berkarakter dan siap bersaing di kancah global.</p>

                        <h2>Visi yang Menjulang: Takwa, Karakter, dan Kompetensi</h2>
                        <p>Fondasi utama dari seluruh kegiatan di SMK N 2 Magelang adalah visinya yang kuat: "Terwujudnya lulusan yang bertakwa, berkarakter, kompeten, dan berdaya saing global." Visi ini bukan sekadar slogan, melainkan napas yang diimplementasikan dalam kurikulum, kegiatan ekstrakurikuler, dan budaya sekolah. Sekolah ini percaya bahwa keahlian teknis (hard skill) harus diimbangi dengan kekuatan mental dan akhlak (soft skill) untuk menciptakan individu yang utuh.</p>
                        
                        <figure class="row align-items-center my-5">
                            <div class="col-md-6">
                                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2070&auto=format&fit=crop" class="img-fluid gallery-img" alt="Siswa belajar di kelas">
                                <figcaption>Suasana belajar interaktif di salah satu ruang kelas.</figcaption>
                            </div>
                            <div class="col-md-6">
                                <blockquote class="blockquote">
                                    "Kami tidak hanya mengajar siswa cara bekerja, tetapi juga cara berpikir kritis, beradaptasi, dan berinovasi. Itulah kunci untuk bertahan dan berkembang di masa depan."
                                    <footer class="blockquote-footer mt-2">Kepala Sekolah</footer>
                                </blockquote>
                            </div>
                        </figure>

                        <h2>Pusat Keunggulan dengan Jurusan Relevan</h2>
                        <p>Sebagai salah satu SMK Pusat Keunggulan, SKANIDA menawarkan konsentrasi keahlian yang dirancang untuk menjawab tantangan zaman. Beberapa di antaranya adalah:</p>
                        <ul>
                            <li><strong>Pengembangan Perangkat Lunak dan Gim (PPLG):</strong> Mencetak para programmer dan developer muda.</li>
                            <li><strong>Teknik Jaringan Komputer dan Telekomunikasi (TJKT):</strong> Mempersiapkan ahli infrastruktur jaringan dan siber.</li>
                            <li><strong>Akuntansi dan Keuangan Lembaga (AKL):</strong> Menghasilkan tenaga profesional di bidang keuangan yang teliti.</li>
                            <li><strong>Manajemen Perkantoran dan Layanan Bisnis (MPLB):</strong> Membentuk calon manajer kantor dan ahli administrasi modern.</li>
                            <li><strong>Pemasaran:</strong> Melatih para digital marketer dan wirausahawan kreatif.</li>
                        </ul>
                        <p>Setiap jurusan didukung oleh fasilitas modern, termasuk laboratorium komputer terkini dan ruang praktik yang memadai, memungkinkan siswa untuk belajar dengan skenario yang mendekati kondisi dunia kerja nyata.</p>

                        <h2>Prestasi dan Kemitraan Sebagai Bukti Nyata</h2>
                        <p>Kualitas pendidikan di SMK N 2 Magelang tercermin dari berbagai prestasi yang diraih siswanya, terutama dalam ajang Lomba Kompetensi Siswa (LKS). Namun, prestasi sesungguhnya diukur dari keberhasilan para alumninya. Melalui program kemitraan industri yang solid, siswa mendapatkan kesempatan magang di perusahaan-perusahaan ternama. Hubungan simbiosis ini tidak hanya memberikan pengalaman berharga bagi siswa, tetapi juga memudahkan industri dalam menjaring talenta-talenta terbaik langsung dari sumbernya.</p>
                        
                        <figure>
                             <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?q=80&w=2070&auto=format&fit=crop" class="img-fluid gallery-img" alt="Siswa magang di industri">
                             <figcaption>Siswa mendapatkan pengalaman langsung di dunia industri melalui program magang (PKL).</figcaption>
                        </figure>

                        <p>Pada akhirnya, SMK Negeri 2 Magelang lebih dari sekadar sebuah lembaga pendidikan. Ia adalah kawah candradimuka, tempat para generasi muda ditempa menjadi profesional yang tangguh, beretika, dan siap memberikan kontribusi nyata bagi kemajuan bangsa. Dengan terus berinovasi dan beradaptasi, SKANIDA membuktikan bahwa sekolah kejuruan adalah pilar penting dalam membangun masa depan Indonesia yang lebih cerah.</p>
                    </section>
                </article>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-4 mt-5">
        <div class="container">
            <p class="mb-0">© 2025 Portal Akademik. All Rights Reserved.</p>
            <p class="mb-0">Jurnal Galeri Edisi Pendidikan Vokasi</p>
        </div>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>