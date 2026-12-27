<?php
require __DIR__ . '/db.php';

$stmt = db()->query("
    SELECT e.id, e.full_name, e.hire_date, e.fire_date, e.salary_percent,
           s.name AS specialization
    FROM employees e
    LEFT JOIN specializations s ON s.id = e.specialization_id
    ORDER BY e.full_name ASC
");
$doctors = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Врачи клиники</title>
    <style>
        body { font-family: sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .btn { display: inline-block; padding: 5px 10px; background: #007bff; color: #fff; text-decoration: none; border-radius: 3px; border: none; cursor: pointer; font-size: 14px; }
        .btn-danger { background: #dc3545; }
        .btn-secondary { background: #6c757d; }
    </style>
</head>
<body>
    <h1>Список врачей клиники</h1>
    <table>
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Специализация</th>
                <th>Дата приёма</th>
                <th>Дата увольнения</th>
                <th>Процент зарплаты</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($doctors as $doc): ?>
            <tr>
                <td><?= h($doc['full_name']) ?></td>
                <td><?= h($doc['specialization']) ?></td>
                <td><?= h($doc['hire_date']) ?></td>
                <td><?= h($doc['fire_date']) ?></td>
                <td><?= h((string)$doc['salary_percent']) ?>%</td>
                <td>
                    <a class="btn" href="doctor_form.php?id=<?= (int)$doc['id'] ?>">Редактировать</a>
                    <a class="btn btn-danger" href="doctor_delete.php?id=<?= (int)$doc['id'] ?>">Удалить</a>
                    <a class="btn btn-secondary" href="schedule.php?doctor_id=<?= (int)$doc['id'] ?>">График</a>
                    <a class="btn btn-secondary" href="services.php?doctor_id=<?= (int)$doc['id'] ?>">Оказанные услуги</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a class="btn" href="doctor_form.php">Добавить</a></p>
</body>
</html>
