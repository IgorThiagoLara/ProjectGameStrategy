DROP DATABASE IF EXISTS callofwar;
create database callofwar;
use callofwar;

DROP TABLE IF EXISTS users;
create table users (
	id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    email VARCHAR(50) NOT NULL,
    is_admin BOOLEAN NOT NULL DEFAULT FALSE
);
