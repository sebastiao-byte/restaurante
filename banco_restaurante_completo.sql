-- PROJETO RESTAURANTE - banco.sql
-- Cria o banco e as tabelas do zero.
-- ATENCAO: o DROP DATABASE apaga uma versao anterior do banco.

DROP DATABASE IF EXISTS restaurante;

CREATE DATABASE restaurante
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE restaurante;

-- Tabela pai: uma categoria pode possuir varios pratos.
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL UNIQUE,
    descricao VARCHAR(255),
    ativo TINYINT(1) NOT NULL DEFAULT 1,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabela filha: cada prato pertence a uma categoria.
CREATE TABLE pratos (
    id_prato INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao VARCHAR(255),
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255),
    tempo_preparo INT,
    destaque TINYINT(1) NOT NULL DEFAULT 0,
    disponivel TINYINT(1) NOT NULL DEFAULT 1,
    id_categoria INT NOT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pratos_categorias
        FOREIGN KEY (id_categoria)
        REFERENCES categorias(id_categoria)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE INDEX idx_pratos_nome ON pratos(nome);
CREATE INDEX idx_pratos_categoria ON pratos(id_categoria);

-- Dados iniciais: categorias.
INSERT INTO categorias (nome, descricao, ativo) VALUES
('Entradas', 'Pratos servidos antes da refeicao principal', 1),
('Pratos principais', 'Opcoes principais do cardapio', 1),
('Massas', 'Pratos preparados com diferentes tipos de massa', 1),
('Sobremesas', 'Opcoes doces para finalizar a refeicao', 1),
('Bebidas', 'Bebidas naturais e industrializadas', 1);

-- Dados iniciais: pratos (10 registros).
INSERT INTO pratos
(nome, descricao, preco, imagem, tempo_preparo, destaque, disponivel, id_categoria)
VALUES
('Bruschetta', 'Pao italiano com tomate, azeite e manjericao', 22.00, 'bruschetta.jpg', 15, 1, 1, 1),
('Batata frita', 'Porcao de batatas fritas crocantes', 18.00, 'batata-frita.jpg', 20, 0, 1, 1),
('File a parmegiana', 'File empanado com molho de tomate e queijo', 48.00, 'file-parmegiana.jpg', 35, 1, 1, 2),
('Frango grelhado', 'File de frango grelhado acompanhado de arroz', 34.00, 'frango-grelhado.jpg', 25, 0, 1, 2),
('Lasanha a bolonhesa', 'Lasanha com molho a bolonhesa e queijo', 39.00, 'lasanha.jpg', 40, 1, 1, 3),
('Espaguete ao molho branco', 'Massa com molho branco e queijo', 36.00, 'espaguete.jpg', 30, 0, 1, 3),
('Pudim de leite', 'Pudim tradicional de leite condensado', 12.00, 'pudim.jpg', 5, 1, 1, 4),
('Brownie', 'Brownie de chocolate em porcao individual', 14.00, 'brownie.jpg', 5, 0, 1, 4),
('Suco de laranja', 'Suco natural de laranja', 9.00, 'suco-laranja.jpg', 5, 0, 1, 5),
('Refrigerante lata', 'Refrigerante em lata de 350 ml', 7.00, 'refrigerante.jpg', 2, 0, 1, 5);

-- Consulta para conferir os pratos e suas categorias.
SELECT
    pratos.id_prato,
    pratos.nome AS prato,
    pratos.preco,
    categorias.nome AS categoria,
    pratos.disponivel,
    pratos.destaque
FROM pratos
INNER JOIN categorias
    ON pratos.id_categoria = categorias.id_categoria
ORDER BY categorias.nome, pratos.nome;
