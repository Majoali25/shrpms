<?php

function ensureDatabaseExists(): void
{
    try {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        $pdo->exec('CREATE DATABASE IF NOT EXISTS ' . DB_NAME);
    } catch (Throwable $e) {
        error_log('Database creation failed: ' . $e->getMessage());
    }
}

function getDbConnection(): PDO
{
    ensureDatabaseExists();

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return $pdo;
    } catch (PDOException $e) {
        throw new RuntimeException('Database connection failed: ' . $e->getMessage());
    }
}

function ensureRequiredTables(): void
{
    try {
        $pdo = getDbConnection();

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS users (
                user_id INT NOT NULL AUTO_INCREMENT,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NULL UNIQUE,
                password_hash VARCHAR(255) NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                role ENUM('Administrator','Head Teacher','Human Resource Officer','Bursar','Auditor') NOT NULL DEFAULT 'Human Resource Officer',
                linked_id INT NULL,
                is_active BOOLEAN NOT NULL DEFAULT TRUE,
                last_login DATETIME NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (user_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS password_hash VARCHAR(255) NOT NULL DEFAULT '' AFTER email");
        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(100) NULL UNIQUE AFTER username");
        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS full_name VARCHAR(100) NOT NULL DEFAULT '' AFTER password_hash");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS api_tokens (
                token_id BIGINT NOT NULL AUTO_INCREMENT,
                user_id INT NOT NULL,
                token_hash CHAR(64) NOT NULL UNIQUE,
                expires_at DATETIME NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (token_id),
                KEY idx_api_tokens_user_id (user_id),
                CONSTRAINT fk_api_tokens_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS password_resets (
                reset_id INT NOT NULL AUTO_INCREMENT,
                user_id INT NOT NULL,
                token VARCHAR(128) NOT NULL UNIQUE,
                expires_at DATETIME NOT NULL,
                used_at DATETIME NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (reset_id),
                KEY idx_password_resets_user_id (user_id),
                CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS departments (
                department_id INT NOT NULL AUTO_INCREMENT,
                department_name VARCHAR(60) NOT NULL UNIQUE,
                cost_centre VARCHAR(30) NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (department_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS positions (
                position_id INT NOT NULL AUTO_INCREMENT,
                position_title VARCHAR(80) NOT NULL,
                department_id INT NOT NULL,
                grade_id INT NOT NULL DEFAULT 1,
                established_posts INT NOT NULL DEFAULT 1,
                filled_posts INT NOT NULL DEFAULT 0,
                job_description TEXT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (position_id),
                KEY idx_positions_department (department_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS staff (
                staff_id INT NOT NULL AUTO_INCREMENT,
                staff_no VARCHAR(20) NOT NULL UNIQUE,
                first_name VARCHAR(50) NOT NULL,
                last_name VARCHAR(50) NOT NULL,
                gender ENUM('Male','Female') NOT NULL,
                phone VARCHAR(20) NULL,
                email VARCHAR(100) NULL UNIQUE,
                staff_type ENUM('Teaching','Non-Teaching','Administration') NOT NULL,
                status ENUM('Active','On Leave','Suspended','Exited') NOT NULL DEFAULT 'Active',
                department_id INT NULL,
                position_id INT NULL,
                grade_id INT NULL,
                date_joined DATE NOT NULL,
                bank_name VARCHAR(80) NULL,
                bank_account VARCHAR(40) NULL,
                tax_number VARCHAR(40) NULL,
                social_security_no VARCHAR(40) NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (staff_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS vacancies (
                vacancy_id INT NOT NULL AUTO_INCREMENT,
                position_title VARCHAR(80) NOT NULL,
                department_name VARCHAR(80) NULL,
                number_required INT NOT NULL DEFAULT 1,
                closing_date DATE NOT NULL,
                status ENUM('Open','Closed','Filled','Cancelled') NOT NULL DEFAULT 'Open',
                requirements TEXT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (vacancy_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS job_applications (
                application_id INT NOT NULL AUTO_INCREMENT,
                vacancy_id INT NOT NULL,
                applicant_name VARCHAR(100) NOT NULL,
                phone VARCHAR(20) NULL,
                email VARCHAR(100) NULL,
                qualification VARCHAR(120) NULL,
                experience_years TINYINT NULL,
                interview_score DECIMAL(5,2) NULL,
                status ENUM('Received','Shortlisted','Interviewed','Offered','Appointed','Rejected') NOT NULL DEFAULT 'Received',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (application_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS leave_applications (
                application_id INT NOT NULL AUTO_INCREMENT,
                staff_id INT NOT NULL,
                leave_type ENUM('Annual','Sick','Maternity','Paternity','Compassionate','Study','Unpaid') NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                days_applied TINYINT NOT NULL,
                reason VARCHAR(255) NULL,
                status ENUM('Applied','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Applied',
                approved_by INT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (application_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payroll_periods (
                period_id INT NOT NULL AUTO_INCREMENT,
                period_name VARCHAR(30) NOT NULL UNIQUE,
                month_number TINYINT NOT NULL,
                payroll_year YEAR NOT NULL,
                start_date DATE NOT NULL,
                end_date DATE NOT NULL,
                payment_date DATE NULL,
                status ENUM('Open','Processing','Approved','Paid','Closed') NOT NULL DEFAULT 'Open',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NULL,
                PRIMARY KEY (period_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS payslips (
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
                updated_at DATETIME NULL,
                PRIMARY KEY (payslip_id)
            ) ENGINE=InnoDB
        ");

        $pdo->exec("ALTER TABLE users ADD COLUMN IF NOT EXISTS email VARCHAR(100) NULL UNIQUE AFTER username");

        $count = (int) $pdo->query('SELECT COUNT(*) FROM users WHERE username = "admin"')->fetchColumn();
        if ($count === 0) {
            $pdo->prepare('INSERT INTO users (username, email, password_hash, full_name, role, is_active, last_login, created_at, updated_at) VALUES (:username, :email, :password_hash, :full_name, :role, 1, NULL, NOW(), NOW())')->execute([
                'username' => 'admin',
                'email' => 'admin@school.local',
                'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
                'full_name' => 'System Administrator',
                'role' => 'Administrator',
            ]);
        }
    } catch (Throwable $e) {
        error_log('Failed to ensure required tables: ' . $e->getMessage());
    }
}

function tableExists(PDO $pdo, string $table): bool
{
    $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
    return $stmt->rowCount() > 0;
}
