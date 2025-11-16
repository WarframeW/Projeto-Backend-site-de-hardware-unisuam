create database techbox;

use techbox;


-- Tabela de usuários
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id_usuario` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(80) NOT NULL,
  `nomem` VARCHAR(100) NULL DEFAULT '',
  `sexo` CHAR(1) NULL DEFAULT '',
  `datanasc` DATE NULL DEFAULT NULL,
  `cpf` VARCHAR(14) NULL DEFAULT '',
  `telefonec` VARCHAR(20) NOT NULL,
  `telefonef` VARCHAR(15) NULL DEFAULT '',
  `cep` VARCHAR(10) NULL DEFAULT '',
  `rua` VARCHAR(100) NULL DEFAULT '',
  `bairro` VARCHAR(100) NULL DEFAULT '',
  `cidade` VARCHAR(100) NULL DEFAULT '',
  `uf` CHAR(2) NULL DEFAULT '',
  `numero` VARCHAR(20) NULL DEFAULT '',
  `complemento` VARCHAR(100) NULL DEFAULT '',
  `login` VARCHAR(11) NOT NULL,
  `senha` VARCHAR(255) NULL DEFAULT NULL,
  `tipo` VARCHAR(10) NULL DEFAULT 'comum',
  PRIMARY KEY (`id_usuario`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

ALTER TABLE usuarios ADD COLUMN email VARCHAR(255) NULL;		



-- Inserir um administrador
INSERT INTO usuarios (nome, login, senha, tipo)
VALUES ('Administrador', 'aaaaaa', 'aaaaaaaa', 'admin');

UPDATE usuarios
SET senha = '$2y$10$/fHjSWcBR9OM0DazpDu6JeN.QdL1Ej8T3XIekpFxFjJJjUabKRVIy'
WHERE id_usuario = 1;




-- Tabela de departamentos
CREATE TABLE IF NOT EXISTS `departamento` (
  `ID` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`ID`),
  UNIQUE (`nome`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Inserir departamentos padrão
INSERT INTO departamento (nome)
VALUES ('vendas'), ('estoque'), ('atendimento');

-- Tabela de funcionários
CREATE TABLE IF NOT EXISTS `funcionario` (
  `CODFUNCIONARIO` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `usuario` VARCHAR(12) NOT NULL,
  `senha` VARCHAR(255) NOT NULL,
  `departamento_id` INT(11) DEFAULT NULL,
  PRIMARY KEY (`CODFUNCIONARIO`),
  INDEX (`departamento_id`),
  CONSTRAINT `funcionario_ibfk_1` FOREIGN KEY (`departamento_id`) REFERENCES `departamento` (`ID`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Tabela de categorias
CREATE TABLE IF NOT EXISTS `categoria` (
  `codigo` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


INSERT INTO categoria (nome) VALUES ('Placa de Vídeo');
INSERT INTO categoria (nome) VALUES ('Processador');
INSERT INTO categoria (nome) VALUES ('Fonte');
INSERT INTO categoria (nome) VALUES ('SSD');
INSERT INTO categoria (nome) VALUES ('RAM');
INSERT INTO categoria (nome) VALUES ('Computadores');
INSERT INTO categoria (nome) VALUES ('Periféricos');




-- Tabela de produtos
CREATE TABLE IF NOT EXISTS `produto` (
  `codproduto` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `descricao` VARCHAR(255) NOT NULL,
  `quantidade` INT(11) NOT NULL,
  `preco` DECIMAL(10,2) NOT NULL,
  `categoria_codigo` INT(11) NOT NULL,
  PRIMARY KEY (`codproduto`),
  INDEX (`categoria_codigo`),
  CONSTRAINT `fk_produto_categoria1` FOREIGN KEY (`categoria_codigo`) REFERENCES `categoria` (`codigo`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


select *from produto;



-- Tabela de fotos dos produtos
CREATE TABLE IF NOT EXISTS `foto` (
  `codigo` INT(11) NOT NULL AUTO_INCREMENT,
  `imagem` VARCHAR(255) NULL DEFAULT NULL,
  PRIMARY KEY (`codigo`),
  CONSTRAINT `fk_foto_produto1` FOREIGN KEY (`codigo`) REFERENCES `produto` (`codproduto`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


select *from usuarios;
-- Tabela de log
CREATE TABLE IF NOT EXISTS `log` (
  `idlog` INT(11) NOT NULL AUTO_INCREMENT,
  `login` VARCHAR(50) NOT NULL,
  `nome` VARCHAR(100) NOT NULL,
  `cpf` VARCHAR(14) NOT NULL,
  `data_log` DATE NOT NULL,
  `hora_log` TIME NOT NULL,
  `status` VARCHAR(50) NOT NULL,
  `usuarios_idusuario` INT(11) NOT NULL,
  PRIMARY KEY (`idlog`),
  INDEX (`usuarios_idusuario`),
  CONSTRAINT `log_ibfk_1` FOREIGN KEY (`usuarios_idusuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


ALTER TABLE log
MODIFY COLUMN nome VARCHAR(100) NULL,
MODIFY COLUMN cpf VARCHAR(14) NULL,
MODIFY COLUMN tipo_usuario VARCHAR(20) NULL,
MODIFY COLUMN usuarios_idusuario INT NULL;



ALTER TABLE log
ADD COLUMN tipo_usuario VARCHAR(20) NULL DEFAULT NULL;


-- Tabela de nota fiscal
CREATE TABLE IF NOT EXISTS `nota_fiscal` (
  `numero` INT(11) NOT NULL AUTO_INCREMENT,
  `data_emissao` DATE NOT NULL,
  PRIMARY KEY (`numero`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

-- Tabela de pagamento
CREATE TABLE IF NOT EXISTS `pagamento` (
  `codigo` INT(11) NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(45) NOT NULL,
  `taxa_juros` INT(11) NOT NULL,
  `tipo` VARCHAR(45) NOT NULL,
  PRIMARY KEY (`codigo`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
