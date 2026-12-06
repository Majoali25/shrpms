# HRPMS Project Guide

This guide explains every important part of the School Human Resource and Payroll Management System (HRPMS) in simple language. It is written for both learning and presentation preparation.

## 1. What is HRPMS?

HRPMS is a system used to manage school employees and payroll.

It helps with:

- Staff records
- Departments and positions
- Recruitment and vacancies
- Leave applications
- Payroll and payslips
- Departments and reports
- User accounts and role-based access
- Mobile access through an API

The project has two main parts:

1. A PHP web application in the browser.
2. A React Native/Expo mobile application.

Both parts use the same MySQL database and, for the mobile app, the same PHP API.

## 2. Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Server-side logic and web pages |
| MySQL | Stores all system data |
| PDO | Secure database connection in PHP |
| HTML | Page structure |
| CSS | Page design |
| JavaScript | Small browser interactions |
| React Native | Mobile application interface |
| Expo | Runs and packages the mobile application |
| TypeScript | Type checking for the mobile application |
| Apache/XAMPP | Runs the PHP application locally |
| Expo Go | Opens the mobile app during development |

## 3. Project Folder Structure

```text
SHRPMS/
├── index.php                 Opening/splash page
├── README.md                 Project documentation
├── app/
│   ├── bootstrap.php         Loads configuration and shared PHP files
│   ├── config.php            Application URLs and database settings
│   ├── db.php                Database connection and table creation
│   ├── auth.php              Login, registration and permissions
│   ├── helpers.php           Dashboard values and database helper functions
│   └── includes/
│       ├── header.php        Shared dashboard page layout
│       ├── sidebar.php       Role-based navigation menu
│       └── footer.php        Shared footer
├── public/
│   ├── login.php             Web login page
│   ├── register.php          Account registration
│   ├── forgot-password.php  Password reset request
│   ├── reset-password.php   Password reset completion
│   ├── dashboard.php         Role-based dashboard
│   ├── staff.php             Staff records
│   ├── departments.php       Departments
│   ├── leave.php             Leave applications
│   ├── payroll.php           Payroll records
│   ├── vacancies.php         Recruitment vacancies
│   ├── reports.php           Reports
│   ├── api/index.php         Mobile API
│   └── assets/
│       ├── css/style.css     Website styling
│       └── js/app.js         Website JavaScript
├── database/schema.sql       Complete database structure
└── mobile/
    ├── App.tsx               Mobile interface and API logic
    ├── app.json              Expo app settings
    ├── package.json          Mobile dependencies
    └── package-lock.json     Exact installed dependency versions
```

## 4. How a Page is Loaded

This is a typical web page request:

```text
Browser
  -> public/login.php or another public page
  -> app/bootstrap.php
  -> app/config.php
  -> app/db.php
  -> app/auth.php
  -> app/helpers.php
  -> Database
  -> HTML response returned to browser
```

### `index.php`

This is the opening page. It loads the shared PHP bootstrap and displays a welcome/splash screen with Login and Register buttons.

### `app/bootstrap.php`

This file starts the PHP session and loads the project's shared PHP files:

- `config.php`: settings
- `db.php`: database connection
- `helpers.php`: reusable functions
- `auth.php`: login and permission functions

It also checks whether required database tables exist.

### PHP sessions

A session remembers who is logged in.

When login succeeds, PHP stores the user in:

```php
$_SESSION['user']
```

Later pages use `isLoggedIn()` and `requireLogin()` to check that session.

## 5. Database Configuration

Database settings are in `app/config.php`:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'school_hr_payroll_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

These mean:

- The database server is local.
- The database name is `school_hr_payroll_db`.
- XAMPP uses the `root` user.
- The default XAMPP MySQL password is empty.

If the database does not exist, `ensureDatabaseExists()` in `app/db.php` creates it. PDO is used so database values can be sent separately from SQL text. This helps prevent SQL injection.

## 6. Main Database Tables

The database is divided into related areas.

### Users and security

