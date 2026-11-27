CREATE DATABASE IF NOT EXISTS roboteen
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE roboteen;

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    tipo_usuario ENUM('estudante','professor','administrador') NOT NULL DEFAULT 'estudante',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS modulos (
    id_modulo INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    ordem INT NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS aulas (
    id_aula INT AUTO_INCREMENT PRIMARY KEY,
    id_modulo INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    conteudo LONGTEXT NOT NULL,
    ordem INT NOT NULL DEFAULT 1,
    FOREIGN KEY (id_modulo) REFERENCES modulos(id_modulo)
);

CREATE TABLE IF NOT EXISTS atividades (
    id_atividade INT AUTO_INCREMENT PRIMARY KEY,
    id_aula INT NULL,
    enunciado TEXT NOT NULL,
    alternativa_a VARCHAR(255) NOT NULL,
    alternativa_b VARCHAR(255) NOT NULL,
    alternativa_c VARCHAR(255) NOT NULL,
    resposta_correta CHAR(1) NOT NULL,
    FOREIGN KEY (id_aula) REFERENCES aulas(id_aula)
);

CREATE TABLE IF NOT EXISTS progresso (
    id_progresso INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_atividade INT NOT NULL,
    resposta CHAR(1),
    resultado BOOLEAN NOT NULL DEFAULT FALSE,
    data_realizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_atividade) REFERENCES atividades(id_atividade)
);

CREATE TABLE IF NOT EXISTS pontuacoes (
    id_pontuacao INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    pontos INT NOT NULL DEFAULT 0,
    data_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

INSERT INTO modulos (titulo, descricao, ordem)
SELECT 'Introdução à robótica', 'Conheça os robôs, suas partes e aplicações.', 1
WHERE NOT EXISTS (SELECT 1 FROM modulos WHERE titulo = 'Introdução à robótica');
INSERT INTO modulos (titulo, descricao, ordem)
SELECT 'Conhecendo o Arduino', 'Identifique a placa e os componentes básicos.', 2
WHERE NOT EXISTS (SELECT 1 FROM modulos WHERE titulo = 'Conhecendo o Arduino');
INSERT INTO modulos (titulo, descricao, ordem)
SELECT 'Eletrônica básica', 'Aprenda sobre circuitos e ligações simples.', 3
WHERE NOT EXISTS (SELECT 1 FROM modulos WHERE titulo = 'Eletrônica básica');
INSERT INTO modulos (titulo, descricao, ordem)
SELECT 'Lógica de programação', 'Estude sequência, variáveis, condições e repetições.', 4
WHERE NOT EXISTS (SELECT 1 FROM modulos WHERE titulo = 'Lógica de programação');
INSERT INTO modulos (titulo, descricao, ordem)
SELECT 'Projetos práticos', 'Construa projetos introdutórios com Arduino.', 5
WHERE NOT EXISTS (SELECT 1 FROM modulos WHERE titulo = 'Projetos práticos');
