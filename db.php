<?php
/**
 * Database connection.
 *
 * - If the DATABASE_URL environment variable is set (e.g. on Vercel / Render),
 *   connect to that PostgreSQL database.
 *   Format: postgres://user:password@host:port/dbname?sslmode=require
 * - Otherwise, use a local SQLite file (data/registrations.sqlite) so the
 *   project still runs with `php -S localhost:8000`.
 */

function getDatabase(): PDO
{
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    $url = getenv('DATABASE_URL') ?: getenv('POSTGRES_URL');

    if ($url) {
        $parts = parse_url($url);
        if ($parts === false || !isset($parts['host'], $parts['path'])) {
            throw new RuntimeException('DATABASE_URL is not a valid database URL.');
        }

        parse_str($parts['query'] ?? '', $query);
        $sslmode = $query['sslmode'] ?? 'require';

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
            $parts['host'],
            $parts['port'] ?? 5432,
            ltrim($parts['path'], '/'),
            $sslmode
        );

        $pdo = new PDO(
            $dsn,
            urldecode($parts['user'] ?? ''),
            urldecode($parts['pass'] ?? ''),
            $options
        );

        $pdo->exec('CREATE TABLE IF NOT EXISTS registrations (
            id            SERIAL PRIMARY KEY,
            full_name     VARCHAR(80)  NOT NULL,
            email         VARCHAR(120) NOT NULL,
            phone         CHAR(10)     NOT NULL,
            dob           DATE         NOT NULL,
            gender        VARCHAR(20)  NOT NULL,
            course        VARCHAR(100) NOT NULL,
            address       VARCHAR(300) NOT NULL,
            registered_at TIMESTAMPTZ  NOT NULL DEFAULT NOW()
        )');

        return $pdo;
    }

    $dir = __DIR__ . '/data';
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $dir . '/registrations.sqlite', null, null, $options);

    $pdo->exec('CREATE TABLE IF NOT EXISTS registrations (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        full_name     TEXT NOT NULL,
        email         TEXT NOT NULL,
        phone         TEXT NOT NULL,
        dob           TEXT NOT NULL,
        gender        TEXT NOT NULL,
        course        TEXT NOT NULL,
        address       TEXT NOT NULL,
        registered_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
    )');

    return $pdo;
}