- `users`: Accounts, password hashes, names and roles
- `api_tokens`: Mobile login tokens
- `password_resets`: Password reset links

### Staff management

- `departments`: School departments
- `job_grades`: Salary grade ranges
- `positions`: Jobs within departments
- `staff`: Employee records
- `employment_contracts`: Staff employment agreements

### Recruitment

- `vacancies`: Open job positions
- `job_applications`: Applicants and interview status

### Pay management

- `allowance_types`: Types of allowances
- `staff_allowances`: Allowances assigned to employees
- `deduction_types`: Types of deductions
- `staff_deductions`: Deductions assigned to employees
- `loans`: Staff loans and salary advances
- `payroll_periods`: Monthly or period payroll information
- `payslips`: Employee payroll results
- `payslip_details`: Individual allowance and deduction details
- `statutory_returns`: Tax or statutory return totals

### Leave management

- `leave_entitlements`: Days allowed for each employee
- `leave_applications`: Requests and approval status

### Important relationships

Examples:

- A staff member belongs to a department.
- A staff member holds a position.
- A position belongs to a department.
- A vacancy belongs to a position or school unit.
- A loan belongs to a staff member.
- A payslip belongs to a payroll period and a staff member.
- A payslip detail belongs to a payslip.

A foreign key is used to connect related records. This prevents or limits invalid relationships and keeps historical data organized.

## 7. Authentication

### Web login

`public/login.php` sends the entered username or email and password to `verifyUser()` in `app/auth.php`.

The login process is:

```text
Enter credentials
  -> getUserByIdentifier() finds the user
  -> password_verify() checks the password hash
  -> Update last_login
  -> Store user in $_SESSION['user']
  -> Redirect to dashboard.php
```

Password hashes are stored in `password_hash` format, not as plain text. PHP's `password_verify()` compares the entered password with the saved hash.

The demo administrator account can work even if no database user row exists:

- Username: `admin`
- Password: `admin123`

In normal use, this demo fallback should be replaced or disabled because it is not suitable for a production system.

### Registration

`registerUser()` in `app/auth.php`:

- Checks required fields
- Validates username format
- Validates email format
- Requires a password of at least eight characters
- Confirms matching passwords
- Checks for duplicate username or email
- Stores a hashed password
- Prevents self-registration as Administrator

### Password reset

The reset process uses a random token:

1. User enters username or email.
2. A random 32-byte token is generated.
3. The token is stored in `password_resets` with a one-hour expiry.
4. The token is replaced and marked used after password reset.
5. The new password is hashed and stored.

## 8. Role-Based Access Control

Permissions are defined in `getRolePermissions()` in `app/auth.php`.

| Role | Access |
|---|---|
| Administrator | Manage staff, departments, payroll, leave and vacancies; view reports |
| Human Resource Officer | Manage staff, departments, leave and vacancies; view reports |
| Head Teacher | Manage staff, leave and vacancies; view reports |
| Bursar | Manage payroll; view reports |
| Auditor | View-only access to staff, departments, payroll, leave, vacancies and reports |

The functions mean:

- `manage`: the role can view and change records.
- `view`: the role can only view records.
- `requirePermission()`: blocks access and displays a 403 response when the role is not allowed.
- `hasPermission()`: checks whether a module is available in the current user's dashboard.

The sidebar uses `hasPermission()` so users do not see links for modules they cannot open.

## 9. Dashboard

`public/dashboard.php` first requires login. It reads the role from `$_SESSION['user']` and selects a role-specific title and description.

`getDashboardStats()` in `app/helpers.php` returns:

- Number of staff
- Number of departments
- Active contracts
- Monthly payroll total
- Leave requests
- Open vacancies

If the database is unavailable, fallback demo values are shown.

The dashboard also uses `hasPermission()` to display only the work areas allowed for the current role.

## 10. CRUD Operations

CRUD means:

- Create: add a record
- Read: display records
- Update: change an existing record
- Delete: remove or deactivate a record

