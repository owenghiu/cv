<?php
require_once 'includes/database.php';

$db = new Database();

// Fetch experience data from database
$query = "SELECT * FROM pengalaman ORDER BY tanggal_selesai DESC";
$stmt = $db->connection->prepare($query);
$stmt->execute();
$pengalaman_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Tambahkan pengalaman baru jika belum ada di database
$existing_activities = array_column($pengalaman_list, 'nama_kegiatan');

$new_experiences = [
    [
        'nama_kegiatan' => 'Membuat Rancangan Aplikasi Tiket Serulingmas',
        'instansi' => 'Serulingmas',
        'tanggal_mulai' => '2024-01-01',
        'tanggal_selesai' => '2024-03-31',
        'deskripsi' => 'Membuat rancangan aplikasi tiket untuk acara Serulingmas',
        'tools' => 'Figma, Draw.io'
    ],
    [
        'nama_kegiatan' => 'Membuat Rancangan Aplikasi Kesehatan',
        'instansi' => 'Proyek Kelompok',
        'tanggal_mulai' => '2024-04-01',
        'tanggal_selesai' => '2024-06-30',
        'deskripsi' => 'Membuat rancangan aplikasi seperti Halodoc dalam tim 3 orang',
        'tools' => 'Figma, Balsamiq, Dokumentasi'
    ],
    [
        'nama_kegiatan' => 'Membuat Kalkulator dengan C#',
        'instansi' => 'Sekolah',
        'tanggal_mulai' => '2024-07-01',
        'tanggal_selesai' => '2024-08-31',
        'deskripsi' => 'Membuat aplikasi kalkulator sederhana menggunakan bahasa C#',
        'tools' => 'C#, Visual Studio'
    ]
];

// Sisipkan pengalaman baru jika belum ada
foreach ($new_experiences as $exp) {
    if (!in_array($exp['nama_kegiatan'], $existing_activities)) {
        $insertQuery = "INSERT INTO pengalaman (nama_kegiatan, instansi, tanggal_mulai, tanggal_selesai, deskripsi, tools) VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $db->connection->prepare($insertQuery);
        $insertStmt->execute([
            $exp['nama_kegiatan'],
            $exp['instansi'],
            $exp['tanggal_mulai'],
            $exp['tanggal_selesai'],
            $exp['deskripsi'],
            $exp['tools']
        ]);
    }
}

// Ambil semua data pengalaman (lama dan baru)
$stmt = $db->connection->prepare($query);
$stmt->execute();
$pengalaman_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="pengalaman">
    <div class="container">
        <h2 class="section-title">Pengalaman</h2>
        <div class="experience-cards">
            <?php foreach($pengalaman_list as $pengalaman): ?>
            <div class="experience-card">
                <div class="experience-date">
                    <?php
                    $mulai = date('M Y', strtotime($pengalaman['tanggal_mulai']));
                    $selesai = $pengalaman['tanggal_selesai'] ? date('M Y', strtotime($pengalaman['tanggal_selesai'])) : 'Sekarang';
                    echo $mulai . ' - ' . $selesai;
                    ?>
                </div>
                <h3 class="experience-title"><?php echo $pengalaman['nama_kegiatan']; ?></h3>
                <p><strong>Instansi:</strong> <?php echo $pengalaman['instansi']; ?></p>
                <p><?php echo $pengalaman['deskripsi']; ?></p>
                <p><strong>Tools:</strong> <?php echo $pengalaman['tools']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>