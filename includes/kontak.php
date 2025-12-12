<?php
require_once 'includes/database.php';

$db = new Database();
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $pesan = $_POST['pesan'];
    
    // Insert data to database
    $query = "INSERT INTO kontak (nama, email, pesan) VALUES (:nama, :email, :pesan)";
    $stmt = $db->connection->prepare($query);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':pesan', $pesan);
    
    if ($stmt->execute()) {
        $message = 'Pesan berhasil dikirim!';
    } else {
        $message = 'Terjadi kesalahan. Silakan coba lagi.';
    }
}
?>

<section class="kontak">
    <div class="container">
        <h2 class="section-title">Kontak</h2>
        <div class="contact-container">
            <div class="contact-form">
                <h3>Kirim Pesan</h3>
                <?php if ($message): ?>
                    <p style="color: green; margin-bottom: 1rem;"><?php echo $message; ?></p>
                <?php endif; ?>
                <form method="POST" action="index.php?page=kontak">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="pesan">Pesan</label>
                        <textarea id="pesan" name="pesan" required></textarea>
                    </div>
                    <button type="submit" class="btn">Kirim Pesan</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>Informasi Kontak</h3>
                <div class="contact-item">
                    <span class="contact-icon">📧</span>
                    <span>janekarelian@gmail.com</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">📱</span>
                    <span>+62 895-3355-66659</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">🏢</span>
                    <span>SMKN 1 Bawang, Jl. Raya Pucang No. 132, Bawang, Banjarnegara, Jawa Tengah</span>
                </div>
                
                <h3 style="margin-top: 2rem;">Media Sosial</h3>
                <div class="contact-item">
                    <span class="contact-icon">📸</span>
                    <span>Instagram: @sharkybluelel</span>
                </div>
                <div class="contact-item">
                    <span class="contact-icon">🐱</span>
                    <span>GitHub: owenghiu</span>
                </div>
            </div>
        </div>
    </div>
</section>