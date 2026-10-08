-- Active: 1785850134834@@127.0.0.1@3306@aula

SET @pass = PASSWORD('senha123');

CREATE TABLE usuarios (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (nome, email, senha) VALUES
  ('Ana Silva', 'ana@example.test', @pass),
  ('Carlos Oliveira', 'carlos@example.test', @pass),
  ('Bruno Souza', 'bruno@example.test', @pass),
  ('Carla Lima', 'carla@example.test', @pass);


  CREATE TABLE produtos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  preco DECIMAL(10, 2) NOT NULL
);

INSERT INTO produtos (nome, descricao, preco) VALUES
  ('Notebook', 'Notebook potente com 16GB de RAM e 512GB SSD', 4500.00),
  ('Smartphone', 'Smartphone com câmera de 48MP e 128GB de armazenamento', 2500.00),
  ('Headphones', 'Fones de ouvido com cancelamento de ruído', 300.00),
  ('Mouse', 'Mouse ergonômico com sensor de alta precisão', 150.00);