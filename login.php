<?php
$pageTitle = 'Login';
require 'header.php';
if (is_logged_in()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Simple brute-force throttle: 5 failed attempts -> 5 minute lock
    if (($_SESSION['fails'] ?? 0) >= 5 && (time() - ($_SESSION['last_fail'] ?? 0)) < 300) {
        $error = 'Too many failed attempts. Try again in a few minutes.';
    } else {
        $stmt = $db->prepare("SELECT id, full_name, password_hash, role FROM students WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);           // prevent session fixation
            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['name']    = $user['full_name'];
            $_SESSION['role']    = $user['role'];
            $_SESSION['fails']   = 0;
            redirect('dashboard.php');
        }
        $_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
        $_SESSION['last_fail'] = time();
        $error = 'Invalid email or password.';
    }
}
?>
<div class="form-box">
    <h2>Student Login</h2>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <button class="btn" type="submit">Login</button>
    </form>
    <p class="muted">No account? <a href="register.php">Register here</a>.</p>
</div>
<?php require 'footer.php'; ?>
