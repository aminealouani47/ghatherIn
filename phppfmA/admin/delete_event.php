<?php
include '../config/db.php';
$basePath = '/phppfmA';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (empty($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$eventId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($eventId <= 0) {
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
    $stmt->execute([$eventId]);
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

include '../includes/header.php';
?>
<main class="container" style="max-width: 500px;">
    <div class="card" style="text-align: center;">
        <h2>Destructive Deletion Confirmation</h2>
        <p style="color:var(--muted); margin-bottom: 24px;">Are you certain you wish to purge this event from the master database? This cannot be reversed.</p>
        <form method="post">
            <button type="submit" style="background:#ef4444; width: 100%; margin-bottom: 12px;">Yes, Confirm Permanent Deletion</button>
            <a class="btn btn-secondary" style="display: block; width: 100%;" href="<?php echo htmlspecialchars($basePath . '/admin/dashboard.php'); ?>">Abort Operations</a>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>