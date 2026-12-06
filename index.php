<?php
require_once __DIR__ . '/app/bootstrap.php';
$pageTitle = 'HRPMS';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | School HR & Payroll</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css">
</head>
<body class="splash-body">
    <div class="splash-screen">
        <div class="splash-glow glow-one"></div>
        <div class="splash-glow glow-two"></div>

        <div class="splash-card">
            <div class="brand-mark large">HR</div>
            <p class="eyebrow">School Human Resource & Payroll</p>
            <h1>HRPMS</h1>
            <p class="lead">A modern human resource and payroll management system designed for Nursery, Primary, and Secondary schools.</p>

            <div class="metrics-row">
                <div>
                    <strong>21</strong>
                    <span>Core database tables</span>
                </div>
                <div>
                    <strong>24/7</strong>
                    <span>Access control</span>
                </div>
                <div>
                    <strong>100%</strong>
                    <span>Secure payroll</span>
                </div>
            </div>

            <div class="cta-row">
                <a href="public/login.php" class="btn btn-primary">Login</a>
                <a href="public/register.php" class="btn btn-secondary">Register</a>
            </div>
        </div>
    </div>

    <script src="<?= APP_URL ?>/public/assets/js/app.js"></script>
</body>
</html>
