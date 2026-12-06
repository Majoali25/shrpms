<aside class="sidebar">
    <div class="brand">
        <div class="brand-mark">HRPMS</div>
        <div>
            <h2>HRPMS</h2>
            <span>School System</span>
        </div>
    </div>

    <nav class="nav-menu">
        <?php
        $navigationItems = [
            'staff' => ['Staff', 'staff.php'],
            'departments' => ['Departments', 'departments.php'],
            'payroll' => ['Payroll', 'payroll.php'],
            'leave' => ['Leave', 'leave.php'],
            'vacancies' => ['Recruitment', 'vacancies.php'],
            'reports' => ['Reports', 'reports.php'],
        ];
        ?>
        <a href="<?= APP_URL ?>/public/dashboard.php" class="nav-item <?= ($currentPage ?? '') === 'dashboard' ? 'active' : '' ?>">
            <span>My Dashboard</span>
        </a>
        <?php foreach ($navigationItems as $module => [$label, $path]): ?>
            <?php if (hasPermission($module)): ?>
                <a href="<?= APP_URL ?>/public/<?= $path ?>" class="nav-item <?= ($currentPage ?? '') === $module ? 'active' : '' ?>">
                    <span><?= htmlspecialchars($label) ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <a href="<?= APP_URL ?>/public/logout.php" class="nav-item danger">
            <span>Logout</span>
        </a>
    </nav>
</aside>
