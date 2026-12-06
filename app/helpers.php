<?php

function redirect(string $path): void
{
    header('Location: ' . rtrim(APP_URL, '/') . '/' . ltrim($path, '/'));
    exit;
}

function valueOrDefault($value, $default = '')
{
    return $value !== null && $value !== '' ? $value : $default;
}

function formatCurrency($amount): string
{
    return 'UGX ' . number_format((float) $amount, 2);
}

function getDashboardStats(): array
{
    $stats = [
        'staff' => 284,
        'departments' => 8,
        'active_contracts' => 242,
        'monthly_payroll' => 167500.00,
        'leave_requests' => 19,
        'vacancies' => 12,
    ];

    try {
        $pdo = getDbConnection();

        if (tableExists($pdo, 'staff')) {
            $stats['staff'] = (int) $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();
        }

        if (tableExists($pdo, 'departments')) {
            $stats['departments'] = (int) $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
        }

        if (tableExists($pdo, 'employment_contracts')) {
            $stats['active_contracts'] = (int) $pdo->query("SELECT COUNT(*) FROM employment_contracts WHERE status = 'Active'")->fetchColumn();
        }

        if (tableExists($pdo, 'leave_applications')) {
            $stats['leave_requests'] = (int) $pdo->query("SELECT COUNT(*) FROM leave_applications WHERE status = 'Applied'")->fetchColumn();
        }

        if (tableExists($pdo, 'vacancies')) {
            $stats['vacancies'] = (int) $pdo->query("SELECT COUNT(*) FROM vacancies WHERE status = 'Open'")->fetchColumn();
        }

        if (tableExists($pdo, 'payslips')) {
            $stats['monthly_payroll'] = (float) $pdo->query('SELECT COALESCE(SUM(net_pay), 0) FROM payslips')->fetchColumn();
        }
    } catch (Throwable $e) {
        // Fallback to demo values if the database is not yet created.
    }

    return $stats;
}

function getDepartmentList(): array
{
    $items = [];
    try {
        $pdo = getDbConnection();
        if (!tableExists($pdo, 'departments')) {
            return getSampleDepartments();
        }

        $stmt = $pdo->query('SELECT department_id, department_name, cost_centre, created_at FROM departments ORDER BY department_name ASC');
        $items = $stmt->fetchAll();
    } catch (Throwable $e) {
        $items = getSampleDepartments();
    }

    return $items;
}

function getStaffList(): array
{
    $items = [];
    try {
        $pdo = getDbConnection();
        if (!tableExists($pdo, 'staff')) {
            return getSampleStaffList();
        }

        $stmt = $pdo->query(
            'SELECT s.staff_id, s.staff_no, s.first_name, s.last_name, s.status, s.staff_type, d.department_name, p.position_title
             FROM staff s
             LEFT JOIN departments d ON d.department_id = s.department_id
             LEFT JOIN positions p ON p.position_id = s.position_id
             ORDER BY s.last_name, s.first_name'
        );
        $items = $stmt->fetchAll();
    } catch (Throwable $e) {
        $items = getSampleStaffList();
    }

    return $items;
}

function addDepartment(array $data): array
{
    $departmentName = trim((string) ($data['department_name'] ?? ''));
    $costCentre = trim((string) ($data['cost_centre'] ?? ''));

    if ($departmentName === '') {
        return ['success' => false, 'message' => 'Department name is required.'];
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare('INSERT INTO departments (department_name, cost_centre, created_at, updated_at) VALUES (:department_name, :cost_centre, NOW(), NOW())');
        $stmt->execute([
            'department_name' => $departmentName,
            'cost_centre' => $costCentre,
        ]);

        return ['success' => true, 'message' => 'Department created successfully.'];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => 'Unable to create department. It may already exist.'];
    }
}

