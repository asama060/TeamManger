<?php
// Database connection (SQLite file next to this script).
// To use MySQL instead, change the DSN, e.g.:
//   new PDO('mysql:host=localhost;dbname=team_manager;charset=utf8mb4', 'user', 'pass');

function db(): PDO
{
    static $pdo = null;
    if ($pdo) {
        return $pdo;
    }

    $pdo = new PDO('sqlite:' . __DIR__ . '/team_manager.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    $pdo->exec('CREATE TABLE IF NOT EXISTS teams (
        id          INTEGER PRIMARY KEY AUTOINCREMENT,
        name        TEXT NOT NULL UNIQUE,
        date_joined TEXT NOT NULL
    )');
    $pdo->exec("CREATE TABLE IF NOT EXISTS people (
        id            INTEGER PRIMARY KEY AUTOINCREMENT,
        name          TEXT NOT NULL,
        role          TEXT NOT NULL CHECK (role IN ('Player', 'Member')),
        jersey_number INTEGER,
        team_id       INTEGER NOT NULL REFERENCES teams(id) ON DELETE CASCADE
    )");

    // Sample data on first run
    if ((int) $pdo->query('SELECT COUNT(*) FROM teams')->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO teams (name, date_joined) VALUES
            ('Red Hawks', '2024-03-15'),
            ('Blue Sharks', '2025-01-20')");
        $pdo->exec("INSERT INTO people (name, role, jersey_number, team_id) VALUES
            ('Alex Kim', 'Player', 10, 1),
            ('Sam Patel', 'Player', 1, 1),
            ('Jordan Lee', 'Member', NULL, 1),
            ('Riley Brown', 'Player', 7, 2)");
    }

    return $pdo;
}

// Escape output for HTML
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Show a stored Y-m-d date as e.g. "15 Mar 2024"
function show_date(string $date): string
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d ? $d->format('j M Y') : e($date);
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}
