<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('vacancies', 'manage');

$currentPage = 'vacancies';
$pageTitle = 'Add Vacancy';
$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = addVacancy($_POST);
    $message = $result['message'];
    $success = (bool) $result['success'];
}

require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Add Recruitment Vacancy</h3>
        <a class="btn btn-ghost" href="vacancies.php">Back to vacancies</a>
    </div>

    <?php if ($message): ?>
        <div class="alert <?= $success ? 'alert-success' : 'alert-danger' ?>"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="auth-form" style="max-width: 760px;">
        <div style="display:grid; grid-template-columns: repeat(2, minmax(220px, 1fr)); gap: 16px;">
            <label>
                <span>Position Title</span>
                <input type="text" name="position_title" placeholder="Senior Science Teacher" required>
            </label>

            <label>
                <span>Department</span>
                <input type="text" name="department_name" placeholder="Secondary">
            </label>

            <label>
                <span>Number Required</span>
                <input type="number" name="number_required" min="1" value="1" required>
            </label>

            <label>
                <span>Closing Date</span>
                <input type="date" name="closing_date" required>
            </label>
        </div>

        <label>
            <span>Requirements</span>
            <textarea name="requirements" rows="5" placeholder="Qualifications, experience, licenses, and other requirements..."></textarea>
        </label>

        <button type="submit" class="btn btn-primary">Save Vacancy</button>
    </form>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
