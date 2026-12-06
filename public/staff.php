<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('staff');

$currentPage = 'staff';
$pageTitle = 'Staff Management';
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePermission('staff', 'manage');
    $result = removeStaffMember((int) ($_POST['staff_id'] ?? 0));
    $message = $result['message'];
    $success = (bool) $result['success'];
}

$staffList = getStaffList();
require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Staff Directory</h3>
        <?php if (hasPermission('staff', 'manage')): ?>
            <a class="btn btn-primary" href="add-staff.php">Add Staff</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Staff No.</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Status</th>
                    <?php if (hasPermission('staff', 'manage')): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($staffList)): ?>
                    <tr>
                        <td colspan="<?= hasPermission('staff', 'manage') ? '6' : '5' ?>">No staff records found yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($staffList as $member): ?>
                        <tr>
                            <td><?= htmlspecialchars($member['staff_no'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) ?></td>
                            <td><?= htmlspecialchars($member['department_name'] ?? $member['department'] ?? 'Unassigned') ?></td>
                            <td><?= htmlspecialchars($member['position_title'] ?? $member['position'] ?? 'Not assigned') ?></td>
                            <td><span class="status-pill <?= strtolower(str_replace(' ', '-', ($member['status'] ?? 'Active'))) ?>"><?= htmlspecialchars($member['status'] ?? 'Active') ?></span></td>
                            <?php if (hasPermission('staff', 'manage')): ?>
                                <td>
                                    <?php if (($member['status'] ?? 'Active') !== 'Exited'): ?>
                                        <form method="post" onsubmit="return confirm('Remove this staff member from the active staff list?');">
                                            <input type="hidden" name="staff_id" value="<?= (int) $member['staff_id'] ?>">
                                            <button class="btn btn-ghost" style="padding: 8px 12px;" type="submit">Remove</button>
                                        </form>
                                    <?php else: ?>
                                        <span>Removed</span>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
