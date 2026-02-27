CREATE DATABASE IF NOT EXISTS kampus;
USE kampus;

CREATE TABLE IF NOT EXISTS mahasiswa (
    id      INT          PRIMARY KEY AUTO_INCREMENT,
    npm     CHAR(12)     NOT NULL,
    nama    VARCHAR(100) NOT NULL,
    jurusan VARCHAR(50)  NOT NULL
);
