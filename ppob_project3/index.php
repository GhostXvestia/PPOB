<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPOB Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="power.png" alt="Logo" width="34" height="37" class="d-inline-block align-text-top">
                Home
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?page=admin/admin">
                            <img src="https://cdn-icons-png.flaticon.com/128/2302/2302715.png" alt="admin" width="30" height="24" class="d-inline-block align-text-top"> Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=level/level">
                            <img src="https://cdn-icons-png.flaticon.com/128/2785/2785482.png" alt="level" width="30" height="24" class="d-inline-block align-text-top"> Level
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=pelanggan/pelanggan">
                            <img src="https://cdn-icons-png.flaticon.com/128/2355/2355692.png" alt="pelanggan" width="30" height="24" class="d-inline-block align-text-top"> Pelanggan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=transaksi/transaksi">
                            <img src="https://cdn-icons-png.flaticon.com/128/2355/2355692.png" alt="transaksi" width="30" height="24" class="d-inline-block align-text-top"> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=penggunaan/penggunaan">
                            <img src="https://cdn-icons-png.flaticon.com/128/2355/2355692.png" alt="penggunaan" width="30" height="24" class="d-inline-block align-text-top"> Penggunaan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?page=tarif/tarif">
                            <img src="https://cdn-icons-png.flaticon.com/128/2355/2355692.png" alt="tarif" width="30" height="24" class="d-inline-block align-text-top"> Tarif
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <?php
        include "isi.php";
        ?>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>

</html>