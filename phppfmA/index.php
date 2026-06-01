<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$basePath = '/phppfmA';
include 'includes/header.php';
?>
<main class="container">
    <div class="hero-section">
        <h1>Experience Unique Events</h1>
        <p>Discover, register, and attend premium masterclasses, digital workshops, and elite local gatherings seamlessly.</p>
        <a href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>" class="btn">Browse Live Events</a>
    </div>
</main>
<?php include 'includes/footer.php'; ?>