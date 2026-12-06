CREATE DATABASE IF NOT EXISTS school_hr_payroll_db;
USE school_hr_payroll_db;

CREATE TABLE departments (
    department_id INT NOT NULL AUTO_INCREMENT,
    department_name VARCHAR(60) NOT NULL UNIQUE,
    cost_centre VARCHAR(30),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (department_id)
) ENGINE=InnoDB;

CREATE TABLE job_grades (
    grade_id INT NOT NULL AUTO_INCREMENT,
    grade_code VARCHAR(15) NOT NULL UNIQUE,
    grade_name VARCHAR(60) NOT NULL,
    minimum_salary DECIMAL(12,2) NOT NULL,
    maximum_salary DECIMAL(12,2) NOT NULL,
    annual_leave_days TINYINT NOT NULL DEFAULT 21,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (grade_id)
) ENGINE=InnoDB;

CREATE TABLE positions (
    position_id INT NOT NULL AUTO_INCREMENT,
    position_title VARCHAR(80) NOT NULL,
    department_id INT NOT NULL,
    grade_id INT NOT NULL,
    established_posts INT NOT NULL DEFAULT 1,
    filled_posts INT NOT NULL DEFAULT 0,
    job_description TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (position_id)
) ENGINE=InnoDB;

CREATE TABLE vacancies (
    vacancy_id INT NOT NULL AUTO_INCREMENT,
    position_id INT NOT NULL,
    advert_date DATE NOT NULL,
    closing_date DATE NOT NULL,
    number_required INT NOT NULL DEFAULT 1,
    requirements TEXT,
    status ENUM('Open','Closed','Filled','Cancelled') NOT NULL DEFAULT 'Open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (vacancy_id)
) ENGINE=InnoDB;

CREATE TABLE job_applications (
    application_id INT NOT NULL AUTO_INCREMENT,
    vacancy_id INT NOT NULL,
    applicant_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100),
    qualification VARCHAR(120),
    experience_years TINYINT,
    cv_path VARCHAR(255),
    interview_score DECIMAL(5,2),
    status ENUM('Received','Shortlisted','Interviewed','Offered','Appointed','Rejected') NOT NULL DEFAULT 'Received',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (application_id)
) ENGINE=InnoDB;

CREATE TABLE staff (
    staff_id INT NOT NULL AUTO_INCREMENT,
    staff_no VARCHAR(20) NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    gender ENUM('Male','Female') NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    staff_type ENUM('Teaching','Non-Teaching','Administration') NOT NULL,
    status ENUM('Active','On Leave','Suspended','Exited') NOT NULL DEFAULT 'Active',
    department_id INT,
    position_id INT,
    grade_id INT,
    date_joined DATE NOT NULL,
    bank_name VARCHAR(80),
    bank_account VARCHAR(40),
    tax_number VARCHAR(40),
    social_security_no VARCHAR(40),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (staff_id)
) ENGINE=InnoDB;

CREATE TABLE employment_contracts (
    contract_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    contract_type ENUM('Permanent','Fixed Term','Probation','Part Time','Volunteer') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE,
    basic_salary DECIMAL(12,2) NOT NULL,
    status ENUM('Active','Expired','Terminated','Renewed') NOT NULL DEFAULT 'Active',
    document_path VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (contract_id)
) ENGINE=InnoDB;

CREATE TABLE allowance_types (
    allowance_type_id INT NOT NULL AUTO_INCREMENT,
    allowance_name VARCHAR(60) NOT NULL UNIQUE,
    calculation_type ENUM('Fixed Amount','Percentage of Basic') NOT NULL DEFAULT 'Fixed Amount',
    default_value DECIMAL(12,2),
    is_taxable BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (allowance_type_id)
) ENGINE=InnoDB;

CREATE TABLE staff_allowances (
    allowance_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    allowance_type_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    effective_from DATE NOT NULL,
    effective_to DATE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (allowance_id)
) ENGINE=InnoDB;

