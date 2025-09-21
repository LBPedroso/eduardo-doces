-- ==========================================
-- BANCO DE DADOS: Eduardo Doces
-- Projeto Acadêmico - PHP OO + MySQL
-- ==========================================

CREATE DATABASE IF NOT EXISTS eduardo_doces 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE eduardo_doces;

-- ==========================================
-- TABELA: categorias
-- ==========================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao TEXT,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==========================================
-- TABELA: produtos
-- ==========================================
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    descricao_completa LONGTEXT,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255),
    categoria_id INT,
    estoque INT DEFAULT 0,
    destaque BOOLEAN DEFAULT FALSE,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    INDEX idx_categoria (categoria_id),
    INDEX idx_nome (nome),
    INDEX idx_preco (preco),
    INDEX idx_ativo (ativo)
);

-- ==========================================
-- TABELA: usuarios (administradores)
-- ==========================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('admin', 'funcionario') DEFAULT 'funcionario',
    ativo BOOLEAN DEFAULT TRUE,
    ultimo_acesso TIMESTAMP NULL,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ==========================================
-- TABELA: contatos
-- ==========================================
CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(20),
    assunto VARCHAR(200),
    mensagem LONGTEXT NOT NULL,
    respondido BOOLEAN DEFAULT FALSE,
    data_contato TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_respondido (respondido),
    INDEX idx_data (data_contato)
);

-- ==========================================
-- INSERINDO DADOS INICIAIS
-- ==========================================

-- Categorias
INSERT INTO categorias (nome, descricao) VALUES
('Tradicional', 'Doces tradicionais brasileiros clássicos'),
('Gourmet', 'Doces sofisticados com ingredientes premium'),
('Festa', 'Doces ideais para festas e comemorações'),
('Caseiro', 'Doces artesanais com receitas familiares'),
('Especial', 'Doces únicos e diferenciados');

-- Usuário administrador padrão
-- Senha: admin123 (hash MD5 para demonstração - em produção usar password_hash())
INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador', 'admin@eduardodoces.com', '0192023a7bbd73250516f069df18b500', 'admin');

-- Produtos iniciais (baseados no design anterior)
INSERT INTO produtos (nome, descricao, descricao_completa, preco, imagem, categoria_id, estoque, destaque) VALUES
('Maria Mole', 'Tradicional doce macio, coberto com coco ralado fresco.', 
'A Maria Mole é um doce tradicional brasileiro, feito com gelatina, açúcar e claras em neve, resultando em uma textura macia e aerada. Coberta com coco ralado fresco, é uma delícia que derrete na boca e desperta memórias afetivas da infância.', 
4.50, 'https://a-static.mlcdn.com.br/800x560/doce-maria-mole-com-50-unidades-clamel/falacomigocomercial/15911289791/36b8913db8e94435043684a19492e1ce.jpeg', 
1, 50, TRUE),

('Suspiro Colorido', 'Leve, crocante e colorido, perfeito para decorar festas.', 
'Suspiros coloridos feitos com claras em neve e açúcar, assados até ficarem crocantes por fora e macios por dentro. Com cores vibrantes e sabor delicado, são perfeitos para decorar festas infantis e adultas, trazendo alegria e doçura para qualquer ocasião.', 
3.00, 'https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEjPnHaBGat8zHwdcMTy6z7UARQ7VdwZOEhEw_u6YYIopIws0f2AS9afdsY-RL5PyY1U2XvxpVw2KrrrCjiGXoZpb0irL2g8eySDnf-MN_UHmzclCfxibZaEohgzw_ivPZVZoj2t3BNBK8TTPom4Zjq8BsrpCPu5pkhkG3VnejFbE_fsTFLw9PZoya6D/s1080/293851324_609772480459087_3173380867811209972_n.jpg', 
3, 100, FALSE),

('Canudinho com Doce de Leite', 'Canudinho crocante recheado com doce de leite cremoso artesanal.', 
'Massa crocante em formato de canudinho, recheada com nosso doce de leite artesanal cremoso. Feito com leite fresco e açúcar, cozinhado lentamente até atingir o ponto perfeito. Uma combinação irresistível de texturas que agrada todos os paladares.', 
5.50, 'https://i.ytimg.com/vi/6c7DziYajY0/maxresdefault.jpg', 
2, 30, TRUE),

