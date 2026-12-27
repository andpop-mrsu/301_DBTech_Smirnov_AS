<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $pdo->prepare("DELETE FROM work_schedules WHERE doctor_id = :id")->execute([':id' => $id]);
        $pdo->prepare("DELETE FROM appointments WHERE doctor_id = :id")->execute([':id' => $id]);
        $pdo->prepare("DELETE FROM employees WHERE id = :id")->execute([':id' => $id]);
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
    header('Location: index.php');
    exit;
}

$stmt = db()->prepare("SELECT full_name FROM employees WHERE id = :id");
$stmt->execute([':id' => $id]);
$doctor = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить врача</title>
</head>
<body>
    <h1>Удаление врача</h1>
    <?php if ($doctor): ?>
        <p>Вы уверены, что хотите удалить врача <strong><?= h($doctor['full_name']) ?></strong>?</p>
        <form method="post">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button type="submit">Удалить</button>
            <a href="index.php">Отмена</a>
        </form>
    <?php else: ?>
        <p>Врач не найден.</p>
        <a href="index.php">Назад</a>
    <?php endif; ?>
</body>
</html>
