<?php
require_once __DIR__ . '/../app/bootstrap.php';
requireLogin();

$currentPage = 'dashboard';
$role = (string) ($_SESSION['user']['role'] ?? 'Human Resource Officer');
$dashboardContent = [
    'Administrator' => [
        'title' => 'Administration overview',
        'description' => 'A school-wide view of staffing, operations, and payroll.',
        'action' => ['Open reports', 'reports.php'],
        'metrics' => [['Staff', 'staff', 'People on record'], ['Departments', 'departments', 'School units'], ['Leave requests', 'leave_requests', 'Awaiting review'], ['Open vacancies', 'vacancies', 'Roles to fill']],
    ],
    'Human Resource Officer' => [
        'title' => 'People operations',
        'description' => 'Manage staff records, departments, leave, and recruitment.',
        'action' => ['Open staff directory', 'staff.php'],
        'metrics' => [['Staff', 'staff', 'People on record'], ['Departments', 'departments', 'School units'], ['Leave requests', 'leave_requests', 'Awaiting review'], ['Open vacancies', 'vacancies', 'Roles to fill']],
    ],
    'Head Teacher' => [
        'title' => 'School leadership',
        'description' => 'Manage staff records, review leave activity, and recruitment needs.',
        'action' => ['Manage staff', 'staff.php'],
        'metrics' => [['Staff', 'staff', 'People on record'], ['Leave requests', 'leave_requests', 'Awaiting review'], ['Open vacancies', 'vacancies', 'Roles to fill']],
    ],
    'Bursar' => [
        'title' => 'Finance workspace',
        'description' => 'Review payroll activity and financial reporting.',
        'action' => ['Open payroll', 'payroll.php'],
        'metrics' => [['Monthly payroll', 'monthly_payroll', 'Current payroll total'], ['Staff', 'staff', 'People covered']],
    ],
    'Auditor' => [
        'title' => 'Audit overview',
        'description' => 'Read-only access to school records and operational reports.',
        'action' => ['Review reports', 'reports.php'],
        'metrics' => [['Staff', 'staff', 'People on record'], ['Departments', 'departments', 'School units'], ['Leave requests', 'leave_requests', 'Awaiting review'], ['Open vacancies', 'vacancies', 'Roles to fill']],
    ],
];
$view = $dashboardContent[$role] ?? $dashboardContent['Human Resource Officer'];
$roleClass = strtolower(str_replace(' ', '-', $role));
$pageTitle = 'Dashboard';
$stats = getDashboardStats();
$moduleLinks = [
    'staff' => ['Staff directory', 'staff.php', 'Review school personnel records'],
    'departments' => ['Departments', 'departments.php', 'Browse school units and cost centres'],
    'payroll' => ['Payroll', 'payroll.php', 'Review payroll records'],
    'leave' => ['Leave management', 'leave.php', 'Review leave applications'],
    'vacancies' => ['Recruitment', 'vacancies.php', 'Track current vacancies'],
    'reports' => ['Reports', 'reports.php', 'View operational summaries'],
];
require_once BASE_PATH . '/app/includes/header.php';
?>

<div class="role-dashboard dashboard-role-<?= htmlspecialchars($roleClass) ?>">
<section class="dashboard-intro">
    <div class="dashboard-intro-copy">
        <p class="dashboard-kicker"><span class="dashboard-live-dot"></span><?= htmlspecialchars($role) ?> workspace</p>
        <h2><?= htmlspecialchars($view['title']) ?></h2>
        <p><?= htmlspecialchars($view['description']) ?></p>
    </div>
    <a class="dashboard-primary-action" href="<?= APP_URL ?>/public/<?= htmlspecialchars($view['action'][1]) ?>">
        <span><?= htmlspecialchars($view['action'][0]) ?></span>
        <span aria-hidden="true">&rarr;</span>
    </a>
</section>

<section class="content-grid dashboard-metrics" aria-label="Workspace metrics">
    <?php foreach ($view['metrics'] as $index => [$label, $metric, $caption]): ?>
        <div class="stat-card dashboard-stat dashboard-stat-<?= $index + 1 ?>">
            <div class="dashboard-stat-heading">
                <small><?= htmlspecialchars($label) ?></small>
                <span class="dashboard-stat-index"><?= sprintf('%02d', $index + 1) ?></span>
            </div>
            <h3><?= $metric === 'monthly_payroll' ? formatCurrency($stats[$metric]) : number_format((int) $stats[$metric]) ?></h3>
            <span><?= htmlspecialchars($caption) ?></span>
        </div>
    <?php endforeach; ?>
</section>

<section class="dashboard-modules">
    <div class="dashboard-section-heading">
        <div>
            <p class="eyebrow">Your access</p>
            <h2>Work areas</h2>
        </div>
        <span><?= count(array_filter($moduleLinks, fn($item, $module) => hasPermission($module), ARRAY_FILTER_USE_BOTH)) ?> available</span>
    </div>
    <div class="module-grid">
    <?php foreach ($moduleLinks as $module => [$label, $path, $description]): ?>
        <?php if (hasPermission($module)): ?>
            <a class="module-link module-link-<?= htmlspecialchars($module) ?>" href="<?= APP_URL ?>/public/<?= $path ?>">
                <span class="module-link-topline"><span><?= htmlspecialchars($module) ?></span><span aria-hidden="true">&nearr;</span></span>
                <span class="module-link-label"><?= htmlspecialchars($label) ?></span>
                <span class="module-link-description"><?= htmlspecialchars($description) ?></span>
            </a>
        <?php endif; ?>
    <?php endforeach; ?>
    </div>
</section>
</div>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
