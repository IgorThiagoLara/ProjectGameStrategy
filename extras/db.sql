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

INSERT INTO users(id, name, password, email, is_admin) VALUES (1, 'Igor Thiago', '$2y$10$/vC1UKrEJQUZLN2iM3U9re/4DQP74sXCOVXlYXe/j9zuv1/MHD4o.', 'igor@gmail.com', true);
