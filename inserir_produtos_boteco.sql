-- Primeiro limpar produtos existentes para evitar duplicação
DELETE FROM produtos;

-- Reiniciar o AUTO_INCREMENT
ALTER TABLE produtos AUTO_INCREMENT = 1;

-- Inserir produtos de boteco com preços realistas
INSERT INTO produtos (nome, descricao, preco, categoria_id, ativo, destaque) VALUES
('Maria Mole', 'Doce tradicional macio e aerado, coberto com coco ralado. Clássico dos botecos brasileiros.', 15.00, 1, TRUE, TRUE),
('Suspiro Colorido', 'Suspiros crocantes e coloridos, leves como uma nuvem. Perfeitos para decorar e saborear.', 8.00, 1, TRUE, FALSE),
('Canudinho com Doce de Leite', 'Canudinho crocante recheado com doce de leite cremoso. Irresistível!', 12.00, 6, TRUE, TRUE),
('Doce de Abóbora', 'Doce caseiro de abóbora com coco, textura macia e sabor marcante.', 18.00, 5, TRUE, FALSE),
('Teta de Nega', 'Marshmallow coberto com chocolate, formato tradicional dos botecos antigos.', 20.00, 1, TRUE, TRUE),
('Paçoca Rolha', 'Paçoca em formato de rolha, sabor autêntico de amendoim torrado.', 6.00, 4, TRUE, FALSE),
('Pé de Moleque', 'Amendoim torrado com rapadura, crocante e saboroso.', 10.00, 4, TRUE, TRUE),
('Doce de Amendoim Cremoso', 'Creme de amendoim doce para comer de colher, tradicional da roça.', 25.00, 4, TRUE, FALSE),
('Bananada', 'Doce de banana artesanal, feito com bananas maduras selecionadas.', 22.00, 5, TRUE, FALSE),
('Goiabada Cascão', 'Goiabada rústica com pedaços de fruta, sabor intenso e natural.', 28.00, 5, TRUE, TRUE),
('Doce de Leite em Barra', 'Barra cremosa de doce de leite, derrete na boca.', 30.00, 6, TRUE, TRUE),
('Cocada Branca', 'Cocada tradicional branca, macia e saborosa, feita com coco fresco.', 4.00, 3, TRUE, FALSE),
('Cocada Queimada', 'Cocada caramelizada com sabor marcante e cor dourada.', 4.50, 3, TRUE, FALSE),
('Cajuzinho', 'Doce de amendoim modelado em formato de caju, clássico das festas.', 3.00, 4, TRUE, FALSE),
('Beijinho', 'Doce de coco enrolado e coberto com açúcar cristal, tradicional brasileiro.', 2.50, 3, TRUE, TRUE),
('Brigadeiro de Cachaça', 'Brigadeiro especial com toque de cachaça, sabor único para adultos.', 4.00, 1, TRUE, FALSE),
('Bala de Coco', 'Bala macia de coco que derrete na boca, sabor tropical.', 1.50, 2, TRUE, FALSE),
('Bala de Banana', 'Bala artesanal feita com banana madura, sabor natural e intenso.', 1.50, 2, TRUE, FALSE),
('Bala de Leite', 'Bala cremosa de leite, sabor de infância e nostalgia.', 1.50, 2, TRUE, FALSE),
('Quebra-Queixo', 'Doce de coco caramelizado super crocante, desafio para os dentes!', 5.00, 3, TRUE, FALSE),
('Rapadura', 'Doce de cana-de-açúcar puro, típico do nordeste brasileiro.', 3.50, 1, TRUE, FALSE),
('Doce de Mamão Verde', 'Mamão verde cristalizado em calda, doce refrescante e especial.', 20.00, 5, TRUE, FALSE),
('Doce de Figo', 'Figos em calda doce, sabor suave e sofisticado.', 35.00, 5, TRUE, FALSE),
('Doce de Cidra', 'Cidra cristalizada tradicional, refrescante e aromática.', 25.00, 5, TRUE, FALSE),
('Doce de Leite com Queijo', 'Combinação perfeita: doce de leite cremoso com queijo minas fresco.', 18.00, 6, TRUE, TRUE),
('Pudim no Copinho', 'Pudim cremoso individual servido em copinhos práticos.', 8.00, 6, TRUE, FALSE),
('Churros Mini com Doce de Leite', 'Mini churros crocantes recheados com doce de leite.', 15.00, 6, TRUE, FALSE),
('Bolinho de Chuva com Açúcar e Canela', 'Bolinho frito tradicional polvilhado com açúcar e canela.', 12.00, 1, TRUE, FALSE),
('Bala Baiana (Caramelo com Coco)', 'Bala caramelizada tradicional da Bahia, recheada com coco.', 2.00, 2, TRUE, FALSE),
('Doce de Batata-Doce', 'Doce caseiro feito com batata-doce e açúcar, sabor da roça.', 16.00, 5, TRUE, FALSE);