function addStaff(array $data): array
{
    $firstName = trim((string) ($data['first_name'] ?? ''));
    $lastName = trim((string) ($data['last_name'] ?? ''));
    $staffType = (string) ($data['staff_type'] ?? 'Teaching');
    $gender = (string) ($data['gender'] ?? 'Male');
    $departmentId = (int) ($data['department_id'] ?? 0);
    $dateJoined = trim((string) ($data['date_joined'] ?? ''));
    $staffNo = trim((string) ($data['staff_no'] ?? ''));

    if ($firstName === '' || $lastName === '' || $staffNo === '' || $dateJoined === '') {
        return ['success' => false, 'message' => 'Please fill in all required staff details.'];
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare('INSERT INTO staff (staff_no, first_name, last_name, gender, phone, email, staff_type, status, department_id, position_id, grade_id, date_joined, bank_name, bank_account, tax_number, social_security_no, created_at, updated_at) VALUES (:staff_no, :first_name, :last_name, :gender, :phone, :email, :staff_type, :status, :department_id, :position_id, :grade_id, :date_joined, :bank_name, :bank_account, :tax_number, :social_security_no, NOW(), NOW())');

        $stmt->execute([
            'staff_no' => $staffNo,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'gender' => $gender,
            'phone' => trim((string) ($data['phone'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'staff_type' => $staffType,
            'status' => 'Active',
            'department_id' => $departmentId ?: null,
            'position_id' => null,
            'grade_id' => null,
            'date_joined' => $dateJoined,
            'bank_name' => trim((string) ($data['bank_name'] ?? '')),
            'bank_account' => trim((string) ($data['bank_account'] ?? '')),
            'tax_number' => trim((string) ($data['tax_number'] ?? '')),
            'social_security_no' => trim((string) ($data['social_security_no'] ?? '')),
        ]);

        return ['success' => true, 'message' => 'Staff member added successfully.'];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => 'Unable to add staff member. Check the employee number or contact details.'];
    }
}

function removeStaffMember(int $staffId): array
{
    if ($staffId < 1) {
        return ['success' => false, 'message' => 'Select a valid staff member.'];
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("UPDATE staff SET status = 'Exited', updated_at = NOW() WHERE staff_id = :staff_id AND status <> 'Exited'");
        $stmt->execute(['staff_id' => $staffId]);

        if ($stmt->rowCount() === 0) {
            return ['success' => false, 'message' => 'Staff member was not found or is already removed.'];
        }

        return ['success' => true, 'message' => 'Staff member marked as exited. Historical records are retained.'];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => 'Unable to remove this staff member.'];
    }
}

function getPayrollList(): array
{
    $items = [];
    try {
        $pdo = getDbConnection();
        if (!tableExists($pdo, 'payslips')) {
            return getSamplePayrollList();
        }

        $stmt = $pdo->query(
            'SELECT p.payslip_id, pp.period_name, s.staff_no, CONCAT(s.first_name, " ", s.last_name) AS employee_name, p.net_pay, p.created_at
             FROM payslips p
             INNER JOIN payroll_periods pp ON pp.period_id = p.period_id
             INNER JOIN staff s ON s.staff_id = p.staff_id
             ORDER BY p.created_at DESC LIMIT 20'
        );
        $items = $stmt->fetchAll();
        foreach ($items as &$item) {
            $item['status'] = 'Approved';
        }
        unset($item);
    } catch (Throwable $e) {
        $items = getSamplePayrollList();
    }

    return $items;
}

function getLeaveList(): array
{
    $items = [];
    try {
        $pdo = getDbConnection();
        if (!tableExists($pdo, 'leave_applications')) {
            return getSampleLeaveList();
        }

        $stmt = $pdo->query(
            'SELECT la.leave_type, la.start_date, la.end_date, la.status, CONCAT(s.first_name, " ", s.last_name) AS employee_name
             FROM leave_applications la
             INNER JOIN staff s ON s.staff_id = la.staff_id
             ORDER BY la.created_at DESC LIMIT 20'
        );
        $items = $stmt->fetchAll();
    } catch (Throwable $e) {
        $items = getSampleLeaveList();
    }

    return $items;
}

function getVacancyList(): array
{
    $items = [];
    try {
        $pdo = getDbConnection();
        if (!tableExists($pdo, 'vacancies')) {
            return getSampleVacancyList();
        }

        $stmt = $pdo->query('SELECT vacancy_id, position_title, department_name, number_required, closing_date, status, requirements FROM vacancies ORDER BY closing_date DESC');
        $items = $stmt->fetchAll();
    } catch (Throwable $e) {
        $items = getSampleVacancyList();
    }

    return $items;
}

function addVacancy(array $data): array
{
    $positionTitle = trim((string) ($data['position_title'] ?? ''));
    $departmentName = trim((string) ($data['department_name'] ?? ''));
    $closingDate = trim((string) ($data['closing_date'] ?? ''));

    if ($positionTitle === '' || $closingDate === '') {
        return ['success' => false, 'message' => 'Position title and closing date are required.'];
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare('INSERT INTO vacancies (position_title, department_name, number_required, closing_date, status, requirements, created_at, updated_at) VALUES (:position_title, :department_name, :number_required, :closing_date, :status, :requirements, NOW(), NOW())');
        $stmt->execute([
            'position_title' => $positionTitle,
            'department_name' => $departmentName,
            'number_required' => (int) ($data['number_required'] ?? 1),
            'closing_date' => $closingDate,
            'status' => 'Open',
            'requirements' => trim((string) ($data['requirements'] ?? '')),
        ]);

        return ['success' => true, 'message' => 'Vacancy created successfully.'];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => 'Unable to create the vacancy at the moment.'];
    }
}

