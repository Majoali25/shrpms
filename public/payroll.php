<?php
require_once __DIR__ . '/../app/bootstrap.php';
requirePermission('payroll');

$currentPage = 'payroll';
$pageTitle = 'Payroll';
$payrollList = getPayrollList();
require_once BASE_PATH . '/app/includes/header.php';
?>

<section class="panel">
    <div class="panel-header">
        <h3>Payroll Processing</h3>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Period</th>
                    <th>Staff No.</th>
                    <th>Employee</th>
                    <th>Net Pay</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($payrollList)): ?>
                    <tr>
                        <td colspan="5">No payroll record available yet.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($payrollList as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['period_name'] ?? $row['period'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($row['staff_no'] ?? 'N/A') ?></td>
                            <td><?= htmlspecialchars($row['employee_name'] ?? $row['name'] ?? 'N/A') ?></td>
                            <td><?= formatCurrency($row['net_pay'] ?? 0) ?></td>
                            <td><span class="status-pill <?= strtolower($row['status'] ?? 'approved') ?>"><?= htmlspecialchars($row['status'] ?? 'Approved') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once BASE_PATH . '/app/includes/footer.php'; ?>
