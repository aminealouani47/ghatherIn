<?php
include '../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Security Enforcement
if (!isset($_SESSION['user']) || empty($_SESSION['user']['is_admin'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$stmt = $pdo->query('SELECT id, title, event_date, price FROM events ORDER BY event_date ASC');
$events = $stmt->fetchAll();

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <div class="admin-header-row">
            <div>
                <h2>Administrative Control Unit</h2>
                <p>Manage existing event registers, schedules, and active platform parameters.</p>
            </div>
            <a href="<?php echo htmlspecialchars($basePath . '/admin/add_event.php'); ?>" class="btn">Add Event Listing</a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Event Title</th>
                        <th>Scheduled Date</th>
                        <th>Entry Pricing</th>
                        <th>Operations</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                            <td><?php echo date('Y-m-d H:i', strtotime($event['event_date'])); ?></td>
                            <td><?php echo $event['price'] > 0 ? '$' . number_format($event['price'], 2) : 'FREE'; ?></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="<?php echo htmlspecialchars($basePath . '/admin/edit.php?id=' . $event['id']); ?>" class="btn btn-sm">Edit</a>
                                    <a href="<?php echo htmlspecialchars($basePath . '/admin/delete.php?id=' . $event['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>