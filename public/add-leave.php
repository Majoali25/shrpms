<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('leave', 'manage');

$currentPage = 'leave';
$pageTitle = 'Add Leave';
$message = '';
$success = false;
$staffList = getStaffList();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = addLeaveApplication($_POST);
    $message = $result['message'];
    $success = (bool) $result['success'];
}

require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Apply for Leave</h3>
        <a class="btn btn-ghost" href="leave.php">Back to leave list</a>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form" style="max-width: 760px;">
        <div style="display:grid; grid-template-columns: repeat(2, minmax(220px, 1fr)); gap: 16px;">
            <label>
                <span>Employee</span>
                <select name="staff_id" required>
                    <option value="">Select staff member</option>
                    <?php foreach ($staffList as $staff): ?>
                        <option value="<?= (int) ($staff['staff_id'] ?? 0) ?>"><?= htmlspecialchars(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? '')) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span>Leave Type</span>
                <select name="leave_type" required>
                    <option value="Annual">Annual</option>
                    <option value="Sick">Sick</option>
                    <option value="Maternity">Maternity</option>
                    <option value="Paternity">Paternity</option>
                    <option value="Compassionate">Compassionate</option>
                    <option value="Study">Study</option>
                    <option value="Unpaid">Unpaid</option>
                </select>
            </label>

            <label>
                <span>Start Date</span>
                <input type="date" name="start_date" required>
            </label>

            <label>
                <span>End Date</span>
                <input type="date" name="end_date" required>
            </label>
        </div>

        <label>
            <span>Reason</span>
            <textarea name="reason" rows="4" placeholder="Reason for the leave request"></textarea>
        </label>

        <button type="submit" class="btn btn-primary">Submit Leave Request</button>
    </form>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
