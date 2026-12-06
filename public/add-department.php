<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('departments', 'manage');

$currentPage = 'departments';
$pageTitle = 'Add Department';
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = addDepartment($_POST);
    $message = $result['message'];
    $success = (bool) $result['success'];
}

require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Add Department</h3>
        <a class="btn btn-ghost" href="departments.php">Back to list</a>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form" style="max-width: 560px;">
        <label>
            <span>Department Name</span>
            <input type="text" name="department_name" placeholder="Science Department" required>
        </label>

        <label>
            <span>Cost Centre</span>
            <input type="text" name="cost_centre" placeholder="SCI-01">
        </label>

        <button type="submit" class="btn btn-primary">Save Department</button>
    </form>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
