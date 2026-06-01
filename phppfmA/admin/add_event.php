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

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? ''); // Gather Image URL Input

    if ($title === '' || $eventDate === '' || $price === '') {
        $errors[] = 'Title, date, and price configuration variables are mandatory.';
    }

    if (!$errors) {
        // Insert statement updated with image_url column
        $stmt = $pdo->prepare('INSERT INTO events (title, description, event_date, price, image_url) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $description, $eventDate, $price, $imageUrl]);
        header('Location: ' . $basePath . '/admin/dashboard.php');
        exit;
    }
}

include '../includes/header.php';
?>
<main class="container" style="max-width: 700px;">
    <div class="card">
        <h2>Add New Managed Event</h2>
        <?php foreach ($errors as $error) : ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label for="title">Event Title</label>
                <input id="title" type="text" name="title" value="<?php echo htmlspecialchars($title ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Detailed Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($description ?? ''); ?></textarea>
            </div>
            <div class="form-group">
                <label for="event_date">Execution Date</label>
                <input id="event_date" type="date" name="event_date" value="<?php echo htmlspecialchars($eventDate ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Ticket Admission Cost (USD)</label>
                <input id="price" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($price ?? ''); ?>" required>
            </div>
            <div class="form-group">
                <label for="image_url">Image Display URL (Optional)</label>
                <input id="image_url" type="url" name="image_url" placeholder="https://example.com/image.jpg" value="<?php echo htmlspecialchars($imageUrl ?? ''); ?>">
            </div>
            <button type="submit" style="width:100%; margin-top: 10px;">Save Event Listing</button>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>