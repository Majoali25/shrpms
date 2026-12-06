<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('departments');

$currentPage = 'departments';
$pageTitle = 'Departments';
$departments = getDepartmentList();
require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Departments and Cost Centres</h3>
        <?php if (hasPermission('departments', 'manage')): ?>
            <a class="btn btn-primary" href="add-department.php">New Department</a>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Cost Centre</th>
                    <th>Employees</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($departments)): ?>
                    <tr>
                        <td colspan="4">No departments have been created yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($departments as $department): ?>
                        <tr>
                            <td><?= htmlspecialchars($department['department_name'] ?? 'Unnamed Department') ?></td>
                            <td><?= htmlspecialchars($department['cost_centre'] ?? 'N/A') ?></td>
                            <td><?= (int) (count(array_filter(getStaffList(), fn($staff) => ($staff['department_name'] ?? $staff['department'] ?? '') === ($department['department_name'] ?? '')))) ?></td>
                            <td><a href="#" class="link-btn">View</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