This project commonly uses soft removal instead of deleting history. For example, `removeStaffMember()` changes a staff member's status to `Exited` instead of permanently deleting the staff row.

Prepared statements are used when inserting or updating data:

```php
$stmt = $pdo->prepare('INSERT INTO departments
    (department_name, cost_centre, created_at, updated_at)
    VALUES (:department_name, :cost_centre, NOW(), NOW())');

$stmt->execute([
    'department_name' => $departmentName,
    'cost_centre' => $costCentre,
]);
```

The name beginning with `:` is a named placeholder. The actual values are added safely by `execute()`.

## 11. Main PHP Pages

| Page | Purpose |
|---|---|
| `login.php` | Account login |
| `register.php` | Account registration |
| `forgot-password.php` | Start password reset |
| `reset-password.php` | Set a new password |
| `dashboard.php` | Role-based summary |
| `staff.php` | Staff directory |
| `departments.php` | Department records |
| `leave.php` | Leave requests |
| `payroll.php` | Payroll records |
| `vacancies.php` | Recruitment positions |
| `reports.php` | Operational reports |
| `logout.php` | Ends the PHP session |

Shared layout is provided by:

- `app/includes/header.php`
- `app/includes/sidebar.php`
- `app/includes/footer.php`

## 12. API for the Mobile App

The mobile API is `public/api/index.php`.

It returns JSON instead of HTML. JSON is a text format that JavaScript can easily read.

Base API address:

```text
http://<computer-ip>/SHRPMS/public/api/index.php
```

Example:

```text
http://192.168.1.25/SHRPMS/public/api/index.php?action=login
```

Do not use `localhost` on a mobile phone. `localhost` means the phone itself, not the computer running XAMPP.

### Login endpoint

```text
POST ?action=login
```

The mobile app sends:

```json
{
  "identifier": "admin",
  "password": "admin123"
}
```

The API verifies the user and creates a random token. It stores only a SHA-256 hash of the token and a 30-day expiry date in `api_tokens`. The original token is sent to the mobile app.

A successful result includes:

```json
{
  "token": "random-token",
  "expiresAt": "expiry-date",
  "user": {
    "id": 1,
    "username": "admin",
    "fullName": "System Administrator",
    "role": "Administrator"
  }
}
```

### Dashboard endpoint

```text
GET ?action=dashboard
Authorization: Bearer <token>
```

The API:

1. Reads the bearer token.
2. Hashes it.
3. Searches `api_tokens` for the matching hash.
4. Checks expiry.
5. Checks that the user is active.
6. Returns role-specific statistics and modules.

### Logout endpoint

```text
DELETE ?action=logout
Authorization: Bearer <token>
```

The API deletes the matching token record.

## 13. Mobile Application

The mobile app begins in `mobile/App.tsx`.

### Mobile technologies

- React: builds interface components
- React Native: provides mobile controls and layout
- Expo: simplifies development and native APIs
- Expo SecureStore: securely stores the server address and login token
- Expo Constants: reads Expo host/configuration information
- `fetch()`: sends HTTP requests to PHP

### Mobile login flow

```text
Enter server address, username and password
  -> POST login request to PHP API
  -> API verifies account
  -> Save server address and token in SecureStore
  -> GET dashboard request using bearer token
  -> Display metrics and work areas
```

### Session restoration

On app startup, `useEffect()` reads:

- `hrpms_server_url`
- `hrpms_mobile_token`

If a token exists, the app requests the dashboard again. This restores the session without asking the user to log in again.

### Mobile sign-out

Sign-out sends a logout request to the API and removes the saved token locally. If the server cannot be reached, the app still clears local credentials.

### Expo configuration

`mobile/app.json` contains app name, version, orientation, Android package name and plugins.

`mobile/package.json` contains npm scripts and dependencies.

Important npm scripts:

```text
npm start          Start Expo on the local network
npm run start:tunnel Start through an Expo tunnel
npm run android    Open Android target
npm run ios        Open iOS target
npm run typecheck  Check TypeScript
```

## 14. Frontend Styling and JavaScript

