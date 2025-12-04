<?php
require_once __DIR__ . '/config.php';

$users = [
    'bobadmin' => 'password',
    'leadmaint' => 'password',
    'charlietech' => 'password',
    'davidtech' => 'password',
    'evetech' => 'password'
];

foreach ($users as $username => $plaintext) {
    $hash = password_hash($plaintext, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->execute([$hash, $username]);
}

echo "✅ Passwords updated!";
