-- Cria o banco da Voltra Tech do zero
DROP DATABASE IF EXISTS voltra_tech;
CREATE DATABASE voltra_tech CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE voltra_tech;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  telefone VARCHAR(20),
  senha_hash VARCHAR(255) NOT NULL,
  tipo ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente',
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(50) NOT NULL,
  slug VARCHAR(50) NOT NULL UNIQUE
);

-- preco = preço no cartão; o preço no Pix é calculado (preco * 0.9)
CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nome VARCHAR(150) NOT NULL,
  descricao TEXT,
  preco DECIMAL(10,2) NOT NULL,
  preco_antigo DECIMAL(10,2),
  estoque INT NOT NULL DEFAULT 0,
  imagem VARCHAR(150),
  soquete VARCHAR(20) NULL,
  consumo_w INT NULL,
  potencia_w INT NULL,
  em_oferta BOOLEAN NOT NULL DEFAULT 0,
  vendidos INT NOT NULL DEFAULT 0,
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  regiao VARCHAR(30) NOT NULL,
  frete DECIMAL(10,2) NOT NULL,
  cupom VARCHAR(20) NULL,
  forma_pagamento ENUM('pix', 'cartao') NOT NULL,
  parcelas INT NOT NULL DEFAULT 1,
  total DECIMAL(10,2) NOT NULL,
  -- todo pedido nasce Recebido; só o administrador muda o status
  status ENUM('Recebido', 'Pago', 'Enviado', 'Entregue') NOT NULL DEFAULT 'Recebido',
  criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE pedido_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade INT NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
);
