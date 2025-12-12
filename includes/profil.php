<?php
require_once 'includes/database.php';

$db = new Database();

// Fetch profile data from database
$query = "SELECT * FROM profil LIMIT 1";
$stmt = $db->connection->prepare($query);
$stmt->execute();
$profil = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="profil">
    <div class="container">
        <h2 class="section-title">Profil</h2>
        <div class="profil-content">
            <div class="profil-text">
                <h3><?php echo $profil['nama'] ?? 'Dzaskia Aurelia Janeeta'; ?></h3>
                <p><strong>Asal Sekolah:</strong> SMKN 1 Bawang</p>
                <p><strong>Jurusan:</strong> Rekayasa Perangkat Lunak (RPL)</p>
                <p style="margin: 1.5rem 0;"><?php echo $profil['deskripsi'] ?? 'Deskripsi profil akan ditampilkan di sini.'; ?></p>

                <h3 style="margin-top: 2rem;">Keahlian (Skills)</h3>
                <div class="skills-container">
                    <?php
                    $keahlian = explode(',', $profil['keahlian'] ?? 'Web Development, Database, UI/UX, Programming, Soft Skills');
                    foreach($keahlian as $skill) {
                        $skill = trim($skill);
                        echo '<div class="skill">';
                        echo '<div class="skill-name">';
                        echo '<span>' . $skill . '</span>';
                        echo '<span>80%</span>'; // Default level
                        echo '</div>';
                        echo '<div class="skill-bar">';
                        echo '<div class="skill-level" style="width: 80%;"></div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
            <div class="profil-image">
                <img src="<?php echo $profil['foto'] ?? 'images/19711.jpg'; ?>" alt="Foto Profil" />
            </div>
        </div>
    </div>
</section>