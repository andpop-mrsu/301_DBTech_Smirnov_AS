<?php
require __DIR__ . '/db.php';

$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : 0;

$stmt = db()->prepare("SELECT e.full_name, s.name AS specialization FROM employees e LEFT JOIN specializations s ON s.id = e.specialization_id WHERE e.id = :id");
$stmt->execute([':id' => $doctorId]);
$doctor = $stmt->fetch();

$stmt = db()->prepare("
    SELECT a.id, a.patient_name, a.patient_phone, a.appointment_time, a.status,
           s.name AS service_name, s.price AS service_price
    FROM appointments a
    LEFT JOIN services s ON s.id = a.service_id
    WHERE a.doctor_id = :doctor_id
    ORDER BY a.appointment_time DESC
");
$stmt->execute([':doctor_id' => $doctorId]);
$appointments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оказанные услуги</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
    </style>
</head>
<body>
    <h1>Оказанные услуги: <?= h($doctor['full_name'] ?? 'Не найден') ?></h1>
    <?php if ($doctor): ?>
        <p>Специализация: <?= h($doctor['specialization']) ?></p>
    <?php endif; ?>
    <table>
        <thead>
            <tr>
                <th>Дата</th>
                <th>Услуга</th>
                <th>Стоимость</th>
                <th>Пациент</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($appointments as $row): ?>
            <tr>
                <td><?= h($row['appointment_time']) ?></td>
                <td><?= h($row['service_name']) ?></td>
                <td><?= h((string)$row['service_price']) ?></td>
                <td><?= h($row['patient_name']) ?></td>
                <td><?= h($row['status']) ?></td>
                <td>
                    <a href="service_form.php?id=<?= (int)$row['id'] ?>&doctor_id=<?= $doctorId ?>">Редактировать</a>
                    <a href="service_delete.php?id=<?= (int)$row['id'] ?>&doctor_id=<?= $doctorId ?>">Удалить</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>
        <a href="service_form.php?doctor_id=<?= $doctorId ?>">Добавить</a> |
        <a href="index.php">К списку врачей</a>
    </p>
</body>
</html>
