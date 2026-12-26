
<?php
require_once __DIR__ . '/connect.php';

$username = 'punja';
$password = '123456';

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare(
    'INSERT INTO users (username, password) VALUES (?, ?)'
);

$stmt->execute([$username, $hashedPassword]);

echo "User created successfully!";
