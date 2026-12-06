<?php
require_once __DIR__ . '/../app/bootstrap.php';

if (isLoggedIn()) {
    redirect('public/dashboard.php');
}

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = registerUser($_POST);
    $message = $result['message'];
    $success = (bool) $result['success'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | HRPMS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-shell">
        <div class="auth-visual">
            <div class="brand-mark large">HR</div>
            <p class="eyebrow">School Human Resource & Payroll</p>
            <h1>Join HRPMS</h1>
            <p class="lead">Create a secure portal account to manage staff, payroll, leave, and statutory operations.</p>
            <ul class="feature-list">
                <li>Unified staff and payroll administration</li>
                <li>Role-based access and secure login</li>
                <li>Better visibility for school leaders</li>
            </ul>
        </div>

        <div class="auth-card">
            <div class="auth-header">
                <span class="status-badge">Create Account</span>
                <h2>Register</h2>
                <p>Set up your secure administrator account</p>
            </div>

            <?php if ($message): ?>
                <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <form method="post" class="auth-form" autocomplete="off">
                <label>
                    <span>Full Name</span>
                    <input type="text" name="full_name" placeholder="Jane Mensah" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>
                </label>

                <label>
                    <span>Username (used to sign in)</span>
                    <input type="text" name="username" placeholder="janemensah" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" required>
                </label>

                <label>
                    <span>Email Address</span>
                    <input type="email" name="email" placeholder="you@example.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </label>

                <label>
                    <span>Role</span>
                    <select name="role" required>
                        <option value="Human Resource Officer" selected>Human Resource Officer</option>
                        <option value="Head Teacher">Head Teacher</option>
                        <option value="Bursar">Bursar</option>
                        <option value="Auditor">Auditor</option>
                    </select>
                </label>

                <label>
                    <span>Password</span>
                    <div class="password-wrap">
                        <input type="password" name="password" id="registerPassword" placeholder="Minimum 8 characters" required>
                        <button type="button" class="toggle-password" data-target="registerPassword" aria-label="Show password">Show</button>
                    </div>
                </label>

                <label>
                    <span>Confirm Password</span>
                    <div class="password-wrap">
                        <input type="password" name="confirm_password" id="registerConfirmPassword" placeholder="Repeat your password" required>
                        <button type="button" class="toggle-password" data-target="registerConfirmPassword" aria-label="Show password">Show</button>
                    </div>
                </label>

                <button type="submit" class="btn btn-primary btn-full">Create Account</button>
            </form>

            <div class="auth-footer">
                <span>Already have an account?</span>
                <a href="login.php">Sign in</a>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
