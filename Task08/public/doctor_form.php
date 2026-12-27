<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctor = [
    'full_name' => '',
    'specialization_id' => '',
    'hire_date' => '',
    'fire_date' => '',
    'salary_percent' => '',
];

$specs = db()->query("SELECT id, name FROM specializations ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $specId = (int)($_POST['specialization_id'] ?? 0);
    $hireDate = $_POST['hire_date'] ?? '';
    $fireDate = trim($_POST['fire_date'] ?? '');
    $salaryPercent = (float)($_POST['salary_percent'] ?? 0);

    if ($id > 0) {
        $stmt = db()->prepare("UPDATE employees
            SET full_name = :full_name, specialization_id = :spec_id,
                hire_date = :hire_date, fire_date = :fire_date, salary_percent = :salary
            WHERE id = :id");
        $stmt->execute([
            ':full_name' => $fullName,
            ':spec_id' => $specId,
            ':hire_date' => $hireDate,
            ':fire_date' => $fireDate !== '' ? $fireDate : null,
            ':salary' => $salaryPercent,
            ':id' => $id,
        ]);
    } else {
        $stmt = db()->prepare("INSERT INTO employees (full_name, specialization_id, hire_date, fire_date, salary_percent)
            VALUES (:full_name, :spec_id, :hire_date, :fire_date, :salary)");
        $stmt->execute([
            ':full_name' => $fullName,
            ':spec_id' => $specId,
            ':hire_date' => $hireDate,
            ':fire_date' => $fireDate !== '' ? $fireDate : null,
            ':salary' => $salaryPercent,
        ]);
    }
    header('Location: index.php');
    exit;
}

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM employees WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $found = $stmt->fetch();
    if ($found) {
        $doctor = $found;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $id > 0 ? 'Редактировать врача' : 'Добавить врача' ?></title>
</head>
<body>
    <h1><?= $id > 0 ? 'Редактирование данных врача' : 'Новый врач' ?></h1>
    <form method="post">
        <p>ФИО:<br><input type="text" name="full_name" value="<?= h($doctor['full_name']) ?>" required></p>
        <p>Специализация:<br>
            <select name="specialization_id" required>
                <?php foreach ($specs as $spec): ?>
                    <option value="<?= (int)$spec['id'] ?>" <?= ($doctor['specialization_id'] == $spec['id']) ? 'selected' : '' ?>>
                        <?= h($spec['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Дата приёма:<br><input type="date" name="hire_date" value="<?= h($doctor['hire_date']) ?>" required></p>
        <p>Дата увольнения:<br><input type="date" name="fire_date" value="<?= h($doctor['fire_date']) ?>"></p>
        <p>Процент зарплаты:<br><input type="number" step="0.1" min="0" max="100" name="salary_percent" value="<?= h((string)$doctor['salary_percent']) ?>" required></p>
        <button type="submit">Сохранить</button>
        <a href="index.php">Назад</a>
    </form>
</body>
</html>
