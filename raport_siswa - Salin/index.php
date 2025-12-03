<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 
 <?php
session_start();
require_once 'config.php'; 

include 'navbar.php';

if (!isset($_SESSION['level']) && !isset($_SESSION['nis'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="container mt-4">
    <h1>Selamat datang di Web Sekolah</h1>
   
  <?php
 
  if(isset($_GET['page'])){
		$page = $_GET['page'];
 
		switch ($page) {
			case 'siswa':
				include "siswa.php";
				break;
        case 'dsiswa':
          include "dsiswa.php";
          break;

          case 'nilai':
            if ($_SESSION['level'] === 'petugas'){
                if (isset($_GET['nis']) && !empty($_GET['nis'])){
                    $nis = $_GET['nis'];
                    include 'nilai.php';
                } else {
                    echo "<center><h3>parameter NIS tidak valid!</h3></center>";
                }
            } else {
                echo "<center><h3>akses di tolak! halaman ini hanya untuk petugas.</h3></center>";
            }
            break;

            case 'bayar':
                include 'bayar.php';
                break;

                default:
                echo "<center><h3>maaf, halaman tidak ditemukan!</h3></center>";
                break;

           
        }
    } else {
        //tampilkan konten berdasarkan level pengguna
        if (isset($_SESSION['level'])){
            switch ($_SESSION['level']){
                case 'admin':
                    include 'admin.php';
                    break;

                    case 'petugas':
                        include 'petugas.php';
                        break;

                        case 'wakasek':
                            include 'wakasek.php';
                            break;

                            case 'walikelas':
                                include 'walas.php';
                                break;
            }
        }elseif (isset($_SESSION['nis'])){
            include 'siswa.php';
        } else {
            include 'home.php';
        }
    }
           
    
    // Menampilkan konten untuk siswa jika ada session nis
    if (isset($_SESSION['nis'])) {
        include 'siswa.php';  // Konten untuk siswa
    }
    ?>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  