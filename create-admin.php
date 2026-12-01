<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/app/db.php';

function read_cli_line(string $prompt): string
{
    fwrite(STDOUT, $prompt);
    $line = fgets(STDIN);
    return $line === false ? '' : rtrim($line, "\r\n");
}

if ($argc !== 3) {
    fwrite(STDERR, "Usage: php create-admin.php \"Your Name\" you@example.com\n");
    exit(1);
}
$name = trim($argv[1]);
$email = strtolower(trim($argv[2]));
if ($name === '' || mb_strlen($name, 'UTF-8') > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Provide a name (up to 120 characters) and a valid email address.\n");
    exit(1);
}

try {
    $pdo = db();
    if ((int) $pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) {
        fwrite(STDERR, "An admin account already exists; this script only creates the first admin.\n");
        exit(1);
    }
    $password = read_cli_line('Password (input may be visible): ');
    $confirmation = read_cli_line('Confirm password: ');
    if (strlen($password) < 12) {
        fwrite(STDERR, "Use a password with at least 12 characters.\n");
        exit(1);
    }
    if (!hash_equals($password, $confirmation)) {
        fwrite(STDERR, "The passwords did not match.\n");
        exit(1);
    }
    $statement = $pdo->prepare('INSERT INTO admins (name, email, password_hash) VALUES (:name, :email, :password_hash)');
    $statement->execute([
        'name' => $name,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    fwrite(STDOUT, "Admin account created for {$email}.\n");
} catch (PDOException $exception) {
    fwrite(STDERR, "Could not create the admin account: " . $exception->getMessage() . "\n");
    exit(1);
}
