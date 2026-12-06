<?php
$menuPage = $currentPage ?? 'dashboard';
$currentRole = (string) ($_SESSION['user']['role'] ?? 'Administrator');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'HRPMS' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/public/assets/css/style.css?v=<?= filemtime(PUBLIC_PATH . '/assets/css/style.css') ?>">
</head>
<body>
<?php if (isLoggedIn()): ?>
<div class="app-shell">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="main-panel">
        <header class="topbar">
            <div>
                <p class="eyebrow"><?= htmlspecialchars($currentRole) ?> workspace</p>
                <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
            </div>
            <div class="user-box">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['user']['full_name'] ?? 'HR', 0, 1)); ?></div>
                <div>
                    <strong><?= htmlspecialchars($_SESSION['user']['full_name'] ?? 'Administrator'); ?></strong>
                    <small><?= htmlspecialchars($_SESSION['user']['role'] ?? 'Administrator'); ?></small>
                </div>
                <a href="<?= APP_URL ?>/public/logout.php" class="btn btn-ghost">Logout</a>
            </div>
        </header>
<?php endif; ?>
