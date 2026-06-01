<?php
include '../config/db.php';
$basePath = '/phppfmA';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $userType = $_POST['user_type'] ?? 'public';
    $password = $_POST['password'] ?? '';
    
    $proofPath = null;

    if ($name === '' || $email === '' || $password === '') {
        $message = 'All fields are required.';
    } else {
        // Handle File Upload if they are a student
        if ($userType === 'etudiant') {
            if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../uploads/';
                // Create the uploads folder automatically if it doesn't exist
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                // Create a unique file name so files don't overwrite each other
                $fileName = time() . '_' . basename($_FILES['proof_file']['name']);
                $targetFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['proof_file']['tmp_name'], $targetFile)) {
                    $proofPath = 'uploads/' . $fileName; // Save this path to the DB
                } else {
                    $message = 'Failed to upload student proof document.';
                }
            } else {
                $message = 'Student proof document is required for Étudiant status.';
            }
        }

        // If no upload errors, proceed to save the user
        if ($message === '') {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $message = 'Email already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO users (name, email, user_type, proof_path, password_hash) VALUES (?, ?, ?, ?, ?)');
                if ($stmt->execute([$name, $email, $userType, $proofPath, $hash])) {
                    header('Location: ' . $basePath . '/auth/login.php?registered=1');
                    exit;
                } else {
                    $message = 'Registration failed.';
                }
            }
        }
    }
}
include '../includes/header.php';
?>
<main class="container">
    <div class="card auth-card">
        <h1>Create Free Account</h1>
        <?php if ($message !== ''): ?>
            <div class="error"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" required placeholder="John Doe">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" required placeholder="name@domain.com">
            </div>

            <div class="form-group">
                <label for="user_type">Account Status</label>
                <select id="user_type" name="user_type" style="width: 100%; padding: 14px 16px; border-radius: var(--radius-md); border: 1px solid var(--border); font-family: inherit; font-size: 1rem; background-color: var(--surface-nested);" onchange="toggleProofField()">
                    <option value="public">Public (Normal Price)</option>
                    <option value="etudiant">Étudiant (Tarif Réduit)</option>
                </select>
            </div>

            <div class="form-group" id="proof_group" style="display: none; background: var(--primary-light); padding: 15px; border-radius: var(--radius-md); border: 1px dashed var(--primary);">
                <label for="proof_file" style="color: var(--primary-hover);">Upload Student Card / Proof</label>
                <input id="proof_file" name="proof_file" type="file" accept=".jpg,.jpeg,.png,.pdf" style="padding: 10px 0;">
                <small style="color: var(--text-muted);">Accepted formats: JPG, PNG, PDF</small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required placeholder="••••••••">
            </div>
            
            <div class="form-actions">
                <button class="btn" type="submit">Register Account</button>
            </div>
        </form>
    </div>
</main>

<script>
function toggleProofField() {
    var status = document.getElementById('user_type').value;
    var proofGroup = document.getElementById('proof_group');
    if (status === 'etudiant') {
        proofGroup.style.display = 'block';
    } else {
        proofGroup.style.display = 'none';
    }
}
</script>
<?php include '../includes/footer.php'; ?>