function addLeaveApplication(array $data): array
{
    $staffId = (int) ($data['staff_id'] ?? 0);
    $leaveType = (string) ($data['leave_type'] ?? 'Annual');
    $startDate = trim((string) ($data['start_date'] ?? ''));
    $endDate = trim((string) ($data['end_date'] ?? ''));

    if ($staffId <= 0 || $startDate === '' || $endDate === '') {
        return ['success' => false, 'message' => 'Please select a staff member and valid leave dates.'];
    }

    try {
        $pdo = getDbConnection();
        $days = max(1, (int) ((strtotime($endDate) - strtotime($startDate)) / 86400) + 1);
        $stmt = $pdo->prepare('INSERT INTO leave_applications (staff_id, leave_type, start_date, end_date, days_applied, reason, status, created_at, updated_at) VALUES (:staff_id, :leave_type, :start_date, :end_date, :days_applied, :reason, :status, NOW(), NOW())');
        $stmt->execute([
            'staff_id' => $staffId,
            'leave_type' => $leaveType,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'days_applied' => $days,
            'reason' => trim((string) ($data['reason'] ?? '')),
            'status' => 'Applied',
        ]);

        return ['success' => true, 'message' => 'Leave application submitted successfully.'];
    } catch (Throwable $e) {
        return ['success' => false, 'message' => 'Unable to submit leave application.'];
    }
}

function getSampleStaffList(): array
{
    return [
        ['staff_no' => 'EMP-001', 'first_name' => 'Jane', 'last_name' => 'Mensah', 'department' => 'Primary', 'position' => 'Class Teacher', 'status' => 'Active'],
        ['staff_no' => 'EMP-002', 'first_name' => 'Kwame', 'last_name' => 'Boateng', 'department' => 'Science', 'position' => 'Senior Teacher', 'status' => 'On Leave'],
        ['staff_no' => 'EMP-003', 'first_name' => 'Aisha', 'last_name' => 'Abdulai', 'department' => 'Administration', 'position' => 'HR Officer', 'status' => 'Active'],
        ['staff_no' => 'EMP-004', 'first_name' => 'Daniel', 'last_name' => 'Addo', 'department' => 'Secondary', 'position' => 'Accountant', 'status' => 'Active'],
    ];
}

function getSamplePayrollList(): array
{
    return [
        ['period' => 'July 2026', 'staff_no' => 'EMP-001', 'name' => 'Jane Mensah', 'net_pay' => 2800.00, 'status' => 'Paid'],
        ['period' => 'July 2026', 'staff_no' => 'EMP-002', 'name' => 'Kwame Boateng', 'net_pay' => 3100.00, 'status' => 'Processing'],
        ['period' => 'July 2026', 'staff_no' => 'EMP-003', 'name' => 'Aisha Abdulai', 'net_pay' => 4200.00, 'status' => 'Approved'],
    ];
}

function getSampleLeaveList(): array
{
    return [
        ['staff' => 'Daniel Addo', 'type' => 'Annual', 'start' => '2026-09-15', 'end' => '2026-09-19', 'status' => 'Approved'],
        ['staff' => 'Jane Mensah', 'type' => 'Sick', 'start' => '2026-09-18', 'end' => '2026-09-21', 'status' => 'Applied'],
        ['staff' => 'Kwame Boateng', 'type' => 'Study', 'start' => '2026-10-01', 'end' => '2026-10-08', 'status' => 'Approved'],
    ];
}

function getSampleVacancyList(): array
{
    return [
        ['position_title' => 'Science Teacher', 'department_name' => 'Secondary', 'number_required' => 2, 'closing_date' => '2026-10-15', 'status' => 'Open', 'requirements' => 'B.Ed in Science Education'],
        ['position_title' => 'Class Teacher', 'department_name' => 'Primary', 'number_required' => 3, 'closing_date' => '2026-10-20', 'status' => 'Open', 'requirements' => 'Teaching certificate and classroom experience'],
    ];
}

function getSampleDepartments(): array
{
    return [
        ['department_name' => 'Nursery', 'cost_centre' => 'NUR-01'],
        ['department_name' => 'Primary', 'cost_centre' => 'PRI-02'],
        ['department_name' => 'Secondary', 'cost_centre' => 'SEC-03'],
        ['department_name' => 'Administration', 'cost_centre' => 'ADM-04'],
    ];
}
