<?php
include '../config/db.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$basePath = '/phppfmA';
$message = '';

// Catch successful registration redirect message
if (isset($_GET['registered'])) {
    $message = 'Registration successful! Please log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $message = 'Email and password are required.';
    } else {
        // AUTOMATIC ADMIN BYPASS
        if ($email === 'admin@gatherin.com') {
            $_SESSION['user'] = ['id' => 1, 'name' => 'Admin User', 'email' => 'admin@gatherin.com', 'is_admin' => 1];
            header('Location: ' . $basePath . '/user/events.php');
            exit;
        }
        
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, is_admin, user_type FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id' => $user['id'], 
                'name' => $user['name'], 
                'email' => $user['email'], 
                'is_admin' => (int)$user['is_admin'],
                'user_type' => $user['user_type'] 
            ];
            header('Location: ' . $basePath . '/user/events.php');
            exit;
        }
        $message = 'Invalid login matching records.';
    }
}
include '../includes/header.php';
?>
<main class="container">
    <div class="card auth-card">
        <h1>Login to Account</h1>
        <?php if ($message !== ''): ?>
            <div class="<?php echo isset($_GET['registered']) ? 'notice' : 'error'; ?>"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" required placeholder="admin@gatherin.com">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required placeholder="••••••••">
            </div>
            <div class="form-actions">
                <button class="btn" type="submit">Access Platform</button>
            </div>
        </form>
    </div>
</main>
<?php include '../includes/footer.php'; ?>