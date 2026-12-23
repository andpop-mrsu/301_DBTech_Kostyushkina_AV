<?php
require_once __DIR__ . '/db.php';

$id = $_GET['id'] ?? null;
$master = [
    'last_name' => '',
    'first_name' => '',
    'specialization' => ''
];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM masters WHERE id = ?");
    $stmt->execute([$id]);
    $master = $stmt->fetch();
    if (!$master) {
        die("Мастер не найден");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $last_name = $_POST['last_name'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $specialization = $_POST['specialization'] ?? '';

    if ($id) {
        $stmt = $pdo->prepare("UPDATE masters SET last_name = ?, first_name = ?, specialization = ? WHERE id = ?");
        $stmt->execute([$last_name, $first_name, $specialization, $id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO masters (last_name, first_name, specialization) VALUES (?, ?, ?)");
        $stmt->execute([$last_name, $first_name, $specialization]);
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php print $id ? 'Редактировать мастера' : 'Добавить мастера'; ?></title>
</head>
<body>
    <h1><?php print $id ? 'Редактирование мастера' : 'Добавление нового мастера'; ?></h1>
    <form method="post">
        <p>
            <label>Фамилия:<br>
            <input type="text" name="last_name" value="<?php print htmlspecialchars($master['last_name']); ?>" required></label>
        </p>
        <p>
            <label>Имя:<br>
            <input type="text" name="first_name" value="<?php print htmlspecialchars($master['first_name']); ?>" required></label>
        </p>
        <p>
            <label>Специализация:<br>
            <input type="text" name="specialization" value="<?php print htmlspecialchars($master['specialization']); ?>" required></label>
        </p>
        <button type="submit">Сохранить</button>
        <a href="index.php">Отмена</a>
    </form>
</body>
</html>