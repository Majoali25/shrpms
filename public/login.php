<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (isLoggedIn()) {
    redirect('public/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $user = verifyUser($username, $password);
    if ($user) {
        $_SESSION['user'] = $user;
        redirect('public/dashboard.php');
    }

    $error = 'Invalid username or password.';
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | HRPMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-shell">
        <div class="auth-visual">
            <div class="brand-mark large">HRPMS</div>
            <p class="eyebrow">School Human Resource & Payroll</p>
            <h1>HRPMS</h1>
            <p class="lead">Digitize staffing, attendance, payroll, leave, and statutory compliance for Nursery, Primary, and Secondary schools.</p>
            <ul class="feature-list">
                <li>Recruitment and hiring workflow</li>
                <li>Payroll and payslip automation</li>
                <li>Leave, loans, and staff records</li>
            </ul>
        </div>

        <div class="auth-card">
            <div class="auth-header">
                <span class="status-badge">Secure Access</span>
                <h2>Welcome back</h2>
                <p>Sign in to your HRPMS portal</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" class="auth-form" autocomplete="off">
                <label>
                    <span>Username or Email</span>
                    <input type="text" name="username" placeholder="Enter your username or email" required>
                </label>

                <label>
                    <span>Password</span>
                    <div class="password-wrap">
                        <input type="password" name="password" id="loginPassword" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" data-target="loginPassword" aria-label="Show password">Show</button>
                    </div>
                </label>

                <div class="row-inline">
                    <label class="checkbox-row">
                        <input type="checkbox">
                        <span>Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="text-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary btn-full">Sign In</button>
            </form>

            <div class="auth-footer">
                <span>New here?</span>
                <a href="register.php">Create account</a>
            </div>

            <div class="demo-box">
                <strong>Demo credentials</strong>
                <p>Username: admin</p>
                <p>Password: admin123</p>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