('Doce de Abóbora', 'Doce caseiro tradicional, saboroso e com toque especial de coco.', 
'Doce de abóbora cabotiá feito de forma artesanal, seguindo receita tradicional familiar. Cozido lentamente com açúcar cristal e finalizado com coco ralado fresco. Um doce nutritivo e saboroso que representa a tradição da doçaria brasileira.', 
4.00, 'https://a-static.mlcdn.com.br/800x560/doce-de-abobora-ab-coracao-confirma-contendo-50-unidades/lojachocofesta/51408/7610a210f982f39fddd5be76b18fd3ec.jpeg', 
4, 25, FALSE),

('Teta de Nega', 'Marshmallow macio coberto com chocolate, clássico das festas.', 
'O famoso doce brasileiro feito com marshmallow macio e aerado, coberto com chocolate ao leite de primeira qualidade. Tradicionalmente presente em festas juninas e celebrações familiares, é um clássico que nunca sai de moda e conquista gerações.', 
3.50, 'imagens_produtos/teta de nega.jpeg', 
1, 40, FALSE),

('Paçoca Rolha', 'Paçoca tradicional em formato especial, sabor autêntico.', 
'Paçoca artesanal feita com amendoim torrado e moído na hora, açúcar cristal e farinha de mandioca. Moldada em formato de rolha tradicional, mantém o sabor autêntico e a textura perfeita que remetem à infância e às tradições familiares.', 
2.50, 'https://images.unsplash.com/photo-1464306076886-debca5e8a6b0?auto=format&fit=crop&w=400&q=80', 
1, 60, FALSE),

('Pé de Moleque', 'Amendoim torrado com rapadura artesanal, crocante e delicioso.', 
'Doce tradicional feito com amendoim torrado e rapadura de cana-de-açúcar pura. O amendoim é selecionado e torrado no ponto certo, combinado com rapadura artesanal para criar um doce crocante e saboroso, rico em tradição e sabor.', 
4.50, 'https://images.unsplash.com/photo-1502741338009-cac2772e18bc?auto=format&fit=crop&w=400&q=80', 
1, 35, TRUE),

('Doce de Amendoim Cremoso', 'Creme artesanal perfeito para comer de colher.', 
'Creme de amendoim doce feito com amendoins selecionados, leite condensado e açúcar cristal. Textura cremosa e sabor intenso de amendoim, perfeito para comer de colher ou acompanhar biscoitos, pães e frutas.', 
6.00, 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80', 
2, 20, FALSE);

-- ==========================================
-- VIEWS ÚTEIS PARA CONSULTAS
-- ==========================================

-- View: Produtos com informações da categoria
CREATE VIEW vw_produtos_completo AS
SELECT 
    p.id,
    p.nome,
    p.descricao,
    p.descricao_completa,
    p.preco,
    p.imagem,
    p.estoque,
    p.destaque,
    p.ativo,
    c.nome AS categoria_nome,
    c.id AS categoria_id,
    p.data_criacao,
    p.data_atualizacao
FROM produtos p
LEFT JOIN categorias c ON p.categoria_id = c.id
WHERE p.ativo = TRUE AND c.ativo = TRUE;

-- ==========================================
-- PROCEDURES ÚTEIS
-- ==========================================

-- Procedure: Buscar produtos por nome ou categoria
DELIMITER //
CREATE PROCEDURE BuscarProdutos(
    IN termo_busca VARCHAR(255),
    IN categoria_id INT,
    IN limite INT,
    IN offset_val INT
)
BEGIN
    SELECT * FROM vw_produtos_completo
    WHERE 
        (termo_busca IS NULL OR termo_busca = '' OR 
         nome LIKE CONCAT('%', termo_busca, '%') OR 
         descricao LIKE CONCAT('%', termo_busca, '%'))
    AND (categoria_id IS NULL OR categoria_id = 0 OR categoria_id = categoria_id)
    ORDER BY destaque DESC, nome ASC
    LIMIT limite OFFSET offset_val;
END //
DELIMITER ;

-- ==========================================
-- ÍNDICES PARA PERFORMANCE
-- ==========================================
CREATE INDEX idx_produtos_busca ON produtos(nome, ativo);
CREATE INDEX idx_contatos_data ON contatos(data_contato DESC);

-- ==========================================
-- COMENTÁRIOS PARA DOCUMENTAÇÃO
-- ==========================================
-- Este banco foi projetado para um projeto acadêmico
-- Demonstra conceitos de:
-- - Relacionamentos (1:N)
-- - Índices para performance
-- - Views para consultas complexas
-- - Procedures para lógica de negócio
-- - Campos de auditoria (data_criacao, data_atualizacao)
-- - Soft delete (campo ativo)