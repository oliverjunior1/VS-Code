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

-- 4. Inserir os alunos
INSERT INTO alunos (nome, idade, curso)
VALUES
    ('Joaquim', 30, 'Python'),
    ('Maria', 25, 'Java'),
    ('Carlos', 28, 'C#'),
    -- Adicione um aluno chamado Pedro, de 22 anos, matriculado em Javascript.
    ('Pedro', 22, 'Javascript');

-- 5. Consultar todos os alunos
SELECT * FROM alunos;

-- Consulte somente os alunos matriculados em Python
SELECT * FROM alunos
WHERE curso = 'Python';

-- Consulte os alunos com idade superior a 25 anos.
SELECT * FROM alunos
WHERE idade > 25;