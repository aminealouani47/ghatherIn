<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$user = $_SESSION['user'] ?? null;
$isLoggedIn = $user !== null;
$isAdmin = $isLoggedIn && !empty($user['is_admin']);

$basePath = '/phppfmA'; 
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GatherIn - Experience Events</title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($basePath . '/css/style.css'); ?>">
    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>
</head>
<body>
<header class="site-header">
    <div class="container">
        <a class="logo" href="<?php echo htmlspecialchars($basePath . '/index.php'); ?>">✨ GatherIn</a>
        <nav class="nav">
            <a href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>">Explore</a>
            <a href="<?php echo htmlspecialchars($basePath . '/user/cart.php'); ?>">My Cart</a>
            <a href="<?php echo htmlspecialchars($basePath . '/user/history.php'); ?>">Bookings</a>
            <?php if ($isAdmin): ?>
                <a href="<?php echo htmlspecialchars($basePath . '/admin/dashboard.php'); ?>">Admin</a>
            <?php endif; ?>
            <?php if ($isLoggedIn): ?>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/logout.php'); ?>">Logout</a>
            <?php else: ?>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/login.php'); ?>">Login</a>
                <a href="<?php echo htmlspecialchars($basePath . '/auth/register.php'); ?>">Join Now</a>
            <?php endif; ?>
            <button id="theme-toggle" aria-label="Toggle Theme">🌙</button>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('theme-toggle');
        if (document.documentElement.getAttribute('data-theme') === 'dark') {
            toggleBtn.textContent = '☀️';
        }
        toggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            let newTheme = currentTheme === 'light' ? 'dark' : 'light';
            toggleBtn.textContent = newTheme === 'dark' ? '☀️' : '🌙';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    });
</script>