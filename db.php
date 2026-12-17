<?php
declare(strict_types=1);

/*
 * Database connection (PDO).
 * Credentials come from environment variables so they never live in source code.
 * On XAMPP the defaults below work out of the box.
 */

const CATEGORIES = ['Men', 'Women', 'Unisex'];
const SIZES      = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
const STATUSES   = ['active', 'inactive'];

function env_value(string $key, string $default): string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

/**
 * Returns a shared PDO connection. Throws PDOException if the database is unreachable,
 * so callers can show a meaningful error message.
 */
function get_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // DB_DRIVER=mysql (XAMPP, default) or DB_DRIVER=pgsql (Neon / PostgreSQL)
    $driver = env_value('DB_DRIVER', 'mysql');

    if ($driver === 'pgsql') {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s;sslmode=%s',
            env_value('DB_HOST', 'localhost'),
            env_value('DB_PORT', '5432'),
            env_value('DB_NAME', 'clothing_inventory'),
            env_value('DB_SSLMODE', 'require')
        );
    } else {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            env_value('DB_HOST', 'localhost'),
            env_value('DB_PORT', '3306'),
            env_value('DB_NAME', 'clothing_inventory')
        );
    }

    $pdo = new PDO(
        $dsn,
        env_value('DB_USER', 'root'),
        env_value('DB_PASS', ''),
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );

    return $pdo;
}

/** Returns "mysql" or "pgsql" so SQL that differs between engines can branch. */
function db_driver(): string
{
    return env_value('DB_DRIVER', 'mysql');
}

/** True when a PDOException is a unique-key violation (MySQL 23000, PostgreSQL 23505). */
function is_duplicate_key(PDOException $e): bool
{
    return in_array((string)$e->getCode(), ['23000', '23505'], true);
}
