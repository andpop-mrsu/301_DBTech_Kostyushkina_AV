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
    $service_name = $_POST['service_name'] ?? '';
    $service_date = $_POST['service_date'] ?? '';
    $cost = $_POST['cost'] ?? 0;
    if ($service_name && $service_date) {
        $stmt = $pdo->prepare("INSERT INTO services (master_id, service_name, service_date, cost) VALUES (?, ?, ?, ?)");
        $stmt->execute([$master_id, $service_name, $service_date, $cost]);
    }
    header("Location: services.php?master_id=" . $master_id);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM services WHERE master_id = ? ORDER BY service_date DESC");
$stmt->execute([$master_id]);
$services = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Выполненные работы - <?php print htmlspecialchars($master['last_name']); ?></title>
</head>
<body>
    <h1>Выполненные работы: <?php print htmlspecialchars($master['last_name'] . ' ' . $master['first_name']); ?></h1>
    <p><a href="index.php">← Назад к списку мастеров</a></p>

    <h2>Добавить работу</h2>
    <form method="post">
        <input type="text" name="service_name" placeholder="Название услуги" required>
        <input type="date" name="service_date" required>
        <input type="number" step="0.01" name="cost" placeholder="Стоимость" required>
        <button type="submit" name="add">Добавить</button>
    </form>

    <h2>Список работ</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Услуга</th>
            <th>Дата</th>
            <th>Стоимость</th>
            <th>Действия</th>
        </tr>
        <?php foreach ($services as $s): ?>
            <tr>
                <td><?php print htmlspecialchars($s['service_name']); ?></td>
                <td><?php print htmlspecialchars($s['service_date']); ?></td>
                <td><?php print htmlspecialchars($s['cost']); ?> руб.</td>
                <td>
                    <a href="delete.php?type=service&id=<?php print $s['id']; ?>&master_id=<?php print $master_id; ?>" onclick="return confirm('Удалить?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>