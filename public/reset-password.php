<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (isLoggedIn()) {
    redirect('public/dashboard.php');
}

$token = trim($_GET['token'] ?? '');
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = trim($_POST['token'] ?? '');
    $result = resetUserPassword($token, $_POST['password'] ?? '', $_POST['confirm_password'] ?? '');
    $message = $result['message'];
    $success = (bool) $result['success'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | HRPMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-shell">
        <div class="auth-visual">
            <div class="brand-mark large">HR</div>
            <p class="eyebrow">Secure Access</p>
            <h1>New Password</h1>
            <p class="lead">Create a strong password to secure your account and preserve payroll confidentiality.</p>
            <ul class="feature-list">
                <li>Protected with secure password hashing</li>
                <li>Instant access after password reset</li>
                <li>Works with all HRPMS roles</li>
            </ul>
        </div>

        <div class="auth-card">
            <div class="auth-header">
                <span class="status-badge">Password Reset</span>
                <h2>Set a new password</h2>
                <p>Use the code from your reset email or the generated link</p>
            </div>

            <?php if ($message): ?>
                <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <?php if (!$success || !$message): ?>
                <form method="post" class="auth-form" autocomplete="off">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                    <label>
                        <span>New Password</span>
                        <div class="password-wrap">
                            <input type="password" name="password" id="resetPassword" placeholder="Enter your new password" required>
                            <button type="button" class="toggle-password" data-target="resetPassword" aria-label="Show password">Show</button>
                        </div>
                    </label>

                    <label>
                        <span>Confirm Password</span>
                        <div class="password-wrap">
                            <input type="password" name="confirm_password" id="resetConfirmPassword" placeholder="Repeat your new password" required>
                            <button type="button" class="toggle-password" data-target="resetConfirmPassword" aria-label="Show password">Show</button>
                        </div>
                    </label>

                    <button type="submit" class="btn btn-primary btn-full">Update Password</button>
                </form>
            <?php endif; ?>

            <div class="auth-footer">
                <a href="login.php">Return to login</a>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
