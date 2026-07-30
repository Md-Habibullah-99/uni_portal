-- =========================================================
-- University Portal - Database Schema & Seed Data
-- Import this file in phpMyAdmin (or run via MySQL CLI)
-- =========================================================

CREATE DATABASE IF NOT EXISTS uni;
USE uni;

DROP TABLE IF EXISTS Students;
DROP TABLE IF EXISTS Teachers;

CREATE TABLE Teachers (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    dept        VARCHAR(50)  NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    pass        VARCHAR(255) NOT NULL,
    designation VARCHAR(50)  NOT NULL
);

CREATE TABLE Students (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    dept   VARCHAR(50)  NOT NULL,
    email  VARCHAR(100) NOT NULL UNIQUE,
    phone  VARCHAR(20),
    pass   VARCHAR(255) NOT NULL,
    sem    INT,
    tId    INT,
    FOREIGN KEY (tId) REFERENCES Teachers(id) ON DELETE SET NULL
);

-- Seed data (duplicate row from original sample removed to avoid a
-- duplicate primary key error on import)
INSERT INTO Teachers (id, name, dept, email, pass, designation) VALUES
    (1, 'abc', 'dept_1', 'abc@gmail.com', '1abc', 'Full time'),
    (2, 'bcd', 'dept_2', 'bcd@gmail.com', '1bcd', 'Part time'),
    (3, 'cde', 'dept_3', 'cde@gmail.com', '1cde', 'Full time'),
    (4, 'def', 'dept_1', 'def@gmail.com', '1def', 'Part time');

INSERT INTO Students (id, name, dept, email, phone, pass, sem, tId) VALUES
    (1, 'ghi', 'dept_1', 'ghi@gmail.com', '011111111111', '1ghi', 4, 1),
    (2, 'hij', 'dept_2', 'hij@gmail.com', '011111111111', '1hij', 2, 2),
    (3, 'ijk', 'dept_3', 'ijk@gmail.com', '011111111111', '1ijk', 1, 3),
    (4, 'jkl', 'dept_1', 'jkl@gmail.com', '011111111111', '1jkl', 3, 4),
    (5, 'klm', 'dept_1', 'klm@gmail.com', '011111111111', '1klm', 8, 1),
    (6, 'lmn', 'dept_1', 'lmn@gmail.com', '011111111111', '1lmn', 5, 1),
    (7, 'mno', 'dept_2', 'mno@gmail.com', '011111111111', '1mno', 4, 2),
    (8, 'nop', 'dept_3', 'nop@gmail.com', '011111111111', '1nop', 2, 3),
    (9, 'opq', 'dept_1', 'opq@gmail.com', '011111111111', '1opq', 1, 4),
    (10, 'pqr', 'dept_1', 'pqr@gmail.com', '011111111111', '1pqr', 6, 1);

-- NOTE: the original sample data had tId = 5 for student "klm" and
-- tId = 5 for student "pqr", but no Teacher with id 5 exists (the
-- 5th row was a duplicate of teacher id 4 and was removed above).
-- Those two rows were re-pointed to tId = 1 so the foreign key is valid.
-- Feel free to change them from a dashboard after logging in.
