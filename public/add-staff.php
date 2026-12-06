<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('staff', 'manage');

$currentPage = 'staff';
$pageTitle = 'Add Staff';
$message = '';
$success = false;
$departments = getDepartmentList();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = addStaff($_POST);
    $message = $result['message'];
    $success = (bool) $result['success'];
}

require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Add Staff Member</h3>
        <a class="btn btn-ghost" href="staff.php">Back to staff list</a>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form" style="max-width: 760px;">
        <div style="display:grid; grid-template-columns: repeat(2, minmax(220px, 1fr)); gap: 16px;">
            <label>
                <span>Staff Number</span>
                <input type="text" name="staff_no" placeholder="EMP-010" required>
            </label>

            <label>
                <span>Gender</span>
                <select name="gender" required>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </label>

            <label>
                <span>First Name</span>
                <input type="text" name="first_name" placeholder="Mary" required>
            </label>

            <label>
                <span>Last Name</span>
                <input type="text" name="last_name" placeholder="Adu" required>
            </label>

            <label>
                <span>Staff Type</span>
                <select name="staff_type" required>
                    <option value="Teaching">Teaching</option>
                    <option value="Non-Teaching">Non-Teaching</option>
                    <option value="Administration">Administration</option>
                </select>
            </label>

            <label>
                <span>Department</span>
                <select name="department_id">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $department): ?>
                        <option value="<?= (int) ($department['department_id'] ?? 0) ?>"><?= htmlspecialchars($department['department_name'] ?? 'Department') ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>
                <span>Date Joined</span>
                <input type="date" name="date_joined" required>
            </label>

            <label>
                <span>Phone</span>
                <input type="text" name="phone" placeholder="0244 000 000">
            </label>

            <label>
                <span>Email</span>
                <input type="email" name="email" placeholder="staff@school.edu">
            </label>

            <label>
                <span>Bank Name</span>
                <input type="text" name="bank_name" placeholder="GCB Bank">
            </label>

            <label>
                <span>Bank Account</span>
                <input type="text" name="bank_account" placeholder="1234567890">
            </label>

            <label>
                <span>Tax Number</span>
                <input type="text" name="tax_number" placeholder="TAX-001">
            </label>

            <label>
                <span>Social Security Number</span>
                <input type="text" name="social_security_no" placeholder="SSN-001">
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top: 12px;">Save Staff Record</button>
    </form>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
