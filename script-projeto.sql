
CREATE DATABASE IF NOT EXISTS agenda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
 
USE agenda;

/*
DROP DATABASE agenda;
*/
/*
3.    Crie a tabela contatos com os campos id, nome, email, telefone e created_at.
4.    Crie a tabela clientes com os campos id, nome, cpf, email, telefone, endereco e created_at. O campo cpf deve ser único.
5.    Crie a tabela produtos com os campos id, nome, descricao, preco (DECIMAL 10,2), estoque (INT) e created_at.
6.    Insira pelo menos três registros de exemplo em cada tabela usando INSERT INTO.
7.    Execute SELECT * em cada tabela para confirmar que os dados foram inseridos corretamente.
 
📌  Dica — Tipos de dados importantes
Use INT AUTO_INCREMENT PRIMARY KEY para chaves primárias.
Use VARCHAR(100) para nomes e e-mails.
Use VARCHAR(14) para telefones e CPF.
Use DECIMAL(10,2) para valores monetários (ex.: preço).
Use TIMESTAMP DEFAULT CURRENT_TIMESTAMP para o campo created_at.
*/

CREATE table contatos (
	id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100),
	telefone VARCHAR (14),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO contatos (nome, email, telefone)
VALUES ("Pedro Henrique Alves Habizenreuter", "pedro_habizenreut@estudante.sesisenai.org.br", "47 2222-3333");
INSERT INTO contatos (nome, email, telefone)
VALUES ("Heitor Corrêa Medardo ", "heitor_medardo@estudante.sesisenai.org.br", "47 9786-4563");
INSERT INTO contatos (nome, email, telefone)
VALUES ("Bruno Jose da Silva Batista", "bruno.batista@edu.sc.senai.br", "47 1234-5678");

CREATE table clientes (
	id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    cpf VARCHAR (14) UNIQUE,
    email VARCHAR(100),
	telefone VARCHAR (14),
    endereco VARCHAR (175),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    imagem VARCHAR(255) DEFAULT NULL
);
INSERT INTO clientes (nome, cpf, email, telefone, endereco)
VALUES ("Beatriz de Lara Gelki Arduim", "270.936.630-44", "beatriz_arduim@estudante.sesisenai.org.br", "47 8765-4321", "1400 Av. Osvaldo Rodrigues Cabral");
INSERT INTO clientes (nome, cpf, email, telefone, endereco)
VALUES ("Guilherme Ferreira da Silva", "913.702.010-28", "guilherme_silva175@estudante.sesisenai.org.br", "47 9876-5432", "1402 Av. Osvaldo Rodrigues Cabral");
INSERT INTO clientes (nome, cpf, email, telefone, endereco)
VALUES ("Daniel Gonçalves Oliveira", "633.571.780-87", "daniel.o@edclientesu.sc.senai.b", "47 2345-6789", "911 Av. Cel. Procópio Gomes");

CREATE table produtos (
	id INT AUTO_INCREMENT PRIMARY KEY, 
    nome VARCHAR(100), 
    descricao VARCHAR(1000), 
    preco DECIMAL(10,2), 
    estoque INT, 
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    imagem VARCHAR(255) DEFAULT NULL
);
INSERT INTO produtos (nome, descricao, preco, estoque)
VALUES ("Cubo 3x3", "cubo com 6 lados de 3 linhas e 3 colunas", "20",  "3");
INSERT INTO produtos (nome, descricao, preco, estoque)
VALUES ("Cubo 4x4", "cubo com 6 lados de 4 linhas e 4 colunas", "25",  "3");
INSERT INTO produtos (nome, descricao, preco, estoque)
VALUES ("Cubo 5x5", "cubo com 6 lados de 5 linhas e 5 colunas", "30",  "3");


SELECT * FROM contatos;
SELECT * FROM clientes;
SELECT * FROM produtos;