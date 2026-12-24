<?php
$dbPath = __DIR__ . '/../data/database.sqlite';
$dsn = 'sqlite:' . $dbPath;

try {
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS masters (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            last_name TEXT NOT NULL,
            first_name TEXT NOT NULL,
            specialization TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS schedules (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            master_id INTEGER NOT NULL,
            work_day TEXT NOT NULL,
            hours TEXT NOT NULL,
            FOREIGN KEY(master_id) REFERENCES masters(id) ON DELETE CASCADE
        );
        CREATE TABLE IF NOT EXISTS services (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            master_id INTEGER NOT NULL,
            service_name TEXT NOT NULL,
            service_date TEXT NOT NULL,
            cost REAL NOT NULL,
            FOREIGN KEY(master_id) REFERENCES masters(id) ON DELETE CASCADE
        );
    ");

    $count = $pdo->query("SELECT COUNT(*) FROM masters")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("
            INSERT INTO masters (last_name, first_name, specialization) VALUES 
            ('Иванов', 'Иван', 'Двигатели'),
            ('Петров', 'Петр', 'Электрика'),
            ('Сидоров', 'Сидор', 'Ходовая часть');
        ");
    }
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}