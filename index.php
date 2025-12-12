<?php
// Determine the current page based on URL parameter
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Include the header for all pages
include 'includes/header.php';

// Route to the appropriate content based on the page parameter
switch($page) {
    case 'profil':
        include 'includes/profil.php';
        break;
    case 'pendidikan':
        include 'includes/pendidikan.php';
        break;
    case 'pengalaman':
        include 'includes/pengalaman.php';
        break;
    case 'artikel':
        include 'includes/artikel.php';
        break;
    case 'artikel_detail':
        include 'includes/artikel_detail.php';
        break;
    case 'edit_artikel':
        include 'includes/edit_artikel.php';
        break;
    case 'hapus_artikel':
        include 'includes/hapus_artikel.php';
        break;
    case 'kontak':
        include 'includes/kontak.php';
        break;
    default:
        include 'includes/home.php';
        break;
}

// Include the footer for all pages
include 'includes/footer.php';
?>