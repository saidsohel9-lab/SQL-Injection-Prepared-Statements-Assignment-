CREATE DATABASE assignment_db;
USE assignment_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100)
);

-- إضافة بيانات للتجربة
INSERT INTO users (username, email) VALUES ('ahmed', 'ahmed@example.com');
INSERT INTO users (username, email) VALUES ('sara', 'sara@example.com');