`public/assets/css/style.css` contains the layout and visual style for the web application.

`public/assets/js/app.js` performs two simple browser actions:

1. Adds warning styles to status values such as `Processing`, `On Leave`, or `Applied`.
2. Shows or hides password text when the Show/Hide button is clicked.

This JavaScript runs after the page has loaded because it listens for `DOMContentLoaded`.

## 15. Setup on Windows with XAMPP

### Web application setup

1. Install XAMPP.
2. Start Apache and MySQL.
3. Place the project in `C:\xampp\htdocs\SHRPMS`.
4. Open phpMyAdmin.
5. Import `database/schema.sql` or open `http://localhost/SHRPMS`.
6. Confirm database credentials in `app/config.php`.
7. Open:

```text
http://localhost/SHRPMS/public/login.php
```

### Mobile application setup

1. Install Node.js.
2. Open a terminal in `mobile`.
3. Install dependencies:

```powershell
npm install
```

4. Start Expo:

```powershell
npm start
```

5. Scan the QR code with Expo Go.
6. Enter the computer's LAN IPv4 address in the server field.

Example:

```text
http://192.168.1.25/SHRPMS
```

The app automatically adds `/public/api/index.php`.

Find the computer address with:

```powershell
ipconfig
```

## 16. HTTP Status Codes

| Code | Meaning |
|---|---|
| 200 | Request succeeded |
| 401 | Not authenticated or token invalid |
| 403 | Authenticated but not allowed |
| 404 | Endpoint does not exist |
| 500 | Server-side error |

## 17. Security Summary

The project includes several useful security patterns:

- Password hashing with `password_hash()`
- Password verification with `password_verify()`
- PDO named parameters
- Role checks before page access
- SHA-256 hashed mobile tokens
- Mobile token expiry
- Session-based web authentication
- HTTP bearer authentication for the mobile API
- SecureStore for mobile credential storage

Security improvements for a real production deployment include:

- Use HTTPS
- Remove the demo administrator fallback
- Store secrets outside source code
- Enable CSRF protection on web forms
- Add rate limiting to login attempts
- Add CORS rules if the API is accessed across domains
- Add server-side input validation to every endpoint
- Avoid exposing detailed database errors
- Back up the database regularly

## 18. Common Errors

### Database connection failed

Check:

- MySQL is running in XAMPP
- Database name is correct
- `DB_USER` and `DB_PASS` are correct
- `pdo_mysql` is enabled

### Page redirects to login

The PHP session is missing or expired, or `$_SESSION['user']` was not set by login.

### Access denied

The current role does not have permission for that module.

### API returns session expired

The mobile token is expired, removed, or not sent as a bearer token.

### Mobile cannot reach XAMPP

Check:

- Both devices are on the same Wi-Fi
- Apache is running
- Windows Firewall allows TCP port 80
- The address uses the computer's LAN IP instead of `localhost`
- Apache is not blocked by an organization-managed firewall policy

### Expo code uses SDK packages from different versions

Expo packages should match one SDK. Use Expo's dependency alignment command:

```powershell
npx expo install --fix
```

Then start with:

```powershell
npm start
```

Do not mix package versions manually unless you understand the Expo SDK compatibility rules.

## 19. Presentation Flow

A short project explanation could be:

> HRPMS is a web and mobile school management system for staff, departments, recruitment, leave and payroll. PHP and MySQL form the backend, while HTML, CSS and JavaScript create the web interface. React Native and Expo provide the mobile interface. Users sign in through role-based authentication. Administrators, HR officers, head teachers, bursars and auditors receive different permissions. The mobile app uses a PHP API with bearer tokens. Staff records, leave, payroll and vacancies are stored in related MySQL tables.

## 20. Likely Interview Questions

### What does HRPMS do?

It manages human resource and payroll operations for schools, including staff records, departments, leave, recruitment and payroll.

### What is the difference between the web app and mobile app?

The web app uses PHP to produce HTML pages. The mobile app uses React Native and calls a PHP JSON API.