CREATE TABLE deduction_types (
    deduction_type_id INT NOT NULL AUTO_INCREMENT,
    deduction_name VARCHAR(60) NOT NULL UNIQUE,
    deduction_category ENUM('Statutory','Loan','Welfare','Union','Other') NOT NULL,
    calculation_type ENUM('Fixed Amount','Percentage of Gross','Percentage of Basic') NOT NULL DEFAULT 'Fixed Amount',
    default_value DECIMAL(12,2),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (deduction_type_id)
) ENGINE=InnoDB;

CREATE TABLE staff_deductions (
    deduction_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    deduction_type_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    effective_from DATE NOT NULL,
    effective_to DATE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (deduction_id)
) ENGINE=InnoDB;

CREATE TABLE loans (
    loan_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    loan_type ENUM('Salary Advance','Staff Loan','Emergency','School Fees') NOT NULL,
    principal DECIMAL(12,2) NOT NULL,
    monthly_deduction DECIMAL(12,2) NOT NULL,
    balance DECIMAL(12,2) NOT NULL,
    issue_date DATE NOT NULL,
    status ENUM('Active','Cleared','Written Off','Suspended') NOT NULL DEFAULT 'Active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (loan_id)
) ENGINE=InnoDB;

CREATE TABLE leave_entitlements (
    entitlement_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    leave_year YEAR NOT NULL,
    leave_type ENUM('Annual','Sick','Maternity','Paternity','Compassionate','Study') NOT NULL,
    days_entitled TINYINT NOT NULL,
    days_taken TINYINT NOT NULL DEFAULT 0,
    days_balance TINYINT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (entitlement_id)
) ENGINE=InnoDB;

