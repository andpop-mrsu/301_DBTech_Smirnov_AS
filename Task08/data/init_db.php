<?php
declare(strict_types=1);

$dbPath = __DIR__ . '/clinic.db';
if (file_exists($dbPath)) {
    unlink($dbPath);
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec("
CREATE TABLE specializations (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL
);

CREATE TABLE employees (
    id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    specialization_id INTEGER,
    hire_date DATE NOT NULL,
    fire_date DATE,
    salary_percent REAL CHECK(salary_percent >= 0 AND salary_percent <= 100),
    FOREIGN KEY (specialization_id) REFERENCES specializations(id)
);

CREATE TABLE service_categories (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL
);

CREATE TABLE services (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    duration_min INTEGER CHECK(duration_min > 0),
    price REAL CHECK(price >= 0),
    category_id INTEGER,
    FOREIGN KEY (category_id) REFERENCES service_categories(id)
);

CREATE TABLE work_schedules (
    id INTEGER PRIMARY KEY,
    doctor_id INTEGER NOT NULL,
    work_date DATE NOT NULL,
    start_time TEXT NOT NULL,
    end_time TEXT NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES employees(id)
);

CREATE TABLE appointments (
    id INTEGER PRIMARY KEY,
    patient_name TEXT NOT NULL,
    patient_phone TEXT,
    doctor_id INTEGER,
    service_id INTEGER,
    appointment_time DATETIME NOT NULL,
    status TEXT CHECK(status IN ('Planned', 'Completed', 'Cancelled')) DEFAULT 'Planned',
    FOREIGN KEY (doctor_id) REFERENCES employees(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);
");

$stmt = $pdo->prepare('INSERT INTO specializations (id, name) VALUES (:id, :name)');
foreach ([[1, 'терапевт'], [2, 'хирург'], [3, 'ортодонт']] as $row) {
    $stmt->execute([':id' => $row[0], ':name' => $row[1]]);
}

$stmt = $pdo->prepare('INSERT INTO employees (id, full_name, specialization_id, hire_date, fire_date, salary_percent)
                       VALUES (:id, :full_name, :specialization_id, :hire_date, :fire_date, :salary_percent)');
$employees = [
    [1, 'Иванов Иван Иванович', 1, '2020-01-15', null, 30.0],
    [2, 'Петров Петр Петрович', 2, '2019-05-20', '2023-12-31', 40.0],
    [3, 'Сидорова Анна Сергеевна', 3, '2021-09-01', null, 25.0],
];
foreach ($employees as $row) {
    $stmt->execute([
        ':id' => $row[0],
        ':full_name' => $row[1],
        ':specialization_id' => $row[2],
        ':hire_date' => $row[3],
        ':fire_date' => $row[4],
        ':salary_percent' => $row[5],
    ]);
}

$stmt = $pdo->prepare('INSERT INTO service_categories (id, name) VALUES (:id, :name)');
foreach ([[1, 'терапевтическая стоматология'], [2, 'хирургическая стоматология'], [3, 'имплантация']] as $row) {
    $stmt->execute([':id' => $row[0], ':name' => $row[1]]);
}

$stmt = $pdo->prepare('INSERT INTO services (id, name, duration_min, price, category_id)
                       VALUES (:id, :name, :duration_min, :price, :category_id)');
$services = [
    [1, 'Лечение кариеса', 60, 3500.0, 1],
    [2, 'Удаление зуба', 30, 2000.0, 2],
    [3, 'Установка импланта', 120, 30000.0, 3],
];
foreach ($services as $row) {
    $stmt->execute([
        ':id' => $row[0],
        ':name' => $row[1],
        ':duration_min' => $row[2],
        ':price' => $row[3],
        ':category_id' => $row[4],
    ]);
}

$stmt = $pdo->prepare('INSERT INTO work_schedules (id, doctor_id, work_date, start_time, end_time)
                       VALUES (:id, :doctor_id, :work_date, :start_time, :end_time)');
$schedules = [
    [1, 1, '2024-03-01', '09:00', '15:00'],
    [2, 1, '2024-03-04', '09:00', '15:00'],
    [3, 2, '2024-03-02', '10:00', '16:00'],
    [4, 3, '2024-03-03', '11:00', '17:00'],
];
foreach ($schedules as $row) {
    $stmt->execute([
        ':id' => $row[0],
        ':doctor_id' => $row[1],
        ':work_date' => $row[2],
        ':start_time' => $row[3],
        ':end_time' => $row[4],
    ]);
}

$stmt = $pdo->prepare('INSERT INTO appointments (id, patient_name, patient_phone, doctor_id, service_id, appointment_time, status)
                       VALUES (:id, :patient_name, :patient_phone, :doctor_id, :service_id, :appointment_time, :status)');
$appointments = [
    [1, 'Смирнов Александр', '+79991234567', 1, 1, '2024-03-01 10:00:00', 'Completed'],
    [2, 'Кузнецова Мария', '+79997654321', 2, 2, '2024-03-02 12:00:00', 'Completed'],
    [3, 'Попов Дмитрий', '+79990001122', 1, 1, '2024-03-05 14:30:00', 'Planned'],
];
foreach ($appointments as $row) {
    $stmt->execute([
        ':id' => $row[0],
        ':patient_name' => $row[1],
        ':patient_phone' => $row[2],
        ':doctor_id' => $row[3],
        ':service_id' => $row[4],
        ':appointment_time' => $row[5],
        ':status' => $row[6],
    ]);
}

fwrite(STDOUT, "Database initialized: {$dbPath}\n");
