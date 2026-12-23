<?php
require_once __DIR__ . '/db.php';

$stmt = $pdo->query("SELECT * FROM masters ORDER BY last_name ASC");
$masters = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>СТО - Мастера</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .actions a { margin-right: 10px; }
    </style>
</head>
<body>
    <h1>Список мастеров СТО</h1>

    <table>
        <thead>
            <tr>
                <th>Фамилия</th>
                <th>Имя</th>
                <th>Специализация</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($masters as $master): ?>
                <tr>
                    <td><?php print htmlspecialchars($master['last_name']); ?></td>
                    <td><?php print htmlspecialchars($master['first_name']); ?></td>
                    <td><?php print htmlspecialchars($master['specialization']); ?></td>
                    <td class="actions">
                        <a href="master_form.php?id=<?php print $master['id']; ?>">Редактировать</a>
                        <a href="delete.php?type=master&id=<?php print $master['id']; ?>" onclick="return confirm('Удалить мастера?')">Удалить</a>
                        <a href="schedule.php?master_id=<?php print $master['id']; ?>">График</a>
                        <a href="services.php?master_id=<?php print $master['id']; ?>">Выполненные работы</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p style="margin-top: 20px;">
        <a href="master_form.php">Добавить мастера</a>
    </p>
</body>
</html>