<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

$stmt = db()->prepare("SELECT e.full_name, s.name AS specialization FROM employees e LEFT JOIN specializations s ON s.id = e.specialization_id WHERE e.id = :id");
$stmt->execute([':id' => $doctorId]);
$doctor = $stmt->fetch();

$stmt = db()->prepare("SELECT * FROM work_schedules WHERE doctor_id = :doctor_id ORDER BY work_date ASC, start_time ASC");
$stmt->execute([':doctor_id' => $doctorId]);
$schedules = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>График работы</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>График работы: <?= h($doctor['full_name'] ?? 'Не найден') ?></h1>
    <?php if ($doctor): ?>
        <p>Специализация: <?= h($doctor['specialization']) ?></p>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Начало</th>
                <th>Конец</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($schedules as $row): ?>
            <tr>
                <td><?= h($row['work_date']) ?></td>
                <td><?= h($row['start_time']) ?></td>
                <td><?= h($row['end_time']) ?></td>
                <td>
                    <a href="schedule_form.php?id=<?= (int)$row['id'] ?>&doctor_id=<?= $doctorId ?>">Редактировать</a>
                    <a href="schedule_delete.php?id=<?= (int)$row['id'] ?>&doctor_id=<?= $doctorId ?>">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>
        <a href="schedule_form.php?doctor_id=<?= $doctorId ?>">Добавить</a> |
        <a href="index.php">К списку врачей</a>
    </p>
</body>
</html>
