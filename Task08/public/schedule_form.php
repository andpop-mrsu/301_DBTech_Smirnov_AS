<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : (int)($_POST['doctor_id'] ?? 0);
$row = ['work_date' => '', 'start_time' => '', 'end_time' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $workDate = $_POST['work_date'] ?? '';
    $startTime = $_POST['start_time'] ?? '';
    $endTime = $_POST['end_time'] ?? '';

    if ($id > 0) {
        $stmt = db()->prepare("UPDATE work_schedules SET work_date = :work_date, start_time = :start_time, end_time = :end_time WHERE id = :id");
        $stmt->execute([':work_date' => $workDate, ':start_time' => $startTime, ':end_time' => $endTime, ':id' => $id]);
    } else {
        $stmt = db()->prepare("INSERT INTO work_schedules (doctor_id, work_date, start_time, end_time) VALUES (:doctor_id, :work_date, :start_time, :end_time)");
        $stmt->execute([':doctor_id' => $doctorId, ':work_date' => $workDate, ':start_time' => $startTime, ':end_time' => $endTime]);
    }
    header('Location: schedule.php?doctor_id=' . $doctorId);
    exit;
}

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM work_schedules WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();
    if ($found) {
        $row = $found;
        $doctorId = (int)$found['doctor_id'];
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? 'Редактировать график' : 'Добавить в график' ?></title>
</head>
<body>
    <h1><?= $id > 0 ? 'Редактирование графика' : 'Новая запись графика' ?></h1>
    <form method="post">
        <input type="hidden" name="doctor_id" value="<?= $doctorId ?>">
        <p>Дата:<br><input type="date" name="work_date" value="<?= h($row['work_date']) ?>" required></p>
        <p>Время начала:<br><input type="time" name="start_time" value="<?= h($row['start_time']) ?>" required></p>
        <p>Время окончания:<br><input type="time" name="end_time" value="<?= h($row['end_time']) ?>" required></p>
        <button type="submit">Сохранить</button>
        <a href="schedule.php?doctor_id=<?= $doctorId ?>">Назад</a>
    </form>
</body>
</html>
