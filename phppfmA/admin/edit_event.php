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

// Added image_url tracking column query
$stmt = $pdo->prepare('SELECT id, title, description, event_date, price, image_url FROM events WHERE id = ?');
$stmt->execute([$eventId]);
$event = $stmt->fetch();

if (!$event) {
    header('Location: ' . $basePath . '/admin/dashboard.php');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $price = trim($_POST['price'] ?? '');
    $imageUrl = trim($_POST['image_url'] ?? ''); // Read Image input

    if ($title === '' || $eventDate === '' || $price === '') {
        $errors[] = 'Title, date, and price input configurations must be present.';
    }

    if (!$errors) {
        // Updated UPDATE system database operation line
        $update = $pdo->prepare('UPDATE events SET title = ?, description = ?, event_date = ?, price = ?, image_url = ? WHERE id = ?');
        $update->execute([$title, $description, $eventDate, $price, $imageUrl, $eventId]);
        header('Location: ' . $basePath . '/admin/dashboard.php');
        exit;
    }
}

include '../includes/header.php';
?>
<main class="container" style="max-width: 700px;">
    <div class="card">
        <h2>Modify Managed Event Listing</h2>
        <?php foreach ($errors as $error) : ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endforeach; ?>
        <form method="post">
            <div class="form-group">
                <label for="title">Event Title</label>
                <input id="title" type="text" name="title" value="<?php echo htmlspecialchars($event['title']); ?>" required>
            </div>
            <div class="form-group">
                <label for="description">Detailed Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($event['description']); ?></textarea>
            </div>
            <div class="form-group">
                <label for="event_date">Execution Date</label>
                <input id="event_date" type="date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>
            </div>
            <div class="form-group">
                <label for="price">Ticket Admission Cost (USD)</label>
                <input id="price" type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($event['price']); ?>" required>
            </div>
            <div class="form-group">
                <label for="image_url">Modify Display Image URL</label>
                <input id="image_url" type="url" name="image_url" value="<?php echo htmlspecialchars($event['image_url'] ?? ''); ?>">
            </div>
            <button type="submit" style="width: 100%; margin-top: 10px;">Update Listing Information</button>
        </form>
    </div>
</main>
<?php
include '../includes/footer.php';
?>