CREATE TABLE leave_applications (
    application_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL,
    leave_type ENUM('Annual','Sick','Maternity','Paternity','Compassionate','Study','Unpaid') NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    days_applied TINYINT NOT NULL,
    reason VARCHAR(255),
    status ENUM('Applied','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Applied',
    approved_by INT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (application_id)
) ENGINE=InnoDB;

CREATE TABLE payroll_periods (
    period_id INT NOT NULL AUTO_INCREMENT,
    period_name VARCHAR(30) NOT NULL UNIQUE,
    month_number TINYINT NOT NULL,
    payroll_year YEAR NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    payment_date DATE,
    status ENUM('Open','Processing','Approved','Paid','Closed') NOT NULL DEFAULT 'Open',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (period_id)
) ENGINE=InnoDB;

CREATE TABLE payslips (
    payslip_id BIGINT NOT NULL AUTO_INCREMENT,
    period_id INT NOT NULL,
    staff_id INT NOT NULL,
    basic_salary DECIMAL(12,2) NOT NULL,
    total_allowances DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    gross_pay DECIMAL(12,2) NOT NULL,
    tax_deducted DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    social_security DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    loan_recovery DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    other_deductions DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    net_pay DECIMAL(12,2) NOT NULL,
    days_absent TINYINT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (payslip_id)
) ENGINE=InnoDB;

CREATE TABLE payslip_details (
    detail_id BIGINT NOT NULL AUTO_INCREMENT,
    payslip_id BIGINT NOT NULL,
    line_type ENUM('Allowance','Deduction') NOT NULL,
    description VARCHAR(80) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (detail_id)
) ENGINE=InnoDB;

CREATE TABLE statutory_returns (
    return_id INT NOT NULL AUTO_INCREMENT,
    period_id INT NOT NULL,
    authority VARCHAR(80) NOT NULL,
    return_type ENUM('Income Tax','Social Security','Local Service Tax','Other') NOT NULL,
    total_amount DECIMAL(14,2) NOT NULL,
    submission_date DATE,
    reference_no VARCHAR(50),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (return_id)
) ENGINE=InnoDB;

CREATE TABLE separations (
    separation_id INT NOT NULL AUTO_INCREMENT,
    staff_id INT NOT NULL UNIQUE,
    separation_type ENUM('Resignation','Retirement','Contract End','Dismissal','Death','Transfer') NOT NULL,
    notice_date DATE,
    last_working_day DATE NOT NULL,
    final_dues DECIMAL(14,2),
    clearance_completed BOOLEAN NOT NULL DEFAULT FALSE,
    remarks VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (separation_id)
) ENGINE=InnoDB;

CREATE TABLE users (
    user_id INT NOT NULL AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('Administrator','Head Teacher','Human Resource Officer','Bursar','Auditor') NOT NULL DEFAULT 'Human Resource Officer',
    linked_id INT,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    last_login DATETIME,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB;

CREATE TABLE password_resets (
    reset_id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(128) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (reset_id),
    KEY idx_password_resets_user_id (user_id),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE audit_log (
    log_id BIGINT NOT NULL AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(30) NOT NULL,
    table_affected VARCHAR(60) NOT NULL,
    record_id VARCHAR(40),
    details TEXT,
    action_time DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (log_id)
) ENGINE=InnoDB;

ALTER TABLE positions ADD CONSTRAINT fk_positions_department_id FOREIGN KEY (department_id) REFERENCES departments(department_id);
ALTER TABLE positions ADD CONSTRAINT fk_positions_grade_id FOREIGN KEY (grade_id) REFERENCES job_grades(grade_id);
ALTER TABLE vacancies ADD CONSTRAINT fk_vacancies_position_id FOREIGN KEY (position_id) REFERENCES positions(position_id);
ALTER TABLE job_applications ADD CONSTRAINT fk_job_applications_vacancy_id FOREIGN KEY (vacancy_id) REFERENCES vacancies(vacancy_id);
ALTER TABLE staff ADD CONSTRAINT fk_staff_department_id FOREIGN KEY (department_id) REFERENCES departments(department_id);
ALTER TABLE staff ADD CONSTRAINT fk_staff_position_id FOREIGN KEY (position_id) REFERENCES positions(position_id);
ALTER TABLE staff ADD CONSTRAINT fk_staff_grade_id FOREIGN KEY (grade_id) REFERENCES job_grades(grade_id);
ALTER TABLE employment_contracts ADD CONSTRAINT fk_employment_contracts_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE staff_allowances ADD CONSTRAINT fk_staff_allowances_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE staff_allowances ADD CONSTRAINT fk_staff_allowances_allowance_type_id FOREIGN KEY (allowance_type_id) REFERENCES allowance_types(allowance_type_id);
ALTER TABLE staff_deductions ADD CONSTRAINT fk_staff_deductions_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE staff_deductions ADD CONSTRAINT fk_staff_deductions_deduction_type_id FOREIGN KEY (deduction_type_id) REFERENCES deduction_types(deduction_type_id);
ALTER TABLE loans ADD CONSTRAINT fk_loans_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE leave_entitlements ADD CONSTRAINT fk_leave_entitlements_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE leave_applications ADD CONSTRAINT fk_leave_applications_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE leave_applications ADD CONSTRAINT fk_leave_applications_approved_by FOREIGN KEY (approved_by) REFERENCES staff(staff_id);
ALTER TABLE payslips ADD CONSTRAINT fk_payslips_period_id FOREIGN KEY (period_id) REFERENCES payroll_periods(period_id);
ALTER TABLE payslips ADD CONSTRAINT fk_payslips_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE payslip_details ADD CONSTRAINT fk_payslip_details_payslip_id FOREIGN KEY (payslip_id) REFERENCES payslips(payslip_id);
ALTER TABLE statutory_returns ADD CONSTRAINT fk_statutory_returns_period_id FOREIGN KEY (period_id) REFERENCES payroll_periods(period_id);
ALTER TABLE separations ADD CONSTRAINT fk_separations_staff_id FOREIGN KEY (staff_id) REFERENCES staff(staff_id);
ALTER TABLE audit_log ADD CONSTRAINT fk_audit_log_user_id FOREIGN KEY (user_id) REFERENCES users(user_id);
