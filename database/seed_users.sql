-- Active: 1785850134834@@127.0.0.1@3306@aula
-- Insere 1000 usuarios aleatorios na tabela usuarios
SET @pass = PASSWORD('senha123');

INSERT INTO usuarios (nome, email, senha)
SELECT
  CONCAT(
    ELT(1 + FLOOR(RAND() * 10), 'Ana', 'Carlos', 'Bruno', 'Carla', 'Joao', 'Maria', 'Pedro', 'Julia', 'Lucas', 'Fernanda'),
    ' ',
    ELT(1 + FLOOR(RAND() * 10), 'Silva', 'Oliveira', 'Souza', 'Lima', 'Santos', 'Pereira', 'Costa', 'Rodrigues', 'Almeida', 'Nascimento')
    ' ',
    ELT(1 + FLOOR(RAND() * 10), 'Meireles', 'Mendes', 'Gomes', 'Carvalho', 'Soares', 'Pinho', 'Pinheiro', 'Guimarães', 'Borges', 'Ferreira', 'Ferrari', 'Machado')
  ) AS nome,
  CONCAT('usuario', n.num, '_', FLOOR(RAND() * 100000), '@example.test') AS email,
  @pass AS senha
FROM (
  SELECT a.d + b.d * 10 + c.d * 100 + 1 AS num
  FROM (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a
  CROSS JOIN (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) b
  CROSS JOIN (SELECT 0 d UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) c
) n;
