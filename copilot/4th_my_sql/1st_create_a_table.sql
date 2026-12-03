-- 1. Criar o banco de dados
CREATE DATABASE IF NOT EXISTS escola_programacao;

-- 2. Selecionar o banco de dados
USE descola_programacao;

-- 3. Criar a tabela de alunos
CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    idade INT,
    curso VARCHAR(100)
);

