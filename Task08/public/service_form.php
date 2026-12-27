<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$doctorId = isset($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : (int)($_POST['doctor_id'] ?? 0);

$row = [
    'patient_name' => '',
    'patient_phone' => '',
    'service_id' => '',
    'appointment_time' => '',
    'status' => 'Planned',
];

$servicesList = db()->query("SELECT id, name, price FROM services ORDER BY name")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patientName = trim($_POST['patient_name'] ?? '');
    $patientPhone = trim($_POST['patient_phone'] ?? '');
    $serviceId = (int)($_POST['service_id'] ?? 0);
    $appointmentTime = $_POST['appointment_time'] ?? '';
    $status = $_POST['status'] ?? 'Planned';

    if ($id > 0) {
        $stmt = db()->prepare("UPDATE appointments
            SET patient_name = :patient_name, patient_phone = :patient_phone,
                service_id = :service_id, appointment_time = :appointment_time, status = :status
            WHERE id = :id");
        $stmt->execute([
            ':patient_name' => $patientName,
            ':patient_phone' => $patientPhone,
            ':service_id' => $serviceId,
            ':appointment_time' => $appointmentTime,
            ':status' => $status,
            ':id' => $id,
        ]);
    } else {
        $stmt = db()->prepare("INSERT INTO appointments (patient_name, patient_phone, doctor_id, service_id, appointment_time, status)
            VALUES (:patient_name, :patient_phone, :doctor_id, :service_id, :appointment_time, :status)");
        $stmt->execute([
            ':patient_name' => $patientName,
            ':patient_phone' => $patientPhone,
            ':doctor_id' => $doctorId,
            ':service_id' => $serviceId,
            ':appointment_time' => $appointmentTime,
            ':status' => $status,
        ]);
    }
    header('Location: services.php?doctor_id=' . $doctorId);
    exit;
}

if ($id > 0) {
    $stmt = db()->prepare("SELECT * FROM appointments WHERE id = :id");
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
    <title><?= $id > 0 ? 'Редактировать услугу' : 'Добавить услугу' ?></title>
</head>
<body>
    <h1><?= $id > 0 ? 'Редактирование записи об услуге' : 'Новая запись об услуге' ?></h1>
    <form method="post">
        <input type="hidden" name="doctor_id" value="<?= $doctorId ?>">
        <p>Имя пациента:<br><input type="text" name="patient_name" value="<?= h($row['patient_name']) ?>" required></p>
        <p>Телефон пациента:<br><input type="text" name="patient_phone" value="<?= h($row['patient_phone']) ?>"></p>
        <p>Услуга:<br>
            <select name="service_id" required>
                <?php foreach ($servicesList as $srv): ?>
                    <option value="<?= (int)$srv['id'] ?>" <?= ($row['service_id'] == $srv['id']) ? 'selected' : '' ?>>
                        <?= h($srv['name']) ?> (<?= h((string)$srv['price']) ?> руб.)
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <p>Дата и время:<br><input type="datetime-local" name="appointment_time" value="<?= h(str_replace(' ', 'T', (string)$row['appointment_time'])) ?>" required></p>
        <p>Статус:<br>
            <select name="status">
                <?php foreach (['Planned', 'Completed', 'Cancelled'] as $st): ?>
                    <option value="<?= $st ?>" <?= ($row['status'] === $st) ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <button type="submit">Сохранить</button>
        <a href="services.php?doctor_id=<?= $doctorId ?>">Назад</a>
    </form>
</body>
</html>
