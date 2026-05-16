CREATE DATABASE IF NOT EXISTS atelier CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE atelier;

CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    login    VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone    VARCHAR(20)  NOT NULL,
    email    VARCHAR(100) NOT NULL UNIQUE,
    fio      VARCHAR(100) NOT NULL,
    role     ENUM('user','admin') DEFAULT 'user',
    created  DATETIME DEFAULT NOW()
);

CREATE TABLE services (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(100) NOT NULL,
    category    VARCHAR(50),
    price       DECIMAL(10,2) NOT NULL,
    duration    INT NOT NULL COMMENT 'Длительность в минутах'
);

CREATE TABLE appointments (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    service_id INT NOT NULL,
    appt_date  DATE NOT NULL,
    appt_time  TIME NOT NULL,
    comment    TEXT,
    status     VARCHAR(30) DEFAULT 'Новая',
    created    DATETIME DEFAULT NOW(),
    FOREIGN KEY (user_id)    REFERENCES users(id),
    FOREIGN KEY (service_id) REFERENCES services(id)
);

INSERT INTO users (login, password, phone, email, fio, role) VALUES
('admin', md5('admin123'), '+7(999)000-00-00', 'admin@atelier.ru', 'Администратор', 'admin'),
('testuser', md5('test1234'), '+7(900)123-45-67', 'test@mail.ru', 'Иванов Иван', 'user');

INSERT INTO services (title, category, price, duration) VALUES
('Пошив платья',       'Пошив',  3500.00, 120),
('Пошив брюк',         'Пошив',  2000.00, 90),
('Пошив пиджака',      'Пошив',  4500.00, 150),
('Ремонт молнии',      'Ремонт', 500.00,  30),
('Ушивание по фигуре', 'Ремонт', 1200.00, 60),
('Замена подкладки',   'Ремонт', 800.00,  45);
