PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

-- 1. Специализации врачей
CREATE TABLE specializations (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL
);

-- 2. Сотрудники (Врачи)
CREATE TABLE employees (
    id INTEGER PRIMARY KEY,
    full_name TEXT NOT NULL,
    specialization_id INTEGER,
    hire_date DATE NOT NULL,
    fire_date DATE, -- Если NULL, значит работает. Если есть дата - уволен
    salary_percent REAL CHECK(salary_percent >= 0 AND salary_percent <= 100),
    FOREIGN KEY (specialization_id) REFERENCES specializations(id)
);

-- 3. Категории услуг
CREATE TABLE service_categories (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL
);

-- 4. Справочник услуг
CREATE TABLE services (
    id INTEGER PRIMARY KEY,
    name TEXT NOT NULL,
    duration_min INTEGER CHECK(duration_min > 0),
    price REAL CHECK(price >= 0),
    category_id INTEGER,
    FOREIGN KEY (category_id) REFERENCES service_categories(id)
);

-- 5. Записи на прием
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

-- ТЕСТОВЫЕ ДАННЫЕ

-- Специализации
INSERT INTO specializations (id, name) VALUES 
(1, 'Терапевт'), (2, 'Хирург'), (3, 'Ортодонт');

-- Сотрудники (Один работает, второй уволен)
INSERT INTO employees (id, full_name, specialization_id, hire_date, fire_date, salary_percent) VALUES 
(1, 'Иванов Иван Иванович', 1, '2020-01-15', NULL, 30.0),
(2, 'Петров Петр Петрович', 2, '2019-05-20', '2023-12-31', 40.0),
(3, 'Сидорова Анна Сергеевна', 3, '2021-09-01', NULL, 25.0);

-- Категории услуг
INSERT INTO service_categories (id, name) VALUES 
(1, 'Терапевтическая стоматология'), (2, 'Хирургическая стоматология'), (3, 'Имплантация');

-- Услуги
INSERT INTO services (id, name, duration_min, price, category_id) VALUES 
(1, 'Лечение кариеса', 60, 3500.0, 1),
(2, 'Удаление зуба', 30, 2000.0, 2),
(3, 'Установка импланта', 120, 30000.0, 3);

-- Записи
INSERT INTO appointments (id, patient_name, patient_phone, doctor_id, service_id, appointment_time, status) VALUES 
(1, 'Смирнов Александр', '+79991234567', 1, 1, '2024-03-01 10:00:00', 'Completed'),
(2, 'Кузнецова Мария', '+79997654321', 2, 2, '2024-03-02 12:00:00', 'Completed'),
(3, 'Попов Дмитрий', '+79990001122', 1, 1, '2024-03-05 14:30:00', 'Planned');

COMMIT;