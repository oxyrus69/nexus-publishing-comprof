<?php
$pageTitle = "Layanan & Jurnal Kami - PT Nexus Research Publishing";
include 'components/header.php';
?>

<div class="container mt-5 pt-4 mb-5" style="min-height: 50vh;">

    <!-- ========================================== -->
    <!-- BAGIAN 1: LAYANAN UTAMA KAMI               -->
    <!-- ========================================== -->
    <div class="text-center mb-4">
        <h2 class="fw-bold text-nexus">Layanan Utama Kami</h2>
        <div class="mx-auto" style="width: 50px; height: 3px; background-color: #0d47a1;"></div>
    </div>

    <div class="row justify-content-center mb-5 pb-4 border-bottom">
        <div class="col-md-10">
            <div class="card shadow-sm border-0 text-center p-4 border-top border-primary border-4 bg-light">
                <div class="card-body">
                    <i class="bi bi-journal-richtext text-nexus" style="font-size: 4rem;"></i>
                    <h3 class="mt-3 fw-bold">Penerbitan Jurnal dan Terbitan Berkala Lainnya</h3>
                    <p class="text-muted mt-3" style="font-size: 1.1rem;">Kami melayani aktivitas penerbitan buku, proceeding, brosur, pamflet, dan publikasi ilmiah lainnya secara terstruktur, profesional, dan akuntabel untuk menjangkau pembaca di tingkat nasional hingga internasional.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- BAGIAN 2: DAFTAR JURNAL KAMI               -->
    <!-- ========================================== -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-nexus">Publikasi Jurnal Kami</h2>
        <p class="text-muted">Koleksi jurnal ilmiah yang kami kelola dan terbitkan.</p>
        <div class="mx-auto" style="width: 50px; height: 3px; background-color: #0d47a1;"></div>
    </div>

    <!-- Daftar Jurnal (Grid) -->
    <div class="row justify-content-center g-4">

        <!-- Jurnal 1 -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <!-- Gambar Dibungkus Tautan -->
                <a href="#">
                    <img src="assets/ijcd.png" class="mx-auto mt-3 shadow-sm d-block rounded" alt="Cover IJCD" style="height: 350px; width: 250px; object-fit: cover;">
                </a>
                <div class="card-body text-center mt-2">
                    <!-- Judul Dibungkus Tautan -->
                    <a href="#" class="text-decoration-none">
                        <h5 class="card-title fw-bold text-nexus fs-6">International Journal of Computational Intelligence & Digital Systems</h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Jurnal 2 -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <a href="#">
                    <img src="assets/ijeip.png" class="mx-auto mt-3 shadow-sm d-block rounded" alt="Cover IJEIP" style="height: 350px; width: 250px; object-fit: cover;">
                </a>
                <div class="card-body text-center mt-2">
                    <a href="#" class="text-decoration-none">
                        <h5 class="card-title fw-bold text-nexus fs-6">International Journal of Educational Innovation & Pedagogy</h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Jurnal 3 -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <a href="#">
                    <img src="assets/jsmb.png" class="mx-auto mt-3 shadow-sm d-block rounded" alt="Cover JSMB" style="height: 350px; width: 250px; object-fit: cover;">
                </a>
                <div class="card-body text-center mt-2">
                    <a href="#" class="text-decoration-none">
                        <h5 class="card-title fw-bold text-nexus fs-6">Journal of Strategic Management & Business Nexus</h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Jurnal 4 -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <a href="#">
                    <img src="assets/jsaf.png" class="mx-auto mt-3 shadow-sm d-block rounded" alt="Cover JSAF" style="height: 350px; width: 250px; object-fit: cover;">
                </a>
                <div class="card-body text-center mt-2">
                    <a href="#" class="text-decoration-none">
                        <h5 class="card-title fw-bold text-nexus fs-6">Journal of Sustainable Agriculture & Food Systems</h5>
                    </a>
                </div>
            </div>
        </div>

        <!-- Jurnal 5 -->
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <a href="#">
                    <img src="assets/njlr.png" class="mx-auto mt-3 shadow-sm d-block rounded" alt="Cover NJLR" style="height: 350px; width: 250px; object-fit: cover;">
                </a>
                <div class="card-body text-center mt-2">
                    <a href="#" class="text-decoration-none">
                        <h5 class="card-title fw-bold text-nexus fs-6">Jurnal Hukum Nexus of Justitia Law Review</h5>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'components/footer.php'; ?>