<?php
require_once 'includes/database.php';

$db = new Database();

// Handle form submission for editing an article
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_article'])) {
    $id = $_POST['id'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $isi = $_POST['isi'];
    $thumbnail = 'images/article_default.jpg'; // Keep default thumbnail

    // Update article in database
    $query = "UPDATE artikel SET judul = :judul, penulis = :penulis, isi = :isi, thumbnail = :thumbnail WHERE id = :id";
    $stmt = $db->connection->prepare($query);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':judul', $judul);
    $stmt->bindParam(':penulis', $penulis);
    $stmt->bindParam(':isi', $isi);
    $stmt->bindParam(':thumbnail', $thumbnail);

    if ($stmt->execute()) {
        header("Location: index.php?page=artikel&message=Artikel berhasil diperbarui!");
        exit();
    } else {
        echo "Terjadi kesalahan saat memperbarui artikel.";
    }
}

// Get article ID from URL parameter
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch specific article data from database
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

<section class="edit-artikel">
    <div class="container">
        <h2 class="section-title">Edit Artikel</h2>
        <a href="index.php?page=artikel" class="btn" style="margin-bottom: 1rem;">← Kembali ke Artikel</a>
        
        <div class="edit-article-form" style="background: #f9f9f9; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
            <form method="POST" action="index.php?page=edit_artikel&id=<?php echo $article['id']; ?>">
                <input type="hidden" name="id" value="<?php echo $article['id']; ?>">
                <div class="form-group">
                    <label for="judul">Judul Artikel</label>
                    <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($article['judul']); ?>" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                <div class="form-group">
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" name="penulis" value="<?php echo htmlspecialchars($article['penulis']); ?>" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                </div>
                <div class="form-group">
                    <label for="isi">Isi Artikel</label>
                    <textarea id="isi" name="isi" required style="width: 100%; padding: 0.8rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem; height: 200px; resize: vertical;"><?php echo htmlspecialchars($article['isi']); ?></textarea>
                </div>
                <button type="submit" name="edit_article" class="btn">Perbarui Artikel</button>
            </form>
        </div>
    </div>
</section>