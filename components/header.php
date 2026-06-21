<?php
// Mencegah website ditampilkan di dalam iframe website lain (mencegah Clickjacking)
header("X-Frame-Options: SAMEORIGIN");

// Mengaktifkan filter XSS bawaan browser
header("X-XSS-Protection: 1; mode=block");

// Mencegah browser menebak-nebak tipe konten (mencegah eksploitasi MIME)
header("X-Content-Type-Options: nosniff");

// Memaksa browser selalu menggunakan HTTPS (HSTS)
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");

$websiteData = json_decode(file_get_contents('data/data.json'), true);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'PT Nexus Research Publishing' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');

        body {
            font-family: 'Montserrat', sans-serif;
        }

        .bg-nexus {
            background-color: #0d47a1 !important;
        }

        /* Biru Profesional */
        .text-nexus {
            color: #0d47a1 !important;
        }

        .hero-section {
            background-color: #f8f9fa;
            padding: 100px 0;
        }

        .navbar-brand img {
            max-height: 45px;
            width: auto;
            object-fit: contain;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-nexus shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="assets/logo1.png" alt="Logo PT Nexus Research Publishing">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Jurnal Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Kontak</a></li>
                </ul>
            </div>
        </div>
    </nav>