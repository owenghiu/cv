<?php
require_once 'includes/database.php';

$db = new Database();

// Fetch specific article data from database based on ID
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$query = "SELECT * FROM artikel WHERE id = :id";
$stmt = $db->connection->prepare($query);
$stmt->bindParam(':id', $article_id, PDO::PARAM_INT);
$stmt->execute();
$article = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$article) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}
?>

<section class="artikel-detail">
    <div class="container">
        <a href="index.php?page=artikel" class="btn" style="margin-bottom: 1rem;">← Kembali ke Artikel</a>
        <h2 style="margin-bottom: 1rem;"><?php echo $article['judul']; ?></h2>
        <p style="color: #82B4FF; margin-bottom: 2rem;">Tanggal: <?php echo date('d M Y', strtotime($article['tanggal'])); ?> | Penulis: <?php echo $article['penulis']; ?></p>
        <div style="line-height: 1.8;">
            <?php echo nl2br($article['isi']); ?>
        </div>
        <!-- Tombol kembali ke artikel dan edit -->
        <div style="margin-top: 1rem;">
            <a href="index.php?page=artikel" class="btn" style="margin-right: 0.5rem;">← Kembali ke Artikel</a>
            <a href="index.php?page=edit_artikel&id=<?php echo $article['id']; ?>" class="btn" style="background-color: #ffc107; color: #000; margin-right: 0.5rem;">Edit Artikel</a>
            <a href="index.php?page=hapus_artikel&id=<?php echo $article['id']; ?>" class="btn" style="background-color: #dc3545;" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus Artikel</a>
        </div>
    </div>
</section>