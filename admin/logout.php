<?php
session_start();

// Hapus semua data session
session_destroy();

// Get redirect parameter
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'menu';

// Redirect berdasarkan parameter
switch($redirect) {
    case 'login':
        header('Location: ../index.php');
        break;
    case 'menu':
    default:
        header('Location: ../menu.php');
        break;
}
exit();