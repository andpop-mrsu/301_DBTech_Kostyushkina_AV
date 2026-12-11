-- Удаляем таблицы в правильном порядке (сначала зависимые)
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS work_schedule;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS car_categories;
DROP TABLE IF EXISTS employees;

-- 1. Таблица сотрудников (мастеров)
CREATE TABLE employees (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    hire_date DATE NOT NULL,
    fire_date DATE, -- NULL, если сотрудник еще работает
    is_active INTEGER DEFAULT 1 CHECK (is_active IN (0, 1)), -- 1 - работает, 0 - уволен
    revenue_percentage REAL NOT NULL CHECK (revenue_percentage >= 0 AND revenue_percentage <= 100) -- Процент от выручки
);

-- 2. Таблица категорий автомобилей
CREATE TABLE car_categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE -- Например, 'Легковой', 'Внедорожник'
);

-- 3. Таблица услуг
CREATE TABLE services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    duration_minutes INTEGER NOT NULL CHECK (duration_minutes > 0),
    price REAL NOT NULL CHECK (price >= 0),
    category_id INTEGER NOT NULL,
    FOREIGN KEY (category_id) REFERENCES car_categories(id)
);

-- 4. График работы мастеров (учет занятости)
CREATE TABLE work_schedule (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    employee_id INTEGER NOT NULL,
    work_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id)
);

-- 5. Записи на обслуживание и фактические работы
CREATE TABLE appointments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_name TEXT NOT NULL,
    car_model TEXT NOT NULL,
    employee_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    appointment_datetime DATETIME NOT NULL,
    status TEXT DEFAULT 'planned' CHECK (status IN ('planned', 'completed', 'cancelled')),
    actual_price REAL, -- Цена, по которой фактически выполнили (может отличаться от прайса)
    completion_date DATETIME, -- Дата фактического выполнения
    FOREIGN KEY (employee_id) REFERENCES employees(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

-- ==========================================
-- ЗАПОЛНЕНИЕ ТЕСТОВЫМИ ДАННЫМИ (Расширенное)
-- ==========================================

-- 1. Сотрудники (мастера)
-- Иванов и Петров - как были. Добавим еще пару мастеров: один работает, один на больничном/отпуске (is_active = 0)
INSERT INTO employees (full_name, hire_date, fire_date, is_active, revenue_percentage) VALUES
('Иванов Иван', '2022-01-15', NULL, 1, 30.0),
('Петров Петр', '2021-05-10', '2023-10-01', 0, 25.0),
('Сидоров Алексей', '2023-02-01', NULL, 1, 40.0),
('Смирнова Ольга', '2020-11-20', '2023-12-01', 0, 20.0);

-- 2. Категории автомобилей
INSERT INTO car_categories (id, name) VALUES
(1, 'Легковой'),
(2, 'Внедорожник'),
(3, 'Грузовой'),
(4, 'Мотоцикл');

-- 3. Услуги (с привязкой к категориям)
INSERT INTO services (name, duration_minutes, price, category_id) VALUES
('Замена масла', 60, 1500.0, 1),
('Замена масла', 60, 2000.0, 2),
('Шиномонтаж', 120, 3000.0, 1),
('Шиномонтаж', 120, 4000.0, 2),
('Диагностика двигателя', 90, 2500.0, 1),
('Ремонт ходовой', 240, 8000.0, 2),
('Замена тормозных колодок', 90, 3500.0, 1),
('Замена цепи ГРМ', 300, 12000.0, 3);

-- 4. График работы (на декабрь 2023)
INSERT INTO work_schedule (employee_id, work_date, start_time, end_time) VALUES
(1, '2023-12-10', '09:00', '18:00'),
(1, '2023-12-11', '09:00', '18:00'),
(3, '2023-12-10', '12:00', '21:00'),
(3, '2023-12-11', '12:00', '21:00');

-- 5. Записи и фактические работы
-- Внимание: employee_id = 2 и 4 - это уволенные сотрудники. Их работы сохранены!
INSERT INTO appointments (client_name, car_model, employee_id, service_id, appointment_datetime, status, actual_price, completion_date) VALUES
-- Работает Иванов (id=1)
('Сидоров А.', 'Toyota Camry', 1, 1, '2023-12-10 10:00:00', 'completed', 1500.0, '2023-12-10 11:00:00'),
('Кузнецов Б.', 'Land Rover', 1, 2, '2023-12-10 12:00:00', 'completed', 2000.0, '2023-12-10 13:00:00'),
('Иванова Е.', 'Kia Rio', 1, 3, '2023-12-11 09:30:00', 'planned', NULL, NULL),
-- Работает Сидоров (id=3)
('Петров В.', 'Volvo FH', 3, 8, '2023-12-10 14:00:00', 'completed', 12500.0, '2023-12-10 19:00:00'),
('Смирнов Г.', 'BMW X5', 3, 6, '2023-12-11 13:00:00', 'planned', NULL, NULL),
-- Работает уволенный Петров (id=2) - сохраненная история
('Смирнов В.', 'Kia Rio', 2, 3, '2023-09-15 14:00:00', 'completed', 3000.0, '2023-09-15 16:00:00'),
('Волков Д.', 'Audi A6', 2, 5, '2023-09-20 10:00:00', 'completed', 2500.0, '2023-09-20 11:30:00'),
-- Работает уволенная Смирнова (id=4) - сохраненная история
('Морозов И.', 'Toyota RAV4', 4, 4, '2023-11-10 15:00:00', 'completed', 4000.0, '2023-11-10 17:00:00'),
-- Отмененная запись
('Козлов Н.', 'Ford Focus', 1, 7, '2023-12-12 10:00:00', 'cancelled', NULL, NULL);