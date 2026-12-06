<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('reports');

$currentPage = 'reports';
$pageTitle = 'Reports';
$stats = getDashboardStats();
$departmentList = getDepartmentList();
$staffList = getStaffList();

$reportRows = [];
foreach ($departmentList as $department) {
    $deptName = (string) ($department['department_name'] ?? 'Unassigned');
    $count = 0;
    foreach ($staffList as $member) {
        $memberDept = (string) ($member['department_name'] ?? $member['department'] ?? '');
        if ($memberDept === $deptName) {
            $count++;
        }
    }

    $reportRows[] = [
        'department' => $deptName,
        'employees' => $count,
        'cost_centre' => $department['cost_centre'] ?? 'N/A',
    ];
}

require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="content-grid">
    <div class="stat-card success">
        <small>Staff Count</small>
        <h3><?= $stats['staff'] ?></h3>
        <span>Across all departments</span>
    </div>

    <div class="stat-card info">
        <small>Vacancies</small>
        <h3><?= $stats['vacancies'] ?></h3>
        <span>Open recruitment posts</span>
    </div>

    <div class="stat-card warning">
        <small>Leave Requests</small>
        <h3><?= $stats['leave_requests'] ?></h3>
        <span>Awaiting review</span>
    </div>

    <div class="stat-card danger">
        <small>Payroll</small>
        <h3><?= formatCurrency($stats['monthly_payroll']) ?></h3>
        <span>Estimated monthly run</span>
    </div>
</section>

<section class="panel">
    <div class="panel-header">
        <h3>Department Summary</h3>
        <span class="chip">Live</span>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Cost Centre</th>
                    <th>Employees</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reportRows)): ?>
                    <tr>
                        <td colspan="3">No department data available.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reportRows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['department']) ?></td>
                            <td><?= htmlspecialchars($row['cost_centre']) ?></td>
                            <td><?= (int) $row['employees'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
