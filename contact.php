<?php
// Panggil file PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$statusMsg = '';
$msgClass = '';

// Ambil data JSON khusus untuk logika backend email (sebelum header dimuat)
$dataFilePath = 'data/data.json';
$websiteData = file_exists($dataFilePath) ? json_decode(file_get_contents($dataFilePath), true) : [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Cek Honeypot (Anti-Spam)
    if (!empty($_POST['website_url'])) {
        $statusMsg = 'Aktivitas mencurigakan terdeteksi. Pesan ditolak.';
        $msgClass = 'alert-danger';
    } else {
        // 2. Sanitasi Input
        $nama   = htmlspecialchars(trim($_POST['nama']));
        $email  = htmlspecialchars(trim($_POST['email']));
        $pesan  = htmlspecialchars(trim($_POST['pesan']));

        if (!empty($nama) && !empty($email) && !empty($pesan) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $mail = new PHPMailer(true);

            try {
                // ==========================================
                // KONFIGURASI SMTP CPANEL
                // ==========================================
                $mail->isSMTP();
                $mail->Host       = 'mail.domainkamu.com';     // GANTI: Host SMTP cPanel
                $mail->SMTPAuth   = true;
                $mail->Username   = 'email@domainkamu.com';    // GANTI: Alamat Email Pengirim 
                $mail->Password   = 'password_email_kamu';     // GANTI: Password email tersebut
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                $mail->Port       = 465;

                // ==========================================
                // PENGATURAN EMAIL PENERIMA (DINAMIS DARI JSON)
                // ==========================================
                // Ambil email dari panel admin (JSON), jika kosong gunakan email default
                $tujuanEmail = !empty($websiteData['email']) ? $websiteData['email'] : 'ptnexusresearchpublishing@gmail.com';
                $namaPerusahaan = !empty($websiteData['nama_perusahaan']) ? $websiteData['nama_perusahaan'] : 'Admin PT Nexus';

                $mail->setFrom('email@domainkamu.com', 'Website System'); // Harus sama dengan $mail->Username
                $mail->addAddress($tujuanEmail, 'Admin ' . $namaPerusahaan); // Tujuan Email Dinamis
                $mail->addReplyTo($email, $nama); // Balas ke email pengunjung

                // ==========================================
                // ISI KONTEN EMAIL
                // ==========================================
                $mail->isHTML(true);
                $mail->Subject = 'Pesan Baru dari Website: ' . $nama;
                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #eee; border-radius: 5px;'>
                        <h2 style='color: #0d47a1; border-bottom: 2px solid #0d47a1; padding-bottom: 10px;'>Pesan Baru (Form Website)</h2>
                        <p><strong>Dari:</strong> {$nama}</p>
                        <p><strong>Email Pengirim:</strong> {$email}</p>
                        <p><strong>Pesan:</strong></p>
                        <div style='background-color: #f9f9f9; padding: 15px; border-left: 4px solid #0d47a1;'>
                            " . nl2br($pesan) . "
                        </div>
                        <br>
                        <p style='font-size: 12px; color: #888;'>Email ini dikirim secara otomatis melalui formulir kontak website {$namaPerusahaan}.</p>
                    </div>
                ";
                $mail->AltBody = "Pesan Baru dari: {$nama}\nEmail: {$email}\n\nPesan:\n{$pesan}";

                $mail->send();
                $statusMsg = 'Pesan Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.';
                $msgClass = 'alert-success';
            } catch (Exception $e) {
                $statusMsg = "Maaf, terjadi kesalahan pada server. Pesan gagal dikirim. Error: {$mail->ErrorInfo}";
                $msgClass = 'alert-danger';
            }
        } else {
            $statusMsg = 'Mohon isi semua kolom dengan format yang benar.';
            $msgClass = 'alert-warning';
        }
    }
}

// Muat Header (Variabel $websiteData sudah disiapkan ulang oleh header.php)
$pageTitle = "Kontak - " . ($websiteData['nama_perusahaan'] ?? 'PT Nexus Research Publishing');
include 'components/header.php';
?>

<div class="container mt-5 pt-4 mb-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold text-nexus">Hubungi Kami</h2>
        <p class="text-muted">Kirimkan pertanyaan atau pengajuan kerja sama Anda kepada tim kami.</p>
        <div class="mx-auto" style="width: 50px; height: 3px; background-color: #0d47a1;"></div>
    </div>

    <div class="row">
        <div class="col-md-5 offset-md-1 mb-4">
            <div class="card shadow-sm border-0 h-100 bg-light">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-nexus">Informasi Detail</h4>
                    <div class="d-flex mb-3">
                        <i class="bi bi-geo-alt-fill fs-3 text-nexus me-3"></i>
                        <div>
                            <strong>Alamat Lengkap:</strong><br>
                            <?= nl2br(htmlspecialchars($websiteData['alamat'] ?? 'Belum ada data alamat.')) ?>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="bi bi-telephone-fill fs-3 text-nexus me-3"></i>
                        <div>
                            <strong>Telepon / WhatsApp:</strong><br>
                            <?= htmlspecialchars($websiteData['telepon'] ?? 'Belum ada data telepon.') ?>
                        </div>
                    </div>
                    <div class="d-flex mb-3">
                        <i class="bi bi-envelope-fill fs-3 text-nexus me-3"></i>
                        <div>
                            <strong>Email:</strong><br>
                            <?= htmlspecialchars($websiteData['email'] ?? 'Belum ada data email.') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card shadow border-0 h-100">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4 text-nexus">Tinggalkan Pesan</h4>

                    <?php if (!empty($statusMsg)): ?>
                        <div class="alert <?= $msgClass; ?> alert-dismissible fade show" role="alert">
                            <?= $statusMsg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="contact.php" method="POST">
                        <div style="display:none;">
                            <label>Kosongkan kolom ini jika Anda manusia:</label>
                            <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="mb-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap Anda" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Alamat Email" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="pesan" class="form-control" rows="4" placeholder="Tuliskan pesan Anda di sini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary bg-nexus w-100 rounded-pill">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'components/footer.php'; ?>