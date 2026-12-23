<?php
require_once __DIR__ . '/db.php';

$master_id = $_GET['master_id'] ?? null;
if (!$master_id) {
    die("Не указан мастер");
}

$stmt = $pdo->prepare("SELECT * FROM masters WHERE id = ?");
$stmt->execute([$master_id]);
$master = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $work_day = $_POST['work_day'] ?? '';
    $hours = $_POST['hours'] ?? '';
    if ($work_day && $hours) {
        $stmt = $pdo->prepare("INSERT INTO schedules (master_id, work_day, hours) VALUES (?, ?, ?)");
        $stmt->execute([$master_id, $work_day, $hours]);
    }
    header("Location: schedule.php?master_id=" . $master_id);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM schedules WHERE master_id = ? ORDER BY id DESC");
$stmt->execute([$master_id]);
$schedules = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График работы - <?php print htmlspecialchars($master['last_name']); ?></title>
</head>
<body>
    <h1>График работы: <?php print htmlspecialchars($master['last_name'] . ' ' . $master['first_name']); ?></h1>
    <p><a href="index.php">← Назад к списку мастеров</a></p>

    <h2>Добавить смену</h2>
    <form method="post">
        <input type="text" name="work_day" placeholder="День (например, Пн)" required>
        <input type="text" name="hours" placeholder="Часы (например, 09:00-18:00)" required>
        <button type="submit" name="add">Добавить</button>
    </form>

    <h2>Список смен</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>День</th>
            <th>Часы</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($schedules as $s): ?>
            <tr>
                <td><?php print htmlspecialchars($s['work_day']); ?></td>
                <td><?php print htmlspecialchars($s['hours']); ?></td>
                <td>
                    <a href="delete.php?type=schedule&id=<?php print $s['id']; ?>&master_id=<?php print $master_id; ?>" onclick="return confirm('Удалить?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>