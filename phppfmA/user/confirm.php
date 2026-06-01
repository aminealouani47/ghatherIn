<?php
include '../config/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = '/phppfmA';

if (empty($_SESSION['user'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
if (!$cart) {
    header('Location: ' . $basePath . '/user/events.php');
    exit;
}

$errors = [];
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proofPath = null;

    if (!empty($_FILES['proof']['name'])) {
        if ($_FILES['proof']['error'] === UPLOAD_ERR_OK) {
            $originalName = basename($_FILES['proof']['name']);
            $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $originalName);
            $targetPath = __DIR__ . '/../uploads/' . $safeName;

            if (move_uploaded_file($_FILES['proof']['tmp_name'], $targetPath)) {
                $proofPath = 'uploads/' . $safeName;
            } else {
                $errors[] = 'File upload failed.';
            }
        } else {
            $errors[] = 'File upload error.';
        }
    }

    if (!$errors) {
        $userId = $_SESSION['user']['id'];
        $insert = $pdo->prepare('INSERT INTO inscriptions (user_id, event_id, proof_path, created_at) VALUES (?, ?, ?, NOW())');

        foreach ($cart as $eventId => $qty) {
            for ($i = 0; $i < $qty; $i++) {
                $insert->execute([$userId, $eventId, $proofPath]);
            }
        }

        $_SESSION['cart'] = [];
        $notice = 'Order confirmed and registered successfully.';
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2>Confirm Registration Order</h2>
        <?php if ($notice) : ?>
            <div class="notice"><?php echo htmlspecialchars($notice); ?></div>
            <a class="btn" href="<?php echo htmlspecialchars($basePath . '/user/history.php'); ?>">View Dashboard History</a>
        <?php else : ?>
            <?php foreach ($errors as $error) : ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endforeach; ?>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="proof">Upload Payment or Identity Proof (Optional)</label>
                    <input id="proof" type="file" name="proof">
                </div>
                <button type="submit" style="width: 100%;">Finalize Pass Registration</button>
            </form>
        <?php endif; ?>
    </div>
</main>
<?php
include '../includes/footer.php';
?>