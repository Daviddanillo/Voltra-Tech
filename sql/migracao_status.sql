-- Acrescenta o status dos pedidos.
-- Pode rodar mais de uma vez; serve para banco criado antes desta versão (o schema.sql novo já tem a coluna).
USE voltra_tech;
ALTER TABLE pedidos ADD COLUMN IF NOT EXISTS status ENUM('Recebido', 'Pago', 'Enviado', 'Entregue') NOT NULL DEFAULT 'Recebido' AFTER total;
