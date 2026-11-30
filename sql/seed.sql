-- Dados iniciais: admin e cliente de teste, 8 categorias, 50 produtos e 3 pedidos
USE voltra_tech;

-- Admin de teste: admin@voltra.test / voltra2026
INSERT INTO usuarios (nome, email, telefone, senha_hash, tipo) VALUES
('Administrador', 'admin@voltra.test', '(61) 99999-0000', '$2y$10$kz/Y3peeerZ0MyGXEKhUj.lmXgBuB2aqK.htOudP3yzrmRHiQYAaK', 'admin');

-- Cliente de teste: cliente@voltra.test / voltra2026 (mesmo hash do admin)
INSERT INTO usuarios (nome, email, telefone, senha_hash, tipo) VALUES
('Cliente Teste', 'cliente@voltra.test', '(61) 98888-0000', '$2y$10$kz/Y3peeerZ0MyGXEKhUj.lmXgBuB2aqK.htOudP3yzrmRHiQYAaK', 'cliente');

INSERT INTO categorias (id, nome, slug) VALUES
(1, 'Placas de vídeo', 'placas-de-video'),
(2, 'Processadores', 'processadores'),
(3, 'Placas-mãe', 'placas-mae'),
(4, 'Memórias', 'memorias'),
(5, 'Armazenamento', 'armazenamento'),
(6, 'Fontes', 'fontes'),
(7, 'Gabinetes', 'gabinetes'),
(8, 'Periféricos', 'perifericos');

