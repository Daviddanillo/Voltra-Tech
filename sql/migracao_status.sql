-- Acrescenta o status dos pedidos.
-- Rode uma vez, só em banco criado antes desta versão (o schema.sql novo já tem a coluna).
USE voltra_tech;
ALTER TABLE pedidos ADD COLUMN status ENUM('Recebido', 'Pago', 'Enviado', 'Entregue') NOT NULL DEFAULT 'Recebido' AFTER total;
