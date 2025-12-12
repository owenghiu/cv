<?php
require_once 'includes/database.php';

$db = new Database();

// Get article ID from URL parameter
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($article_id > 0) {
    // Delete article from database
    $query = "DELETE FROM artikel WHERE id = :id";
    $stmt = $db->connection->prepare($query);
    $stmt->bindParam(':id', $article_id, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        header("Location: index.php?page=artikel&message=Artikel berhasil dihapus!");
        exit();
    } else {
        echo "Terjadi kesalahan saat menghapus artikel.";
    }
} else {
    echo "ID artikel tidak valid.";
}
?>