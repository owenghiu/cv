<?php
require_once 'includes/database.php';

$db = new Database();
$message = '';

// Handle form submission for adding new article
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_article'])) {
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $isi = $_POST['isi'];
    $tanggal = date('Y-m-d'); // Use current date
    $thumbnail = 'images/article_default.jpg'; // Default thumbnail (placeholder)

    // Insert new article to database
    $query = "INSERT INTO artikel (judul, tanggal, penulis, isi, thumbnail) VALUES (:judul, :tanggal, :penulis, :isi, :thumbnail)";
    $stmt = $db->connection->prepare($query);
    $stmt->bindParam(':judul', $judul);
    $stmt->bindParam(':tanggal', $tanggal);
    $stmt->bindParam(':penulis', $penulis);
    $stmt->bindParam(':isi', $isi);
    $stmt->bindParam(':thumbnail', $thumbnail);

    if ($stmt->execute()) {
        $message = 'Artikel berhasil ditambahkan!';
    } else {
        $message = 'Terjadi kesalahan saat menambahkan artikel.';
    }
}
?>

<section class="artikel">
    <div class="container">
        <h2 class="section-title">Artikel</h2>

        <!-- Tampilkan pesan jika ada -->
        <?php
        if (isset($_GET['message'])) {
            echo '<p style="color: green; margin-bottom: 1rem;">' . htmlspecialchars($_GET['message']) . '</p>';
        }
        if (isset($message)) {
            echo '<p style="color: green; margin-bottom: 1rem;">' . $message . '</p>';
        }
        ?>

        <!-- Form untuk menambah artikel -->
        <div class="add-article-form" style="background: #f9f9f9; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); margin-bottom: 2rem;">
            <h3>Tambah Artikel Baru</h3>
            <form method="POST" action="index.php?page=artikel" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="Dzaskia Aurelia Janeeta" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                <div class="form-group">
                    <label for="isi">Isi Artikel</label>
                    <textarea id="isi" name="isi" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; height: 200px; resize: vertical;"></textarea>
                </div>
                <button type="submit" name="add_article" class="btn">Tambah Artikel</button>
            </form>
        </div>
        
        <!-- Daftar artikel yang sudah ada -->
        <h3>Daftar Artikel</h3>
        <div class="articles-grid">
            <?php
            // Fetch articles data from database
            $query = "SELECT * FROM artikel ORDER BY tanggal DESC";
            $stmt = $db->connection->prepare($query);
            $stmt->execute();
            $artikel_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach($artikel_list as $artikel):
            ?>
            <div class="article-card">
                <div class="article-date"><?php echo date('d M Y', strtotime($artikel['tanggal'])); ?></div>
                <h3 class="article-title"><?php echo $artikel['judul']; ?></h3>
                <p>Oleh: <?php echo $artikel['penulis']; ?></p>
                <p><?php echo substr($artikel['isi'], 0, 100) . '...'; ?></p>
                <a href="index.php?page=artikel_detail&id=<?php echo $artikel['id']; ?>" class="btn" style="margin-top: 1rem; margin-right: 0.5rem;">Baca Selengkapnya</a>
                <a href="index.php?page=edit_artikel&id=<?php echo $artikel['id']; ?>" class="btn" style="margin-top: 1rem; margin-right: 0.5rem; background-color: #ffc107; color: #000;">Edit</a>
                <a href="index.php?page=hapus_artikel&id=<?php echo $artikel['id']; ?>" class="btn" style="margin-top: 1rem; background-color: #dc3545;" onclick="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">Hapus</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>