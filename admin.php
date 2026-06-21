<?php
session_start();
$password_admin = 'Nexus2026!'; // Ganti dengan password yang aman
$dataFile = 'data/data.json';

// Cek apakah file JSON ada, jika tidak, hentikan eksekusi
if (!file_exists($dataFile)) {
    die("Error: File data.json tidak ditemukan. Buat folder 'data' dan file 'data.json' terlebih dahulu.");
}

// Proses Login
if (isset($_POST['login'])) {
    if ($_POST['password'] === $password_admin) {
        $_SESSION['logged_in'] = true;
    } else {
        $error = "Password yang Anda masukkan salah!";
    }
}

// Proses Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// ==========================================
// TAMPILAN HALAMAN LOGIN
// ==========================================
if (!isset($_SESSION['logged_in'])) {
?>
    <!DOCTYPE html>
    <html lang="id">

    <head>
        <title>Login Admin - Nexus CMS</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f4f6f9;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .login-box {
                width: 400px;
                margin: 10vh auto;
            }

            .login-logo {
                font-size: 2rem;
                font-weight: bold;
                text-align: center;
                margin-bottom: 20px;
                color: #343a40;
            }
        </style>
    </head>

    <body>
        <div class="login-box">
            <div class="login-logo">NEXUS<span class="text-primary">CMS</span></div>
            <div class="card shadow border-0 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <p class="text-center text-muted mb-4">Masuk untuk mengelola konten website</p>
                    <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary w-100 btn-lg rounded-pill">Masuk ke Dasbor</button>
                    </form>
                </div>
            </div>
        </div>
    </body>

    </html>
<?php
    exit;
}

// ==========================================
// PROSES PENYIMPANAN DATA CMS
// ==========================================
if (isset($_POST['simpan'])) {
    $newData = $_POST;
    unset($newData['simpan']); // Hapus array tombol simpan agar tidak masuk ke JSON

    // Simpan data kembali ke file JSON
    file_put_contents($dataFile, json_encode($newData, JSON_PRETTY_PRINT));
    $sukses = "Perubahan konten berhasil disimpan dan langsung tayang!";
}

// Baca Data Saat Ini untuk ditampilkan di form
$currentData = json_decode(file_get_contents($dataFile), true);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin - Nexus CMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="assets/admin.css">
</head>

<body>

    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-hexagon-fill text-primary me-2"></i>NEXUS CMS
        </div>
        <div class="mt-3">
            <a href="#" class="nav-link active"><i class="bi bi-speedometer2"></i> Editor Konten</a>
            <a href="index.php" target="_blank" class="nav-link"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            <a href="admin.php?logout=true" class="nav-link text-danger mt-5"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <nav class="top-navbar">
            <h5 class="m-0 fw-bold text-secondary">Manajemen Profil Perusahaan</h5>
            <div class="d-flex align-items-center">
                <span class="me-3 fw-bold text-primary"><i class="bi bi-person-circle fs-5 me-2 align-middle"></i>Administrator</span>
            </div>
        </nav>

        <div class="content-wrapper">

            <?php if (isset($sukses)): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> <?= $sukses; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-lg-8">

                        <div class="card">
                            <div class="card-header"><i class="bi bi-globe me-2 text-primary"></i> Identitas Website</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Perusahaan / Merek</label>
                                    <input type="text" name="nama_perusahaan" class="form-control" value="<?= htmlspecialchars($currentData['nama_perusahaan'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Teks Slogan (Hero Halaman Depan)</label>
                                    <textarea name="hero_deskripsi" class="form-control" rows="2" placeholder="Kalimat penyambut di halaman utama..."><?= htmlspecialchars($currentData['hero_deskripsi'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header"><i class="bi bi-building me-2 text-primary"></i> Profil Perusahaan</div>
                            <div class="card-body">
                                <div class="mb-4">
                                    <label class="form-label">Sejarah / Tentang Kami</label>
                                    <textarea name="tentang_kami" class="form-control" rows="5"><?= htmlspecialchars($currentData['tentang_kami'] ?? '') ?></textarea>
                                    <small class="text-muted">Muncul di halaman beranda bagian Tentang Kami.</small>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Visi Perusahaan</label>
                                    <textarea name="visi" class="form-control" rows="3"><?= htmlspecialchars($currentData['visi'] ?? '') ?></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Misi Poin 1</label>
                                        <textarea name="misi1" class="form-control" rows="3"><?= htmlspecialchars($currentData['misi1'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Misi Poin 2</label>
                                        <textarea name="misi2" class="form-control" rows="3"><?= htmlspecialchars($currentData['misi2'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Misi Poin 3</label>
                                        <textarea name="misi3" class="form-control" rows="3"><?= htmlspecialchars($currentData['misi3'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Misi Poin 4</label>
                                        <textarea name="misi4" class="form-control" rows="3"><?= htmlspecialchars($currentData['misi4'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <h5 class="mb-3">Siap mempublikasikan?</h5>
                                <button type="submit" name="simpan" class="btn btn-light w-100 fw-bold text-primary btn-lg shadow-sm">
                                    <i class="bi bi-cloud-arrow-up-fill me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header"><i class="bi bi-headset me-2 text-primary"></i> Informasi Kontak</div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Email Utama</label>
                                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($currentData['email'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Telepon / WhatsApp</label>
                                    <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($currentData['telepon'] ?? '') ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Alamat Lengkap</label>
                                    <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($currentData['alamat'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>