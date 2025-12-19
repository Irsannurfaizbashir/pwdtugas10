CREATE DATABASE db_login_oop;
USE db_login_oop;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    level INT
);

INSERT INTO users (username, password, level) VALUES
('admin', MD5('admin123'), 0),
('user', MD5('user123'), 1);
