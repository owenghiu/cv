<?php
require_once 'includes/database.php';

$db = new Database();

// Fetch education data from database
$query = "SELECT * FROM pendidikan ORDER BY tahun_selesai DESC";
$stmt = $db->connection->prepare($query);
$stmt->execute();
$pendidikan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="pendidikan">
    <div class="container">
        <h2 class="section-title">Pendidikan</h2>
        <div class="timeline">
            <?php foreach($pendidikan_list as $pendidikan): ?>
            <div class="timeline-item">
                <div class="timeline-date"><?php echo $pendidikan['tahun_mulai'] . ' - ' . $pendidikan['tahun_selesai']; ?></div>
                <h3 class="timeline-title"><?php echo $pendidikan['institusi']; ?></h3>
                <p><strong>Jurusan:</strong> <?php echo $pendidikan['jurusan']; ?></p>
                <p><?php echo $pendidikan['deskripsi']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>