<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);
$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : (int)($_POST['doctor_id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $stmt = db()->prepare("DELETE FROM work_schedules WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: schedule.php?doctor_id=' . $doctorId);
    exit;
}

$stmt = db()->prepare("SELECT * FROM work_schedules WHERE id = :id");
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();
if ($row) {
    $doctorId = (int)$row['doctor_id'];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить запись графика</title>
</head>
<body>
    <h1>Удаление записи графика</h1>
    <?php if ($row): ?>
        <p>Удалить запись на <?= h($row['work_date']) ?> (<?= h($row['start_time']) ?>–<?= h($row['end_time']) ?>)?</p>
        <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <input type="hidden" name="doctor_id" value="<?= $doctorId ?>">
            <button type="submit">Удалить</button>
            <a href="schedule.php?doctor_id=<?= $doctorId ?>">Отмена</a>
        </form>
    <?php else: ?>
        <p>Запись не найдена.</p>
        <a href="index.php">Назад</a>
    <?php endif; ?>
</body>
</html>
