<?php
require __DIR__ . '/app/config.php';
require __DIR__ . '/app/db.php';
require __DIR__ . '/app/auth.php';

session_start();
ensureRequiredTables();

$username = 'auth' . bin2hex(random_bytes(4));
$email = $username . '@example.com';
$password = 'StrongPass123!';

$result = registerUser([
    'full_name' => 'Test User',
    'username' => $username,
    'email' => $email,
    'password' => $password,
    'confirm_password' => $password,
    'role' => 'Bursar',
]);

echo "REGISTER_RESULT=" . json_encode($result) . PHP_EOL;

$user = getUserByIdentifier($username);
echo "LOOKUP=" . json_encode($user ? ['found' => true, 'role' => $user['role']] : ['found' => false]) . PHP_EOL;

$loginUser = verifyUser($username, $password);
echo "LOGIN_RESULT=" . json_encode($loginUser ? ['success' => true, 'role' => $loginUser['role']] : ['success' => false]) . PHP_EOL;

$emailLoginUser = verifyUser($email, $password);
echo "EMAIL_LOGIN_RESULT=" . json_encode($emailLoginUser ? ['success' => true, 'role' => $emailLoginUser['role']] : ['success' => false]) . PHP_EOL;

$pdo = getDbConnection();
$delete = $pdo->prepare('DELETE FROM users WHERE username = :username AND email = :email');
$delete->execute(['username' => $username, 'email' => $email]);
echo "TEST_ACCOUNT_CLEANED=" . json_encode($delete->rowCount() === 1) . PHP_EOL;
