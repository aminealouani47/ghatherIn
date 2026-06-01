<?php
include '../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$basePath = '/phppfmA';

if (!isset($_SESSION['user'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// Fetch the user's confirmed inscriptions
$stmt = $pdo->prepare("
    SELECT events.title, events.event_date, inscriptions.created_at 
    FROM inscriptions 
    JOIN events ON inscriptions.event_id = events.id 
    WHERE inscriptions.user_id = ? 
    ORDER BY inscriptions.created_at DESC
");
$stmt->execute([$userId]);
$history = $stmt->fetchAll();

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2 style="margin-bottom: 24px;">My Bookings</h2>
        
        <?php if (empty($history)): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <h3 style="color: var(--text-muted); font-weight: 500; margin-bottom: 24px;">You have no active event bookings.</h3>
                <a href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>" class="btn">Explore Events</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Registered Event</th>
                            <th>Event Date</th>
                            <th>Booking Placed On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $record): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($record['title']); ?></strong></td>
                                <td><?php echo date('M d, Y - H:i', strtotime($record['event_date'])); ?></td>
                                <td><?php echo date('M d, Y', strtotime($record['created_at'])); ?></td>
                                <td><span style="color: #16a34a; font-weight: 600;">Confirmed</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include '../includes/footer.php'; ?>