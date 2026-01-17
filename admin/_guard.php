<?php 
declare(strict_types=1);

session_start();

if (empty($_SESSION['admin_authed'])) {
    header('Location: /admin/login.php');
    exit;
}
