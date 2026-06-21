<?php
// Judul halaman dibuat dinamis menyesuaikan nama perusahaan di JSON
$pageTitle = "Beranda - " . ($websiteData['nama_perusahaan'] ?? 'PT Nexus Research Publishing');
include 'components/header.php';
?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold text-nexus mb-3"><?= htmlspecialchars($websiteData['nama_perusahaan'] ?? '') ?></h1>
        <p class="lead text-muted mb-4"><?= htmlspecialchars($websiteData['hero_deskripsi'] ?? '') ?></p>
        <a href="#about" class="btn btn-primary bg-nexus btn-lg px-4 rounded-pill">Mengenal Lebih Dekat</a>
    </div>
</div>

<div class="container mt-5 pt-4" id="about">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-nexus">Tentang Kami</h2>
                <div class="mx-auto" style="width: 50px; height: 3px; background-color: #0d47a1;"></div>
            </div>

            <div style="text-align: justify; font-size: 1.05rem;">
                <?= nl2br(htmlspecialchars($websiteData['tentang_kami'] ?? '')) ?>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 border-top border-primary border-4">
                <div class="card-body p-4">
                    <h3 class="card-title fw-bold text-nexus mb-3"><i class="bi bi-eye-fill me-2"></i> Visi</h3>
                    <p class="card-text" style="text-align: justify; font-style: italic;">
                        "<?= htmlspecialchars($websiteData['visi'] ?? '') ?>"
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm border-0 border-top border-primary border-4">
                <div class="card-body p-4">
                    <h3 class="card-title fw-bold text-nexus mb-3"><i class="bi bi-bullseye me-2"></i> Misi</h3>
                    <ul class="card-text text-start" style="text-align: justify;">
                        <?php if (!empty($websiteData['misi1'])): ?>
                            <li class="mb-2"><?= htmlspecialchars($websiteData['misi1']) ?></li>
                        <?php endif; ?>

                        <?php if (!empty($websiteData['misi2'])): ?>
                            <li class="mb-2"><?= htmlspecialchars($websiteData['misi2']) ?></li>
                        <?php endif; ?>

                        <?php if (!empty($websiteData['misi3'])): ?>
                            <li class="mb-2"><?= htmlspecialchars($websiteData['misi3']) ?></li>
                        <?php endif; ?>

                        <?php if (!empty($websiteData['misi4'])): ?>
                            <li class="mb-2"><?= htmlspecialchars($websiteData['misi4']) ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>