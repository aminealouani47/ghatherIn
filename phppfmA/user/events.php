<?php
include '../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$stmt = $pdo->query('SELECT id, title, description, event_date, price FROM events ORDER BY event_date ASC');
$events = $stmt->fetchAll();

// Context-Aware Image Matching Registry
$eventImages = [
    'Tech Masterclass 2026' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=600&auto=format&fit=crop',
    'UI/UX Design Workshop' => 'https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=600&auto=format&fit=crop',
    'Local Networking Summit' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=600&auto=format&fit=crop'
];

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Available Events</h2>
        <p>Browse through our upcoming professional modules and masterclasses.</p>
        
        <div class="grid">
            <?php foreach ($events as $event): ?>
                <?php 
                    // Match image based on title name, or fallback safely to a general event photo
                    $imgUrl = $eventImages[$event['title']] ?? 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=600&auto=format&fit=crop';
                ?>
                <div class="card">
                    <div class="event-image-wrapper">
                        <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="Event Header" class="event-card-img">
                    </div>

                    <div class="event-card-body">
                        <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                        <p><?php echo htmlspecialchars($event['description']); ?></p>
                        <div class="event-meta">
                            <strong>Date:</strong> <?php echo date('M d, Y @ H:i', strtotime($event['event_date'])); ?><br>
                            <strong>Pass Price:</strong> <?php echo $event['price'] > 0 ? '$' . number_format($event['price'], 2) : 'FREE'; ?>
                        </div>
                    </div>
                    
                    <form action="<?php echo htmlspecialchars($basePath . '/user/cart.php'); ?>" method="post">
                        <input type="hidden" name="event_id" value="<?php echo $event['id']; ?>">
                        <button type="submit" class="btn">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php include '../includes/footer.php'; ?>