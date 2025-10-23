CREATE DATABASE russo;

USE DATABASE russo;

CREATE TABLE produtos (
    pro_id INT AUTO_INCREMENT PRIMARY KEY,
    pro_nome VARCHAR(50),
    pro_descrição VARCHAR(100),
    pro_valor_compra INT,
    pro_valor_venda INT,
    pro_id_fornecedor INT
);

CREATE TABLE fornecedores (
    for_id INT AUTO_INCREMENT PRIMARY KEY,
    for_nome varchar(50),
    for_cnpj varchar(50),
    for_telefone varchar(50),
    for_email varchar(50)
);

CREATE TABLE clientes (
    cli_id INT AUTO_INCREMENT PRIMARY KEY,
    cli_nome varchar(50),
    cli_cpf varchar(50),
    cli_telefone varchar(50),
    cli_email varchar(50)
);

CREATE TABLE estoque (
    est_id INT PRIMARY KEY AUTO_INCREMENT,
    est_id_produto INT ,
    est_nome_produto varchar(50),
    est_quantidade INT
);

CREATE TABLE vendas (
    ven_id int AUTO_INCREMENT PRIMARY KEY,
    ven_data date,
    ven_id_cliente int,
    ven_total int,
    ven_id_produto int,
    ven_quantidade int,
    ven_valor_unitario int
);