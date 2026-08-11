CREATE DATABASE IF NOT EXISTS senac;
USE senac;

CREATE TABLE alunos(
    nome VARCHAR(100) NOT NULL,
    matricula VARCHAR(50) NOT NULL,
    nota1 DECIMAL(5,2) NOT NULL,
    nota2 DECIMAL(5,2) NOT NULL,
    nota3 DECIMAL(5,2) NOT NULL,
    nota4 DECIMAL(5,2) NOT NULL,
    mediafinal DECIMAL(5,2) NOT NULL
);