-- soquete: CPU e placa-mãe | consumo_w: peças do PC | potencia_w: fontes
INSERT INTO produtos (categoria_id, nome, descricao, preco, preco_antigo, estoque, imagem, soquete, consumo_w, potencia_w, em_oferta, vendidos) VALUES
-- Placas de vídeo
(1, 'Placa de Vídeo MSI GeForce RTX 4060 Ventus 2X Black OC 8GB', 'Ótima para jogos em Full HD com DLSS 3 e Ray Tracing.', 1849.00, 2499.00, 7, 'produto-1.jpg', NULL, 115, NULL, 1, 312),
(1, 'Placa de Vídeo Gigabyte GeForce RTX 4060 Ti Eagle OC ICE 8GB Branca', 'Desempenho alto em Full HD e bom em 1440p.', 2399.00, 2999.00, 10, 'produto-2.jpg', NULL, 160, NULL, 0, 210),
(1, 'Placa de Vídeo ASUS Dual GeForce RTX 4070 Super OC 12GB', 'Feita para jogar em 1440p com tudo no máximo.', 4299.00, 5199.00, 6, 'produto-3.jpg', NULL, 220, NULL, 0, 150),
(1, 'Placa de Vídeo Gigabyte GeForce RTX 4080 Super Windforce 16GB', 'Placa topo de linha para jogos em 4K.', 7999.00, 9499.00, 3, 'produto-4.jpg', NULL, 320, NULL, 0, 40),
(1, 'Placa de Vídeo Sapphire Pulse Radeon RX 7600 8GB', 'Custo-benefício para jogos em Full HD.', 1699.00, 2199.00, 12, 'produto-5.jpg', NULL, 165, NULL, 0, 280),
(1, 'Placa de Vídeo XFX Radeon RX 7700 XT Speedster QICK 319 12GB', '12 GB de memória para jogos em 1440p.', 3099.00, 3799.00, 8, 'produto-6.jpg', NULL, 245, NULL, 0, 95),
(1, 'Placa de Vídeo MSI GeForce RTX 3050 Ventus 2X 6G OC', 'Entrada no mundo gamer com baixo consumo.', 1099.00, 1399.00, 15, 'produto-7.jpg', NULL, 70, NULL, 0, 190),
-- Processadores
(2, 'Processador AMD Ryzen 5 5600, 6 núcleos, AM4', '6 núcleos e 12 threads, ótimo para jogos.', 699.00, 999.00, 12, 'produto-8.jpg', 'AM4', 65, NULL, 1, 845),
(2, 'Processador AMD Ryzen 7 5700X, 8 núcleos, AM4', '8 núcleos para jogar e fazer streaming.', 1099.00, 1499.00, 9, 'produto-9.jpg', 'AM4', 65, NULL, 0, 300),
(2, 'Processador AMD Ryzen 5 7600, 6 núcleos, AM5', 'Plataforma AM5 com memória DDR5.', 1299.00, 1699.00, 10, 'produto-10.jpg', 'AM5', 65, NULL, 0, 260),
(2, 'Processador AMD Ryzen 7 7800X3D, 8 núcleos, AM5', 'Um dos melhores processadores para jogos.', 2699.00, 3299.00, 5, 'produto-11.jpg', 'AM5', 120, NULL, 0, 220),
(2, 'Processador Intel Core i5-12400F, 6 núcleos, LGA1700', 'Bom desempenho em jogos por um preço justo.', 799.00, 1099.00, 14, 'produto-12.jpg', 'LGA1700', 65, NULL, 0, 410),
(2, 'Processador Intel Core i7-14700K, 20 núcleos, LGA1700', '20 núcleos para jogos e trabalho pesado.', 2599.00, 3199.00, 4, 'produto-13.jpg', 'LGA1700', 125, NULL, 0, 120),
-- Placas-mãe
(3, 'Placa-mãe ASUS Prime B550M-A, micro-ATX, AM4', 'Chipset B550, suporte a PCIe 4.0 e DDR4.', 799.00, 1099.00, 10, 'produto-14.jpg', 'AM4', 30, NULL, 0, 540),
(3, 'Placa-mãe Gigabyte A520M K V2, micro-ATX, AM4', 'Placa simples e confiável para Ryzen AM4.', 549.00, 699.00, 15, 'produto-15.jpg', 'AM4', 30, NULL, 0, 180),
(3, 'Placa-mãe Gigabyte B650M Gaming X AX, AM5', 'Wi-Fi 6E, DDR5 e PCIe 5.0 para SSD.', 1399.00, 1799.00, 7, 'produto-16.jpg', 'AM5', 30, NULL, 0, 140),
(3, 'Placa-mãe ASRock B650M-HDV/M.2, AM5', 'Entrada na plataforma AM5 com DDR5.', 999.00, 1299.00, 8, 'produto-17.jpg', 'AM5', 30, NULL, 0, 110),
(3, 'Placa-mãe MSI PRO B760M-P DDR4, LGA1700', 'Para Intel de 12ª a 14ª geração com DDR4.', 899.00, 1199.00, 9, 'produto-18.jpg', 'LGA1700', 30, NULL, 0, 160),
(3, 'Placa-mãe ASUS TUF Gaming Z790-Plus, LGA1700', 'Chipset Z790 para processadores Intel K.', 2199.00, 2699.00, 4, 'produto-19.jpg', 'LGA1700', 30, NULL, 0, 60),
-- Memórias
(4, 'Memória XPG Spectrix D35G 16GB (2x8GB) DDR4 3200MHz RGB', 'Kit dual channel com iluminação RGB.', 279.00, 399.00, 5, 'produto-20.jpg', NULL, 5, NULL, 1, 401),
(4, 'Memória Kingston Fury Beast 8GB DDR4 3200MHz', 'Módulo único de 8 GB com dissipador.', 149.00, 199.00, 30, 'produto-21.jpg', NULL, 5, NULL, 0, 350),
(4, 'Memória Corsair Vengeance LPX 32GB (2x16GB) DDR4 3600MHz', '32 GB para jogos e edição de vídeo.', 499.00, 649.00, 12, 'produto-22.jpg', NULL, 5, NULL, 0, 170),
(4, 'Memória Kingston Fury Beast 16GB DDR5 5600MHz', 'Memória DDR5 para plataformas novas.', 349.00, 449.00, 18, 'produto-23.jpg', NULL, 5, NULL, 0, 230),
(4, 'Memória Corsair Vengeance 32GB (2x16GB) DDR5 6000MHz', 'Kit DDR5 rápido, ideal para AM5.', 749.00, 949.00, 10, 'produto-24.jpg', NULL, 5, NULL, 0, 150),
-- Armazenamento
(5, 'SSD Crucial P3 1TB NVMe M.2', 'Leitura de até 3500 MB/s: sistema e jogos abrindo em segundos.', 399.00, 599.00, 19, 'produto-25.jpg', NULL, 5, NULL, 1, 528),
(5, 'SSD Kingston NV2 500GB NVMe M.2', 'SSD NVMe de entrada com ótimo preço.', 249.00, 329.00, 25, 'produto-26.jpg', NULL, 5, NULL, 0, 380),
(5, 'SSD WD Blue SN580 1TB NVMe M.2', 'Leitura de até 4150 MB/s.', 449.00, 599.00, 14, 'produto-27.jpg', NULL, 5, NULL, 0, 260),
(5, 'SSD Samsung 990 Pro 2TB NVMe M.2', 'SSD PCIe 4.0 de alto desempenho.', 1199.00, 1499.00, 6, 'produto-28.jpg', NULL, 5, NULL, 0, 90),
(5, 'SSD Kingston A400 480GB SATA', 'Ideal para dar vida nova a PCs antigos.', 199.00, 279.00, 30, 'produto-29.jpg', NULL, 5, NULL, 0, 450),
(5, 'HD Seagate BarraCuda 2TB 7200RPM', 'Muito espaço para arquivos e backups.', 399.00, 499.00, 11, 'produto-30.jpg', NULL, 5, NULL, 0, 120),
-- Fontes
(6, 'Fonte MSI MAG A650BN 650W 80 Plus Bronze', 'Potência de sobra para PCs gamer.', 379.00, 549.00, 10, 'produto-31.jpg', NULL, NULL, 650, 0, 470),
(6, 'Fonte Corsair VS400 400W 80 Plus White', 'Para PCs de escritório e montagens simples.', 199.00, 269.00, 15, 'produto-32.jpg', NULL, NULL, 400, 0, 140),
(6, 'Fonte Corsair CV550 550W 80 Plus Bronze', 'Boa escolha para PCs gamer de entrada.', 349.00, 449.00, 12, 'produto-33.png', NULL, NULL, 550, 0, 230),
(6, 'Fonte MSI MAG A750GL 750W 80 Plus Gold', 'Modular, com certificação Gold.', 649.00, 849.00, 8, 'produto-34.jpg', NULL, NULL, 750, 0, 160),
(6, 'Fonte Corsair RM850e 850W 80 Plus Gold', 'Silenciosa e eficiente para placas potentes.', 899.00, 1149.00, 5, 'produto-35.jpg', NULL, NULL, 850, 0, 90),
(6, 'Fonte Corsair HX1000i 1000W 80 Plus Platinum', 'Para montagens topo de linha.', 1699.00, 1999.00, 3, 'produto-36.jpg', NULL, NULL, 1000, 0, 30),
-- Gabinetes
(7, 'Gabinete Gamer Rise Mode Galaxy Glass, lateral de vidro', 'Lateral e frente de vidro temperado.', 299.00, 399.00, 10, 'produto-37.jpg', NULL, NULL, NULL, 0, 210),
(7, 'Gabinete Montech AIR 903 MAX, 4 fans', 'Ótimo fluxo de ar com 4 fans inclusos.', 499.00, 649.00, 8, 'produto-38.jpg', NULL, NULL, NULL, 0, 130),
(7, 'Gabinete NZXT H5 Flow Branco, mid-tower', 'Visual limpo e boa ventilação.', 699.00, 899.00, 6, 'produto-39.jpg', NULL, NULL, NULL, 0, 90),
(7, 'Gabinete Lian Li Lancool 216 RGB', 'Espaço para placas grandes e fans RGB.', 849.00, 1099.00, 4, 'produto-40.jpg', NULL, NULL, NULL, 0, 70),
(7, 'Gabinete Gamer Aerocool Cylon Mini, micro-ATX', 'Compacto e com iluminação RGB.', 229.00, 299.00, 14, 'produto-41.jpg', NULL, NULL, NULL, 0, 160),
-- Periféricos
(8, 'Monitor Gamer LG UltraGear 27GR75Q 27\" QHD 165Hz IPS', 'Imagem nítida e fluida para jogos.', 1399.00, 1999.00, 9, 'produto-42.jpg', NULL, NULL, NULL, 1, 196),
(8, 'Monitor Gamer LG UltraGear 24GS60F 24\" Full HD 180Hz', 'Tempo de resposta de 1 ms.', 899.00, 1199.00, 10, 'produto-43.jpg', NULL, NULL, NULL, 0, 240),
(8, 'Teclado Mecânico Redragon Kumara K552 RGB ABNT2 Switch Red', 'Switch linear, macio e silencioso.', 229.00, 349.00, 20, 'produto-44.jpg', NULL, NULL, NULL, 0, 410),
(8, 'Headset Gamer HyperX Cloud Stinger 2', 'Leve e confortável, com microfone que silencia ao levantar.', 249.00, 399.00, 18, 'produto-45.jpg', NULL, NULL, NULL, 0, 380),
(8, 'Mouse Gamer Logitech G203 Lightsync Branco 8000 DPI', 'Leve, preciso e com RGB.', 129.00, 199.00, 35, 'produto-46.jpg', NULL, NULL, NULL, 0, 620),
(8, 'Mouse sem fio Logitech G Pro X Superlight', 'Apenas 63 g, sem fio e sem atraso.', 699.00, 899.00, 7, 'produto-47.jpg', NULL, NULL, NULL, 0, 120),
(8, 'Mousepad Gamer Logitech G840 XL 90x40cm', 'Cabe o teclado e o mouse com folga.', 79.00, 119.00, 40, 'produto-48.jpg', NULL, NULL, NULL, 0, 300),
(8, 'Webcam Logitech C920 Full HD 1080p', 'Para chamadas e lives com boa imagem.', 399.00, 549.00, 12, 'produto-49.jpg', NULL, NULL, NULL, 0, 110),
(8, 'Microfone HyperX SoloCast USB Branco', 'Microfone USB para lives e reuniões.', 299.00, 399.00, 10, 'produto-50.jpg', NULL, NULL, NULL, 0, 90);

