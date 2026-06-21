<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container text-center text-md-start">
        <div class="row">
            <div class="col-md-6 mx-auto mt-3">
                <img src="assets/logo1.png" alt="Logo PT Nexus" style="max-height: 60px; width: auto;" class="mb-3 bg-white p-1 rounded">
                <h5 class="text-uppercase mb-4 font-weight-bold text-info">PT Nexus Research Publishing</h5>
                <p style="text-align: justify;">Menjadi pusat koneksi riset global yang terpercaya dalam menjembatani dunia penelitian dengan publikasi ilmiah yang profesional dan berintegritas.</p>
            </div>
            <div class="col-md-5 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 font-weight-bold text-info">Kontak Kami</h5>
                <p><i class="bi bi-house-door-fill me-2"></i> <?= htmlspecialchars($websiteData['alamat']) ?></p>
                <p><i class="bi bi-envelope-fill me-2"></i> <?= htmlspecialchars($websiteData['email']) ?></p>
                <p><i class="bi bi-telephone-fill me-2"></i> <?= htmlspecialchars($websiteData['telepon']) ?></p>
            </div>
        </div>
        <hr class="mb-4">
        <div class="row align-items-center">
            <div class="col-md-12 text-center">
                <p class="mb-0">© <?= date('Y') ?> Hak Cipta Dilindungi: PT Nexus Research Publishing</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>