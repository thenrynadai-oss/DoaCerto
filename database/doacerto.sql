-- ==========================================================
-- BANCO DE DADOS: DoaCerto (Guarulhos - SP)
-- Sprint 2 - PHP 8 + PDO + MySQL
-- ==========================================================

CREATE DATABASE IF NOT EXISTS doacerto
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE doacerto;

CREATE TABLE IF NOT EXISTS admins (
  id_admin INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
  id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  bairro VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS instituicoes (
  id_instituicao INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_admin_responsavel INT UNSIGNED NULL,
  nome VARCHAR(255) NOT NULL,
  cnpj VARCHAR(30) NOT NULL,
  responsavel VARCHAR(150) NOT NULL DEFAULT 'Responsável',
  email VARCHAR(150) NOT NULL DEFAULT 'contato@instituicao.org',
  descricao TEXT NOT NULL,
  endereco VARCHAR(255) NOT NULL,
  bairro VARCHAR(120) NOT NULL,
  horarios_recebimento VARCHAR(255) NOT NULL,
  contato VARCHAR(255) NOT NULL,
  status_aprovacao ENUM('pendente', 'aprovada', 'recusada') NOT NULL DEFAULT 'pendente',
  data_envio VARCHAR(40) NOT NULL DEFAULT '15/Nov',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_inst_admin FOREIGN KEY (id_admin_responsavel) REFERENCES admins(id_admin) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS necessidades (
  id_necessidade INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_instituicao INT UNSIGNED NOT NULL,
  item VARCHAR(255) NOT NULL,
  categoria VARCHAR(100) NOT NULL,
  quantidade INT UNSIGNED NOT NULL,
  quantidade_recebida INT UNSIGNED NOT NULL DEFAULT 0,
  prioridade ENUM('Baixa', 'Média', 'Alta', 'Urgente') NOT NULL DEFAULT 'Média',
  prazo VARCHAR(100) NULL,
  status ENUM('aberta', 'encerrada') NOT NULL DEFAULT 'aberta',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_nec_inst FOREIGN KEY (id_instituicao) REFERENCES instituicoes(id_instituicao) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS intencoes_doacao (
  id_intencao INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT UNSIGNED NOT NULL,
  id_necessidade INT UNSIGNED NOT NULL,
  doador_nome VARCHAR(150) NOT NULL DEFAULT 'Doador',
  quantidade INT UNSIGNED NOT NULL,
  mensagem VARCHAR(255) NULL,
  data_agendamento DATETIME NOT NULL,
  horario_faixa VARCHAR(60) NOT NULL DEFAULT '14:00 - 16:00',
  status VARCHAR(50) NOT NULL DEFAULT 'Aguardando Entrega',
  recibo_emitido TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_int_usuario FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE RESTRICT,
  CONSTRAINT fk_int_necessidade FOREIGN KEY (id_necessidade) REFERENCES necessidades(id_necessidade) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Senha padrão de teste para todos: 123456
INSERT INTO admins (nome, email, senha) VALUES
('Administrador ENIAC', 'admin@doacerto.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO usuarios (nome, email, senha, bairro) VALUES
('Jonattas Henrique', 'doador@doacerto.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Centro'),
('Henrique de Nadai', 'henrique@doacerto.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Vila Galvão');

INSERT INTO instituicoes
(id_admin_responsavel, nome, cnpj, responsavel, email, descricao, endereco, bairro, horarios_recebimento, contato, status_aprovacao, data_envio)
VALUES
(1, 'Asilo São Vicente de Paulo', '12.345.678/0001-99', 'Carlos Alberto', 'asilo@doacerto.org',
 'Instituição dedicada ao acolhimento, cuidado diário e bem-estar de idosos em Guarulhos.',
 'Rua Principal, 123 - Centro, Guarulhos', 'Centro', 'Seg a Sex, 08h às 17h', '(11) 2408-1000', 'aprovada', '10/Nov'),

(1, 'Casa Esperança', '23.456.789/0001-12', 'Ana Paula', 'casaesperanca@doacerto.org',
 'Projeto social que oferece apoio alimentar e atividades educativas para crianças e famílias em vulnerabilidade.',
 'Av. Jurema, 450 - Pimentas, Guarulhos', 'Pimentas', 'Seg a Sáb, 09h às 18h', '(11) 2484-2000', 'aprovada', '11/Nov'),

(1, 'Lar dos Idosos', '34.567.890/0001-34', 'Maria da Silva', 'contato@lardosidosos.org',
 'Casa de repouso comunitária focada em assistência integral e qualidade de vida na terceira idade.',
 'Rua da Esperança, 45 - Centro, Guarulhos', 'Centro', 'Seg a Sex, 09h às 17h', '(11) 99999-0000', 'pendente', '15/Nov'),

(1, 'Casa do Caminho', '45.678.901/0001-56', 'José Carlos', 'contato@casadocaminho.org',
 'Acolhimento comunitário e distribuição de kits de higiene e cestas básicas em Pimentas.',
 'Rua das Flores, 210 - Pimentas, Guarulhos', 'Pimentas', 'Seg a Sex, 08h às 16h', '(11) 98888-1111', 'pendente', '18/Nov'),

(1, 'Amor ao Próximo', '56.789.012/0001-78', 'Fernanda Lima', 'contato@amoraoproximo.org',
 'Apoio social a famílias carentes com arrecadação de alimentos, roupas e itens básicos.',
 'Av. Tiradentes, 890 - Centro, Guarulhos', 'Centro', 'Ter a Sáb, 09h às 16h', '(11) 97777-2222', 'pendente', '20/Nov');

INSERT INTO necessidades (id_instituicao, item, categoria, quantidade, quantidade_recebida, prioridade, prazo, status) VALUES
(1, 'Alimentos Não Perecíveis', 'Alimentos', 100, 80, 'Alta', '22/12/2026', 'aberta'),
(1, 'Sabonete e Pasta de Dente', 'Higiene', 100, 60, 'Urgente', '25/12/2026', 'aberta'),
(2, 'Leite Integral', 'Alimentos', 50, 30, 'Urgente', '18/12/2026', 'aberta'),
(2, 'Agasalhos e Cobertores', 'Roupas', 40, 15, 'Média', '30/12/2026', 'aberta'),
(3, 'Fralda Geriátrica G', 'Higiene', 100, 45, 'Urgente', '20/12/2026', 'aberta');

INSERT INTO intencoes_doacao
(id_usuario, id_necessidade, doador_nome, quantidade, mensagem, data_agendamento, horario_faixa, status, recibo_emitido)
VALUES
(1, 3, 'Jonattas Henrique', 10, 'Quero levar fraldas e leite.', '2026-11-18 14:00:00', '14:00 - 16:00', 'Concluído', 1),
(1, 2, 'Jonattas Henrique', 6, 'Entrega no período da manhã.', '2026-11-24 10:00:00', '10:00 - 11:00', 'Em Trânsito', 0),
(1, 1, 'Maria Silva', 10, 'Doação de alimentos.', '2026-11-18 14:00:00', '14:00 - 15:00', 'Aguardando Entrega', 0),
(1, 1, 'João Souza', 15, 'Cesta básica.', '2026-11-19 10:00:00', '10:00 - 11:00', 'Aguardando Entrega', 0);
