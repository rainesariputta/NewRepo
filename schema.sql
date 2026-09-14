CREATE DATABASE IF NOT EXISTS mvc_sederhana;
USE mvc_sederhana;

CREATE TABLE IF NOT EXISTS mobil (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL
);

INSERT INTO mobil (nama) VALUES
('pilip'), ('Alpine'), ('Honda'), ('Abarth'),
('Yangwang'), ('Yangwang'), ('BYD'), ('HUMMER');
