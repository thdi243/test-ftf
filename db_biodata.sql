CREATE DATABASE db_biodata;
USE db_biodata;

CREATE TABLE biodata (
    id INT AUTO_INCREMENT PRIMARY KEY,
    handphone BIGINT,
    nama VARCHAR(100),
    alamat VARCHAR(255),
    agama VARCHAR(20),
    hobby TEXT,
    thn_lahir INT,
    umur INT
);