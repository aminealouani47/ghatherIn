<?php
$basePath = '/phppfmA';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$_SESSION = [];
session_destroy();



header('Location: ' . $basePath . '/index.php');
exit;