-- 3 pedidos do cliente de teste (usuario_id 2). Os totais seguem as regras da loja:
-- 1) cartão, primeira compra com BEMVINDO5: 1498,00 - 5% (74,90) + frete grátis (acima de R$ 1.000) = 1423,10
-- 2) Pix: 1849,00 - 10% (184,90) + frete grátis = 1664,10
-- 3) cartão sem cupom: 208,00 + frete Centro-Oeste 25,00 = 233,00
INSERT INTO pedidos (id, usuario_id, regiao, frete, cupom, forma_pagamento, parcelas, total, status, criado_em) VALUES
(1, 2, 'Distrito Federal', 0.00, 'BEMVINDO5', 'cartao', 10, 1423.10, 'Entregue', '2026-10-05 14:20:00'),
(2, 2, 'Sudeste e Sul', 0.00, NULL, 'pix', 1, 1664.10, 'Enviado', '2026-11-18 10:05:00'),
(3, 2, 'Centro-Oeste', 25.00, NULL, 'cartao', 3, 233.00, 'Recebido', '2026-11-28 19:40:00');

INSERT INTO pedido_itens (pedido_id, produto_id, quantidade, preco_unitario) VALUES
(1, 8, 1, 699.00),
(1, 14, 1, 799.00),
(2, 1, 1, 1849.00),
(3, 46, 1, 129.00),
(3, 48, 1, 79.00);
