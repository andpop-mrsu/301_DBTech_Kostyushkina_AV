<?php
require_once __DIR__ . '/db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? null;

if ($id && $type) {
    if ($type === 'master') {
        $stmt = $pdo->prepare("DELETE FROM masters WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: index.php");
        exit;
    } elseif ($type === 'schedule') {
        $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = ?");
        $stmt->execute([$id]);
        $master_id = $_GET['master_id'] ?? '';
        header("Location: schedule.php?master_id=" . $master_id);
        exit;
    } elseif ($type === 'service') {
        $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
        $stmt->execute([$id]);
        $master_id = $_GET['master_id'] ?? '';
        header("Location: services.php?master_id=" . $master_id);
        exit;
    }
}

header("Location: index.php");
exit;
?>