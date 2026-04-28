<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>SIAKAD Lite - Sistem Informasi Akademik</title>
    
    <!-- Custom fonts for this template-->
    <link href="admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Main CSS File -->
    <link href="../assets/css/main.css" rel="stylesheet">
    <link href="admin/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        .hero-section {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            padding: 100px 0;
            min-height: 80vh;
            display: flex;
            align-items: center;
        }
        .hero-img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>

<body>
    <?php
    require_once '../../backend/koneksi.php';
    require_once '../../backend/auth.php';

    $db = new Database();
    $conn = $db->getConnection();
    $auth = new Auth($conn);
    ?>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand text-primary font-weight-bold" href="index.php">
                <i class="fas fa-university mr-2"></i>SIAKAD Lite
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <?php if (!$auth->isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-primary font-weight-bold" href="auth/login.php">Login</a>
                        </li>
                        <li class="nav-item ml-lg-3">
                            <a class="btn btn-primary btn-sm rounded-pill px-4" href="auth/register.php">Register</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <span class="nav-link text-gray-600">Halo, <?= $auth->getUserName() ?></span>
                        </li>
                        <li class="nav-item ml-lg-3">
                            <a class="btn btn-primary btn-sm rounded-pill px-4" href="admin/index.php">Dashboard</a>
                        </li>
                        <li class="nav-item ml-2">
                            <a class="nav-link text-danger" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 font-weight-bold mb-4">Kelola Data Akademik Lebih Mudah & Cepat</h1>
                    <p class="lead mb-5">Platform terintegrasi untuk mahasiswa, dosen, dan staf administrasi dalam mengelola perkuliahan, jadwal, dan data akademik lainnya.</p>
                    <?php if (!$auth->isLoggedIn()): ?>
                        <a href="auth/login.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill text-primary font-weight-bold shadow">Mulai Sekarang</a>
                    <?php else: ?>
                        <a href="admin/index.php" class="btn btn-light btn-lg px-5 py-3 rounded-pill text-primary font-weight-bold shadow">Buka Dashboard</a>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0">
                    <img src="admin/img/undraw_posting_photo.svg" alt="SIAKAD" class="hero-img">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="font-weight-bold">Fitur Utama</h2>
                <div class="bg-primary mx-auto" style="width: 50px; height: 3px;"></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body text-center">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                            <h5 class="font-weight-bold">Penjadwalan</h5>
                            <p class="text-muted">Pengaturan jadwal kuliah yang terorganisir untuk setiap prodi dan dosen.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body text-center">
                            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                                <i class="fas fa-book fa-2x"></i>
                            </div>
                            <h5 class="font-weight-bold">KRS Online</h5>
                            <p class="text-muted">Mahasiswa dapat mengambil mata kuliah secara online sesuai dengan prodi masing-masing.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100 p-3">
                        <div class="card-body text-center">
                            <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 60px; height: 60px;">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                            <h5 class="font-weight-bold">Multi Role</h5>
                            <p class="text-muted">Akses khusus untuk Admin, Dosen, dan Mahasiswa dengan fitur yang disesuaikan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-4 mt-auto">
        <div class="container text-center">
            <p class="text-muted mb-0">&copy; <?= date('Y') ?> SIAKAD Lite. All rights reserved.</p>
        </div>
    </footer>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Yakin ingin keluar?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Pilih "Logout" di bawah jika Anda siap untuk mengakhiri sesi Anda saat ini.</div>
                <div class="modal-footer">
                    <form method="POST" action="admin/index.php">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
                        <button class="btn btn-primary" type="submit" name="logout">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="admin/vendor/jquery/jquery.min.js"></script>
    <script src="admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>