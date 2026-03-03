<?php
require_once 'Mahasiswa.php';
require_once 'Dosen.php';
require_once 'Admin.php';

$mhs = new Mahasiswa("Andi Saputra", "andi@mail.com", "202312345");
$dsn = new Dosen("Budi Santoso", "budi@mail.com", "00112233");
$adm = new Admin("Siti Aminah", "admin@mail.com", "ADM01");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pengguna Kampus</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
        }

        .main-box {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .card-custom {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card-custom:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .icon-box {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .title-role {
            font-weight: bold;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark shadow-sm">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            <i class="fa-solid fa-graduation-cap me-2"></i>
            Sistem Pengguna Kampus
        </span>
    </div>
</nav>

<div class="container py-5">
    <div class="main-box">

        <h3 class="text-center mb-5 fw-bold">Data Pengguna</h3>

        <div class="row g-4">

            <!-- Mahasiswa -->
            <div class="col-md-4">
                <div class="card card-custom text-center p-4">
                    <div class="icon-box text-primary">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div class="title-role text-primary">Mahasiswa</div>
                    <p><strong>Nama:</strong><br><?= $mhs->getNama(); ?></p>
                    <p><strong>Email:</strong><br><?= $mhs->getEmail(); ?></p>
                    <p><strong>NIM:</strong><br><?= $mhs->getNim(); ?></p>
                </div>
            </div>

            <!-- Dosen -->
            <div class="col-md-4">
                <div class="card card-custom text-center p-4">
                    <div class="icon-box text-success">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div class="title-role text-success">Dosen</div>
                    <p><strong>Nama:</strong><br><?= $dsn->getNama(); ?></p>
                    <p><strong>Email:</strong><br><?= $dsn->getEmail(); ?></p>
                    <p><strong>NIDN:</strong><br><?= $dsn->getNidn(); ?></p>
                </div>
            </div>

            <!-- Admin -->
            <div class="col-md-4">
                <div class="card card-custom text-center p-4">
                    <div class="icon-box text-danger">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <div class="title-role text-danger">Admin</div>
                    <p><strong>Nama:</strong><br><?= $adm->getNama(); ?></p>
                    <p><strong>Email:</strong><br><?= $adm->getEmail(); ?></p>
                    <p><strong>ID Admin:</strong><br><?= $adm->getIdAdmin(); ?></p>
                </div>
            </div>

        </div>

    </div>
</div>

</body>
</html>