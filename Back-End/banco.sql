-- Banco do projeto juridico
-- ATENCAO: este script apaga e cria o banco de novo
DROP DATABASE IF EXISTS juridico;
CREATE DATABASE juridico CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE juridico;
SET NAMES utf8mb4;

-- 1) clientes
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NULL,
    telefone VARCHAR(20) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) advogados
CREATE TABLE advogados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    oab VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(150) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3) usuarios (login)
-- Relacionamento UM PARA UM: cada usuario e um advogado, e cada advogado tem no maximo um usuario
-- (o UNIQUE no advogado_id e o que garante o um para um)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    token VARCHAR(64) NULL,
    advogado_id INT NOT NULL UNIQUE,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuarios_advogados FOREIGN KEY (advogado_id) REFERENCES advogados(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4) processos (um cliente tem varios processos)
CREATE TABLE processos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_processo VARCHAR(30) NOT NULL UNIQUE,
    cliente_id INT NOT NULL,
    descricao TEXT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Em andamento',
    CONSTRAINT fk_processos_clientes FOREIGN KEY (cliente_id) REFERENCES clientes(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5) processo_advogado
-- Relacionamento MUITOS PARA MUITOS: um processo tem varios advogados e um advogado tem varios processos
CREATE TABLE processo_advogado (
    processo_id INT NOT NULL,
    advogado_id INT NOT NULL,
    PRIMARY KEY (processo_id, advogado_id),
    CONSTRAINT fk_pa_processo FOREIGN KEY (processo_id) REFERENCES processos(id) ON DELETE CASCADE,
    CONSTRAINT fk_pa_advogado FOREIGN KEY (advogado_id) REFERENCES advogados(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6) audiencias (um processo tem varias audiencias)
CREATE TABLE audiencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    processo_id INT NOT NULL,
    vara VARCHAR(100) NOT NULL,
    tipo VARCHAR(50) NOT NULL,
    data_audiencia DATE NOT NULL,
    hora TIME NOT NULL,
    CONSTRAINT fk_audiencias_processos FOREIGN KEY (processo_id) REFERENCES processos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Dados de exemplo
INSERT INTO clientes (nome, email, telefone) VALUES
('Pedro Henrique', 'pedro@email.com', '(18) 99999-1111'),
('Jose Pedro', 'jose@email.com', '(18) 99999-2222');

INSERT INTO advogados (nome, oab, email) VALUES
('Ana Souza', 'SP 123456', 'ana@juridico.com'),
('Carlos Lima', 'SP 654321', 'carlos@juridico.com');

-- usuario: admin@juridico.com / senha: 123456
INSERT INTO usuarios (nome, email, senha_hash, advogado_id) VALUES
('Ana Souza', 'admin@juridico.com', '$2y$10$07D95R5ygEY2vFFxvkfyCuaL1WLDLE89rXKeFaoSKQj5uIAAmkCeq', 1);

INSERT INTO processos (numero_processo, cliente_id, descricao, status) VALUES
('0001234-56.2026.8.26.0032', 1, 'Acao de cobranca', 'Em andamento'),
('0005678-90.2026.8.26.0032', 2, 'Reclamacao trabalhista', 'Em andamento');

INSERT INTO processo_advogado (processo_id, advogado_id) VALUES
(1, 1), (1, 2), (2, 2);

INSERT INTO audiencias (processo_id, vara, tipo, data_audiencia, hora) VALUES
(1, '1ª Vara Cível de Araçatuba', 'Instrução e Julgamento', '2026-11-20', '14:00:00'),
(2, '2ª Vara do Trabalho de Araçatuba', 'Conciliação', '2026-12-05', '09:30:00');
