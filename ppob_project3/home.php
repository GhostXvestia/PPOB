<?php
session_start();
$nama = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPOB_project</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Memuat ikon Font Awesome -->
</head>

<body>
    <!-- Full Width Header -->
    <header class="bg-dark text-white text-center py-4">
        <div class="container">
            <h1 class="display-4">Web Pembayaran Listrik Pasca Bayar</h1>
            <p class="lead">Sistem Pembayaran Online yang Mudah dan Aman</p>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-secondary text-white text-center py-5">
        <div class="container">
            <h2 class="display-5">Selamat Datang :)<?php echo htmlspecialchars($nama); ?>!</h2>
            <p class="lead">Nikmati kemudahan dalam melakukan pembayaran listrik pasca bayar dengan sistem PPOB kami.</p>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-5">Layanan Kami</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_ziD_Hotwk3-UVIxvUTraOeJp-9GvfE7Wag&s" class="card-img-top" alt="Layanan 1">
                        <div class="card-body">
                            <h3 class="card-title">Layanan Ini</h3>
                            <p class="card-text">Deskripsi layanan 1 yang menyediakan kemudahan dalam melakukan transaksi pembayaran.</p>
                            <a href="#" class="btn btn-primary">Pelajari Lebih Lanjut</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_ziD_Hotwk3-UVIxvUTraOeJp-9GvfE7Wag&s" class="card-img-top" alt="Layanan 2">
                        <div class="card-body">
                            <h3 class="card-title">Layanan Itu</h3>
                            <p class="card-text">Deskripsi layanan 2 dengan fitur-fitur yang memudahkan pengguna dalam pengelolaan tagihan.</p>
                            <a href="#" class="btn btn-primary">Pelajari Lebih Lanjut</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ_ziD_Hotwk3-UVIxvUTraOeJp-9GvfE7Wag&s" class="card-img-top" alt="Layanan 3">
                        <div class="card-body">
                            <h3 class="card-title">Layanan Anu</h3>
                            <p class="card-text">Deskripsi layanan 3 yang menawarkan solusi cepat dan aman untuk semua kebutuhan pembayaran.</p>
                            <a href="#" class="btn btn-primary">Pelajari Lebih Lanjut</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024-2025 PPOB. All rights reserved.</p>
                </div>
                <div class="col-md-6">
                    <div class="social-icons">
                        <a href="https://x.com/__namasayaleo__" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.instagram.com/entitas_l/" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