### How does login work?

The entered identifier is used to find a user. The entered password is checked against a hashed password using `password_verify()`. On success, the web app stores user information in a PHP session.

### How are passwords protected?

They are stored as hashes produced by `password_hash()`. Plain-text passwords are not stored.

### What is PDO?

PDO is PHP's database access interface. It supports prepared statements and can use secure placeholders.

### What is SQL injection?

SQL injection occurs when an attacker inserts SQL commands through input fields. Prepared statements prevent this by separating SQL text from user values.

### What is a session?

A session stores server-side login information between browser requests. This project saves the logged-in user in `$_SESSION['user']`.

### What is role-based access control?

It gives each role permission to access certain modules and actions. For example, a Bursar can manage payroll, but an Auditor has read-only access.

### What is a bearer token?

A bearer token is a secret value sent with an API request. It proves that the mobile client has an authenticated session.

### Why does the API store a hashed token?

If the database is copied or breached, attackers cannot recover the original mobile bearer token from the stored hash.

### What is SecureStore?

Expo SecureStore stores small sensitive values on the mobile device. This project uses it for the saved server address and API token.

### What is the difference between `GET`, `POST`, and `DELETE`?

- `GET` reads data
- `POST` creates or submits data
- `DELETE` removes or invalidates data

### What is JSON?

JSON is a lightweight data format used to exchange information. The API converts PHP arrays to JSON before returning a response.

### What is a prepared statement?

A prepared statement sends SQL structure separately from input values. It prevents SQL injection and improves readability.

### What is a foreign key?

A foreign key is a database column that references a primary key in another table. It creates a relationship between records.

### What is soft delete?

Soft delete marks a record as inactive or exited instead of physically deleting it. This project uses this method for staff to preserve historical records.

### What is `fetch()` in React Native?

`fetch()` sends an HTTP request to a server and receives a response. The mobile app uses it to log in, load dashboards and sign out.

### What does `useEffect()` do?

`useEffect()` runs code after the React component renders. The mobile app uses it to restore a saved session.

### What does `useState()` do?

`useState()` creates state values that React displays and updates. Examples include username, password, loading status and dashboard data.

### What is the Expo QR code for?

The QR code contains the URL for the local Expo development server. Expo Go scans it and downloads the JavaScript bundle so the app can run on a phone.

### What is a fallback value in `getDashboardStats()`?

It is a demo value used when the database cannot provide the real metric. It keeps the dashboard visible when tables or the database are unavailable.

### How would you improve this project for production?

Possible improvements include HTTPS, stronger validation, CSRF protection, login rate limiting, password reset email delivery, complete mobile CRUD endpoints, database migrations, automated tests, backup procedures and deployment configuration.

## 21. Useful Commands

### Web project

```text
Start Apache and MySQL from XAMPP.
Open http://localhost/SHRPMS
```

### Mobile project

```powershell
cd c:\xampp\htdocs\SHRPMS\mobile
npm install
npm start
npm run typecheck
```

### Expo LAN mode

```powershell
npm start
```

### Expo tunnel mode

```powershell
npm run start:tunnel
```

## 22. Simple System Diagram

```text
+------------------+       +-------------------+       +----------------+
| Web Browser      | ----> | PHP web pages     | ----> |                |
| HTML/CSS/JS      |       | app + public      |       |                |
+------------------+       +-------------------+       |                |
                                                    | MySQL database |
+------------------+       +-------------------+       |                |
| Phone/Expo Go    | ----> | PHP JSON API      | ----> |                |
| React Native     |       | public/api        |       +----------------+
+------------------+       +-------------------+
```

## 23. Final Summary

HRPMS is a role-based school human resource and payroll system. PHP handles server logic and web pages, MySQL stores system data, and the Expo mobile application provides remote access through a JSON API.

The most important beginner concepts in this project are:

- PHP sessions
- Password hashing
- MySQL relationships
- PDO prepared statements
- Role permissions
- Mobile bearer tokens
- React state
- API request and response flow
