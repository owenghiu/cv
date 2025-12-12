<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV Website - <?php echo ucfirst($page); ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <div class="logo">Dzaskia Aurelia Janeeta – Web CV</div>
            <ul class="nav-menu">
                <li><a href="index.php?page=home" <?php echo $page === 'home' ? 'style="color: #82B4FF;"' : ''; ?>>Home</a></li>
                <li><a href="index.php?page=profil" <?php echo $page === 'profil' ? 'style="color: #82B4FF;"' : ''; ?>>Profil</a></li>
                <li><a href="index.php?page=pendidikan" <?php echo $page === 'pendidikan' ? 'style="color: #82B4FF;"' : ''; ?>>Pendidikan</a></li>
                <li><a href="index.php?page=pengalaman" <?php echo $page === 'pengalaman' ? 'style="color: #82B4FF;"' : ''; ?>>Pengalaman</a></li>
                <li><a href="index.php?page=artikel" <?php echo $page === 'artikel' ? 'style="color: #82B4FF;"' : ''; ?>>Artikel</a></li>
                <li><a href="index.php?page=kontak" <?php echo $page === 'kontak' ? 'style="color: #82B4FF;"' : ''; ?>>Kontak</a></li>
            </ul>
        </div>
    </nav>