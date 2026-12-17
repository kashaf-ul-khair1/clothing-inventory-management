<?php
declare(strict_types=1);

/*
 * Creates the first (or additional) administrator.
 * This script runs ONLY from the command line, never from the browser.
 *
 * Usage:
 *   php create_admin.php "Admin Name" admin@example.com "StrongPassword123"
 *
 * Password rules: at least 10 characters.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be run from the command line.');
}

require __DIR__ . '/db.php';

if ($argc !== 4) {
    fwrite(STDERR, "Usage: php create_admin.php \"Name\" email password\n");
    exit(1);
}

[, $name, $email, $password] = $argv;
$name  = trim($name);
$email = strtolower(trim($email));

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Error: provide a name and a valid email address.\n");
    exit(1);
}
if (strlen($password) < 10) {
    fwrite(STDERR, "Error: password must be at least 10 characters.\n");
    exit(1);
}

try {
    $pdo = get_pdo();
    $stmt = $pdo->prepare('INSERT INTO admins (name, email, password) VALUES (:name, :email, :password)');
    $stmt->execute([
        ':name'     => $name,
        ':email'    => $email,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
    ]);
    echo "Administrator created: {$email}\n";
} catch (PDOException $e) {
    if (is_duplicate_key($e)) {
        fwrite(STDERR, "Error: an administrator with this email already exists.\n");
    } else {
        fwrite(STDERR, "Database error. Check your db.php settings or environment variables.\n");
        error_log($e->getMessage());
    }
    exit(1);
}
