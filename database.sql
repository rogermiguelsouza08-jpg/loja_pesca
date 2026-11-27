-- Banco da loja Roger Pesca & Aventura (XAMPP / MariaDB)
CREATE DATABASE IF NOT EXISTS loja_pesca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE loja_pesca;

CREATE TABLE IF NOT EXISTS produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  parcelas INT NOT NULL DEFAULT 1,
  etiqueta VARCHAR(30) NULL,
  imagem_url VARCHAR(600) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  codigo VARCHAR(20) NOT NULL UNIQUE,
  nome_cliente VARCHAR(120) NOT NULL,
  endereco VARCHAR(255) NOT NULL,
  pagamento ENUM('Pix','Cartão de Crédito','Cartão de Débito','Boleto') NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS itens_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  nome_produto VARCHAR(120) NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  quantidade INT NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB;

INSERT INTO produtos (nome, descricao, preco, parcelas, etiqueta, imagem_url) VALUES
('Vara Premium Carbono', 'Alta resistência e leveza para pescaria longa.', 349.90, 12, 'Promoção', 'https://http2.mlstatic.com/D_NQ_NP_891035-MLB80572803764_112024-O-vara-para-carretilha-kit-carbono-vara-premium-carretel.webp'),
('Molinete Profissional', 'Ideal para rios e pesqueiros.', 279.90, 12, NULL, 'https://tse4.mm.bing.net/th/id/OIP.nuqgVjYz0GH4-cz7kdlFPAHaGU?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'),
('Kit Iscas Premium', 'Kit completo de iscas artificiais.', 89.90, 6, 'Oferta', 'https://tse4.mm.bing.net/th/id/OIP.pS3dW_7qahVlpr3CrfrdWQAAAA?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'),
('Carretilha Oceânica', 'Alta performance em alto mar.', 459.90, 12, NULL, 'https://tse4.mm.bing.net/th/id/OIP.5raDgG_pivlz9b2hXHxi8QHaHa?r=0&rs=1&pid=ImgDetMain&o=7&rm=3'),
('Linha Multifilamento 0,30mm', '100m de resistência e precisão.', 79.90, 6, NULL, 'https://images.tcdn.com.br/img/img_prod/496227/linha_multifilamento_victoria_verde_0_30mm_44lbs_20_0kg_100_metros_12235_2_20200304161305.jpg'),
('Caixa Térmica 20L', 'Mantém bebidas e iscas geladas.', 189.90, 12, NULL, 'https://a-static.mlcdn.com.br/1500x1500/caixa-termica-suv-20l-termolar/mestredistribuidora/b1f23c6e7a2511ec82d94201ac18503a/10fa84d5d3f053a2c29c3632d3d13190.jpg'),
('Colete Salva-Vidas', 'Segurança e conforto para pesca.', 159.90, 12, NULL, 'https://images.tcdn.com.br/img/img_prod/1039669/colete_salva_vidas_homologado_classe_ii_gg_acima_de_110_kg_6781_5_a4c86eef563a846b6f94e0d40d05f79b.jpg'),
('Chapéu Pesca UV', 'Proteção solar com aba larga.', 69.90, 6, NULL, 'https://http2.mlstatic.com/D_NQ_NP_874630-MLB86836416292_072025-O-chapeu-uv-de-aba-larga-com-proteco-para-rosto-e-pescoco.webp'),
('Bóia Iluminada LED', 'Pesca noturna com visibilidade.', 39.90, 3, 'Novidade', 'https://blog.pescagerais.com.br/wp-content/uploads/2020/09/pesca-noturna-dicas-e-tecnicas-para-uma-pescaria-de-sucesso-960x590.jpg'),
('Bolsa Impermeável 30L', 'Protege equipamentos da água.', 129.90, 12, NULL, 'https://cdn.awsli.com.br/2500x2500/116/116289/produto/243787448/givi---ea114fl---bolsa-impermeavel-30l-amarela---2-oh9peya8t4.png');
