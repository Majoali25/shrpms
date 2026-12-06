<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('vacancies');

$currentPage = 'vacancies';
$pageTitle = 'Recruitment';
$vacancyList = getVacancyList();
require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Vacancies and Recruitment</h3>
        <?php if (hasPermission('vacancies', 'manage')): ?>
            <a class="btn btn-primary" href="add-vacancy.php">New Vacancy</a>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Required</th>
                    <th>Closing Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($vacancyList)): ?>
                    <tr>
                        <td colspan="5">No vacancies have been posted yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($vacancyList as $vacancy): ?>
                        <tr>
                            <td><?= htmlspecialchars($vacancy['position_title'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($vacancy['department_name'] ?? 'General') ?></td>
                            <td><?= (int) ($vacancy['number_required'] ?? 1) ?></td>
                            <td><?= htmlspecialchars($vacancy['closing_date'] ?? 'N/A') ?></td>
                            <td><span class="status-pill <?= strtolower($vacancy['status'] ?? 'Open') ?>"><?= htmlspecialchars($vacancy['status'] ?? 'Open') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
