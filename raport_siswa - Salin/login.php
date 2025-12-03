<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Portal Akademik</title>
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border-radius: 1.5rem;
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            border: none;
        }
        .login-banner {
            background-image: linear-gradient(to right, rgba(21, 9, 84, 0.8), rgba(28, 14, 125, 0.8)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            padding: 4rem;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-banner h1 {
            font-weight: 700;
        }
        .login-form {
            padding: 3rem;
        }
        .form-control-lg {
            border-radius: 0.75rem;
            padding: 0.75rem 1.25rem;
        }
        .input-group .form-control-lg {
            padding-left: 3rem;
        }
        .input-group-text {
            background-color: transparent;
            border: none;
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            font-size: 1.2rem;
            color: #6c757d;
        }
        .btn-primary {
            background-color: #4a3aff;
            border-color: #4a3aff;
            border-radius: 0.75rem;
            padding: 0.75rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #3526c2;
            border-color: #3526c2;
        }
        .form-check-label {
            color: #6c757d;
        }
        .footer-link {
            text-decoration: none;
            font-weight: 500;
        }
        .brand-logo {
            font-size: 2.5rem;
            color: #4a3aff;
        }
    </style>
</head>
<body>
    <section class="login-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card login-card">
                        <div class="row g-0">
                            <!-- Kolom Banner (Sembunyi di mobile) -->
                            <div class="col-md-6 d-none d-md-block">
                                <div class="login-banner">
                                    <h1 class="mb-3">Portal Akademik Siswa & Guru</h1>
                                    <p class="lead">Kelola data akademik, nilai, dan kemajuan belajar dengan mudah di satu tempat.</p>
                                </div>
                            </div>

                            <!-- Kolom Form Login -->
                            <div class="col-md-6">
                                <div class="login-form">
                                    <div class="text-center mb-4">
                                        <i class="bi bi-book-half brand-logo"></i>
                                        <h1 class="fs-4 card-title fw-bold mt-2">Login Akun Anda</h1>
                                        <p class="text-muted">Selamat datang kembali!</p>
                                    </div>
                                    
                                    <!-- Form Login (Struktur sama dengan kode asli) -->
                                    <form method="POST" action="login_proses.php" class="needs-validation" novalidate="" autocomplete="off">
                                        <div class="mb-3">
                                            <label class="mb-2 text-muted" for="username">Username</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                                <input id="username" type="text" class="form-control form-control-lg" name="username" required autofocus>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="text-muted" for="password">Password</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                                <input id="password" type="password" class="form-control form-control-lg" name="password" required>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <div class="form-check">
                                                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                                                <label for="remember" class="form-check-label">Ingat Saya</label>
                                            </div>
                                            <a href="forgot.html" class="footer-link small">Lupa Password?</a>
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                Login
                                            </button>
                                        </div>
                                    </form>
                                    <!-- Akhir Form Login -->
                                    
                                    <div class="text-center mt-4">
                                        <p class="text-muted">Lihat seputar <a href="https://smkn2mgl.sch.id/" class="footer-link">SMK N2 Magelang</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4 text-muted small">
                        Copyright © 2024 — Portal Akademik
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>
</html>