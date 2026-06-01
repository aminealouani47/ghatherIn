<?php
include '../config/db.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$basePath = '/phppfmA';

// Secure the page
if (!isset($_SESSION['user'])) {
    header('Location: ' . $basePath . '/auth/login.php');
    exit;
}

// 1. Handle Add to Cart logic
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['event_id'])) {
    $eventId = (int)$_POST['event_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!in_array($eventId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $eventId;
    }
    header('Location: ' . $basePath . '/user/cart.php');
    exit;
}

// 2. Handle Remove from Cart logic
if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_diff($_SESSION['cart'], [$removeId]);
    }
    header('Location: ' . $basePath . '/user/cart.php');
    exit;
}

// 3. NEW: Handle the Checkout Process right here!
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
    if (!empty($_SESSION['cart'])) {
        $userId = $_SESSION['user']['id'];
        $createdAt = date('Y-m-d H:i:s');
        
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('INSERT INTO inscriptions (user_id, event_id, created_at) VALUES (?, ?, ?)');
            $check = $pdo->prepare('SELECT id FROM inscriptions WHERE user_id = ? AND event_id = ?');
            
            foreach ($_SESSION['cart'] as $eventId) {
                $check->execute([$userId, $eventId]);
                if (!$check->fetch()) {
                    $stmt->execute([$userId, $eventId, $createdAt]);
                }
            }
            $pdo->commit();
            $_SESSION['cart'] = []; // Empty the cart
            
            // Redirect to history page and trigger the pop-up
            header('Location: ' . $basePath . '/user/history.php?status=success');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            die("Checkout failed. Details: " . $e->getMessage());
        }
    }
}

// Fetch Cart Data for display
$cartItems = [];
$total = 0;
$isStudent = isset($_SESSION['user']['user_type']) && $_SESSION['user']['user_type'] === 'etudiant';

if (!empty($_SESSION['cart'])) {
    $in = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT id, title, event_date, price FROM events WHERE id IN ($in)");
    $stmt->execute(array_values($_SESSION['cart']));
    $cartItems = $stmt->fetchAll();
    
    foreach ($cartItems as &$item) {
        // If user is a student, apply a 50% discount to non-free items
        if ($isStudent && $item['price'] > 0) {
            $item['final_price'] = $item['price'] * 0.50; // Tarif Réduit
        } else {
            $item['final_price'] = $item['price']; // Normal Price
        }
        $total += $item['final_price'];
    }
}

include '../includes/header.php';
?>
<main class="container">
    <div class="card">
        <h2 style="margin-bottom: 24px;">Shopping Cart</h2>
        
        <?php if (empty($cartItems)): ?>
            <div style="text-align: center; padding: 60px 20px;">
                <h3 style="color: var(--text-muted); font-weight: 500; margin-bottom: 24px;">Your selection is currently empty.</h3>
                <a href="<?php echo htmlspecialchars($basePath . '/user/events.php'); ?>" class="btn">Browse Live Events</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Event Details</th>
                            <th>Date & Time</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                   <tbody>
                         <?php foreach ($cartItems as $item): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($item['title']); ?></strong></td>
                                <td><?php echo date('M d, Y - H:i', strtotime($item['event_date'])); ?></td>
            
                                 <td>
                                    <?php if ($isStudent && $item['price'] > 0): ?>
                                        <del style="color: var(--text-muted); font-size: 0.85rem;">$<?php echo number_format($item['price'], 2); ?></del><br>
                                        <span style="color: #16a34a; font-weight: bold;">$<?php echo number_format($item['final_price'], 2); ?> (Étudiant)</span>
                                    <?php else: ?>
                                        <?php echo $item['price'] > 0 ? '$' . number_format($item['price'], 2) : 'FREE'; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?remove=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger">Remove</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 32px; text-align: right; padding-top: 24px; border-top: 2px solid var(--border);">
                <h3 style="font-size: 1.5rem; margin-bottom: 20px;">Total: $<?php echo number_format($total, 2); ?></h3>
                
                <form action="" method="post">
                    <input type="hidden" name="action" value="checkout">
                    <button type="submit" class="btn" style="padding: 14px 32px; font-size: 1.1rem;">Proceed to Secure Checkout</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php include '../includes/footer.php'; ?>