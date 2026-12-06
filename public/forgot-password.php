<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (isLoggedIn()) {
    redirect('public/dashboard.php');
}

$message = '';
$success = false;
$resetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $token = createPasswordResetToken($identifier);

    if ($token) {
        $resetLink = APP_URL . '/public/reset-password.php?token=' . urlencode($token);
        $message = 'A reset link has been created for your account. Use the link below to set a new password.';
        $success = true;
    } else {
        $message = 'If that username or email is linked to an account, a reset link will be generated.';
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | HRPMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-shell">
        <div class="auth-visual">
            <div class="brand-mark large">HR</div>
            <p class="eyebrow">Recover Access</p>
            <h1>Reset Password</h1>
            <p class="lead">We’ll help you regain access to the HRPMS portal quickly and securely.</p>
            <ul class="feature-list">
                <li>One-time secure reset link</li>
                <li>Protects each user account</li>
                <li>Simple recovery for staff and admin</li>
            </ul>
        </div>

        <div class="auth-card">
            <div class="auth-header">
                <span class="status-badge">Password Recovery</span>
                <h2>Forgot password</h2>
                <p>Enter your username or email</p>
            </div>

            <?php if ($message): ?>
                <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if ($resetLink): ?>
                <div class="alert alert-success">
                    <strong>Reset link:</strong><br>
                    <a href="<?= htmlspecialchars($resetLink) ?>"><?= htmlspecialchars($resetLink) ?></a>
                </div>
            <?php endif; ?>

            <form method="post" class="auth-form">
                <label>
                    <span>Username or Email</span>
                    <input type="text" name="identifier" placeholder="admin or admin@school.com" required>
                </label>

                <button type="submit" class="btn btn-primary btn-full">Send Reset Link</button>
            </form>

            <div class="auth-footer">
                <a href="login.php">Back to login</a>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
