<?php
require_once __DIR__ . '/../../app/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function readJsonBody(): array
{
    $data = json_decode(file_get_contents('php://input'), true);
    return is_array($data) ? $data : [];
}

function getBearerToken(): string
{
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $authorization = $headers['Authorization'] ?? $headers['authorization'] ?? $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    return preg_match('/^Bearer\s+(.+)$/i', (string) $authorization, $matches) ? trim($matches[1]) : '';
}

function getApiUser(): ?array
{
    $token = getBearerToken();
    if ($token === '') {
        return null;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'SELECT u.user_id, u.username, u.full_name, u.role, u.email
         FROM api_tokens t
         INNER JOIN users u ON u.user_id = t.user_id
         WHERE t.token_hash = :token_hash AND t.expires_at > NOW() AND u.is_active = 1
         LIMIT 1'
    );
    $stmt->execute(['token_hash' => hash('sha256', $token)]);
    $user = $stmt->fetch();

    return $user ?: null;
}

try {
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    $action = (string) ($_GET['action'] ?? 'dashboard');
    $pdo = getDbConnection();

    if ($method === 'POST' && $action === 'login') {
        $input = readJsonBody();
        $identifier = trim((string) ($input['identifier'] ?? ''));
        $password = (string) ($input['password'] ?? '');
        $user = verifyUser($identifier, $password);

        if (!$user) {
            respond(401, ['error' => 'Invalid username/email or password.']);
        }

        $activeCheck = $pdo->prepare('SELECT is_active FROM users WHERE user_id = :user_id LIMIT 1');
        $activeCheck->execute(['user_id' => $user['user_id']]);
        if (!(bool) $activeCheck->fetchColumn()) {
            respond(403, ['error' => 'This account is inactive. Contact your system administrator.']);
        }

        $token = bin2hex(random_bytes(32));
        $expiresAt = (new DateTimeImmutable('+30 days'))->format('Y-m-d H:i:s');
        $pdo->prepare('INSERT INTO api_tokens (user_id, token_hash, expires_at, created_at) VALUES (:user_id, :token_hash, :expires_at, NOW())')->execute([
            'user_id' => $user['user_id'],
            'token_hash' => hash('sha256', $token),
            'expires_at' => $expiresAt,
        ]);

        respond(200, [
            'token' => $token,
            'expiresAt' => $expiresAt,
            'user' => [
                'id' => (int) $user['user_id'],
                'username' => $user['username'],
                'fullName' => $user['full_name'],
                'role' => $user['role'],
            ],
        ]);
    }

    $user = getApiUser();
    if (!$user) {
        respond(401, ['error' => 'Your session has expired. Sign in again.']);
    }

    if ($method === 'DELETE' && $action === 'logout') {
        $pdo->prepare('DELETE FROM api_tokens WHERE token_hash = :token_hash')->execute([
            'token_hash' => hash('sha256', getBearerToken()),
        ]);
        respond(200, ['success' => true]);
    }

    if ($method !== 'GET' || $action !== 'dashboard') {
        respond(404, ['error' => 'API endpoint not found.']);
    }

    $permissions = getRolePermissions()[$user['role']] ?? [];
    $modules = [];
    foreach ($permissions as $module => $access) {
        $modules[] = ['key' => $module, 'access' => $access];
    }

    $allStats = getDashboardStats();
    $roleMetrics = [
        'Administrator' => ['staff', 'departments', 'leave_requests', 'vacancies', 'monthly_payroll'],
        'Human Resource Officer' => ['staff', 'departments', 'leave_requests', 'vacancies'],
        'Head Teacher' => ['staff', 'leave_requests', 'vacancies'],
        'Bursar' => ['staff', 'monthly_payroll'],
        'Auditor' => ['staff', 'departments', 'leave_requests', 'vacancies', 'monthly_payroll'],
    ];
    $stats = array_intersect_key($allStats, array_flip($roleMetrics[$user['role']] ?? []));
    respond(200, [
        'user' => [
            'id' => (int) $user['user_id'],
            'username' => $user['username'],
            'fullName' => $user['full_name'],
            'role' => $user['role'],
        ],
        'currency' => 'UGX',
        'stats' => $stats,
        'modules' => $modules,
    ]);
} catch (Throwable $e) {
    error_log('Mobile API request failed: ' . $e->getMessage());
    respond(500, ['error' => 'The server could not complete this request.']);
}
