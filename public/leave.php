<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('leave');

$currentPage = 'leave';
$pageTitle = 'Leave Management';
$leaveList = getLeaveList();
$staffList = getStaffList();
require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Leave Applications</h3>
        <?php if (hasPermission('leave', 'manage')): ?>
            <a class="btn btn-primary" href="add-leave.php">New Leave</a>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($leaveList)): ?>
                    <tr>
                        <td colspan="5">No leave applications found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($leaveList as $entry): ?>
                        <tr>
                            <td><?= htmlspecialchars($entry['employee_name'] ?? $entry['staff'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($entry['leave_type'] ?? $entry['type'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($entry['start_date'] ?? $entry['start'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($entry['end_date'] ?? $entry['end'] ?? 'N/A') ?></td>
                            <td><span class="status-pill <?= strtolower($entry['status'] ?? 'Applied') ?>"><?= htmlspecialchars($entry['status'] ?? 'Applied') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
