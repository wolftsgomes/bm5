-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 20, 2026 at 11:46 PM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "-04:00"; -- Fuso horário de Cuiabá
SET FOREIGN_KEY_CHECKS = 0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bm5_ccsbm_sistema`
-- Nome sugerido: bm5_ccsbm_sistema (você pode alterar conforme necessário)
--
CREATE DATABASE IF NOT EXISTS `bm5_ccsbm_sistema` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bm5_ccsbm_sistema`;

-- =====================================================
-- TABELA: usuarios
-- =====================================================
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('master','admin','usuario') DEFAULT 'usuario',
  `cargo` varchar(100) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `assinatura_hash` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `ativo` tinyint(1) DEFAULT 1,
  `ultimo_acesso` timestamp NULL DEFAULT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  `atualizado_por` int(11) DEFAULT NULL,
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `criado_por` (`criado_por`),
  KEY `atualizado_por` (`atualizado_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers para usuários
--
DELIMITER $$
CREATE TRIGGER `usuarios_insert_log` AFTER INSERT ON `usuarios`
FOR EACH ROW
BEGIN
    INSERT INTO logs_sistema (usuario_id, acao, descricao, ip_address) 
    VALUES (NEW.id, 'criar_usuario', CONCAT('Usuário criado: ', NEW.nome), 'system');
END$$
DELIMITER ;

-- =====================================================
-- TABELA: configuracoes
-- =====================================================
CREATE TABLE `configuracoes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `chave` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL,
  `tipo` enum('texto','numero','booleano','lista','json') DEFAULT 'texto',
  `descricao` text DEFAULT NULL,
  `modulo` varchar(50) DEFAULT 'geral',
  `ordem` int(11) DEFAULT 0,
  `modificado_por` int(11) DEFAULT NULL,
  `modificado_em` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `chave` (`chave`),
  KEY `modificado_por` (`modificado_por`),
  KEY `modulo` (`modulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: logs_sistema
-- =====================================================
CREATE TABLE `logs_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) DEFAULT NULL,
  `acao` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `modulo` varchar(50) DEFAULT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `dados_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_anteriores`)),
  `dados_novos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_novos`)),
  `data_hora` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `acao` (`acao`),
  KEY `modulo` (`modulo`),
  KEY `data_hora` (`data_hora`),
  KEY `registro_id` (`registro_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: modulos_sistema
-- =====================================================
CREATE TABLE `modulos_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `nivel_acesso` varchar(100) DEFAULT 'todos',
  `status` enum('ativo','inativo','desenvolvimento') DEFAULT 'desenvolvimento',
  `url` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: eventos (Módulo Eventos)
-- =====================================================
CREATE TABLE `eventos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(200) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `data` date NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_termino` time NOT NULL,
  `local` varchar(200) NOT NULL,
  `municipio` varchar(100) NOT NULL,
  `comandante_responsavel` varchar(150) NOT NULL,
  `responsavel_preenchimento` varchar(150) DEFAULT NULL,
  `publico_estimado` varchar(50) NOT NULL,
  `responsavel_cerimonial` varchar(150) DEFAULT NULL,
  `autoridades` enum('Sim','Não') DEFAULT 'Não',
  `apoio_necessario` text DEFAULT NULL,
  `informacoes_adicionais` text DEFAULT NULL,
  `status` enum('planejado','agendado','realizado','cancelado','reagendado') DEFAULT 'planejado',
  `ubm` varchar(50) DEFAULT NULL,
  `ubm_responsavel` varchar(100) DEFAULT NULL,
  `responsavel_cerimonial_tipo` enum('propria_ubm','bm5_ccsbm','secom_prefeitura','secom_estado','outro') DEFAULT 'propria_ubm',
  `responsavel_cerimonial_outro` varchar(200) DEFAULT NULL,
  `precisa_apoio` tinyint(1) DEFAULT 0,
  `apoio_outro` varchar(200) DEFAULT NULL,
  `criado_por` int(11) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  `atualizado_por` int(11) DEFAULT NULL,
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `criado_por` (`criado_por`),
  KEY `atualizado_por` (`atualizado_por`),
  KEY `idx_eventos_data` (`data`),
  KEY `idx_eventos_status` (`status`),
  KEY `idx_eventos_tipo` (`tipo`),
  KEY `idx_eventos_municipio` (`municipio`),
  KEY `idx_eventos_ubm` (`ubm`),
  KEY `idx_eventos_data_status` (`data`, `status`),
  FULLTEXT KEY `idx_eventos_busca` (`nome`, `local`, `municipio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: historico_status_eventos
-- =====================================================
CREATE TABLE `historico_status_eventos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `evento_id` int(11) NOT NULL,
  `status_anterior` varchar(50) DEFAULT NULL,
  `status_novo` varchar(50) NOT NULL,
  `observacao` text DEFAULT NULL,
  `assinatura_senha` varchar(255) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_alteracao` timestamp NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `evento_id` (`evento_id`),
  KEY `usuario_id` (`usuario_id`),
  KEY `idx_historico_data` (`data_alteracao`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABELA: modulos_em_desenvolvimento (para os menus futuros)
-- =====================================================
CREATE TABLE `modulos_em_desenvolvimento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `modulo` varchar(50) NOT NULL,
  `descricao` text DEFAULT NULL,
  `previsao_lancamento` date DEFAULT NULL,
  `responsavel` varchar(100) DEFAULT NULL,
  `status` enum('planejado','em_desenvolvimento','teste','concluido') DEFAULT 'planejado',
  `progresso` int(11) DEFAULT 0,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `modulo` (`modulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERÇÃO DOS DADOS INICIAIS
-- =====================================================

-- Inserir usuários padrão (senhas: 123456)
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `cargo`, `assinatura_hash`, `ativo`, `criado_em`) VALUES
(1, 'Administrador Master', 'master@sistema.com', '$2y$10$PC/x95fNc6QlFnIo6wR5I.0hhExzKR4GQIn1FrCX4Tw4Tf56EzoTS', 'master', 'Coordenador Geral', '12345678', 1, '2026-02-15 01:49:43'),
(2, 'Administrador Geral', 'admin@sistema.com', '$2y$10$Kv5KAhV778gu./qw96KIIueVmwbMEja8S8lWgNkhUukCduWLNymcq', 'admin', 'Supervisor', NULL, 1, '2026-02-15 01:49:43'),
(3, 'Usuário Comum', 'usuario@sistema.com', '$2y$10$U0u/Gl8H9PYfvzjvPuDQC.oQj8hHTQQ9aZ8DlXo8SZXhx1RYT828e', 'usuario', 'Auxiliar', NULL, 1, '2026-02-15 01:49:43'),
(5, 'POLIANA KEILA CÂNDIDO SOBRINHO SIMÕES', 'poliana@cbm.mt.gov.br', '$2y$10$yhi9LSvoJLkaKpHavP6d5esYwmn1V4M7naR/E6PPhXgKiZwQYe.oO', 'master', 'TEN CEL BM', NULL, 1, '2026-02-15 02:29:52'),
(6, 'WOLF TARIK SOUZA GOMES', 'wolftsgomes@gmail.com', '$2y$10$bRNNvSF.pFTUSToy8o690uGDZsHKjYgz99wZU4MPtucHGCS3.fLKm', 'master', 'CAP BM', NULL, 1, '2026-02-15 03:17:44'),
(7, 'CLELSON MACHADO DE OLIVEIRA', 'clelsonmachado@hotmail.com', '$2y$10$JR0q2Sq8mkcZYZe4w7gOUOHiwQg.4RYLAsXKspF4L16wG4Bx0IjDW', 'master', '2° TEN BM', NULL, 1, '2026-02-15 03:19:06'),
(8, 'LUDMYLLA BIANCHINI', 'ludmylla_bianchini@hotmail.com', '$2y$10$92.7KzpzjopETFFHZIHpx.ccEpdBusYgBhHgdhvQt9CnWw7CiOpVG', 'usuario', '2° TEN BM', NULL, 1, '2026-02-15 03:20:53'),
(9, 'INGRID HELENA ROCHA CAVALCANTE', 'ingridcavalcantebm@gmail.com', '$2y$10$lJu.aeSd3bUsVkywjzmrU.Y1fMyKrUUWhCWb03RePlozQYDrf4ERG', 'usuario', 'CAP BM', NULL, 1, '2026-02-15 03:21:46'),
(10, 'HECTOR LOPES DE OLIVEIRA', 'hector@cbm.com', '$2y$10$X3SBq1h1pL2G026ywfDjI.H3NarWG6P8nqxA07bah7d7bdh67Fhiu', 'usuario', '2° TEN BM', NULL, 1, '2026-02-15 03:23:14'),
(11, 'RAYLANDER LARA DO PRADO', 'raylander.prado@gmail.com', '$2y$10$F0234ehp0Id4xVVNeYPu6OjE9sVkmp/YvtbM0kKiJrTjVSkS07rNa', 'usuario', 'CB BM', NULL, 1, '2026-02-15 03:23:58'),
(12, 'THARIK ELTON TORTORELLI NUNES', 'tharik.br@gmail.com', '$2y$10$Qx/sgpL3R7bEGVjgEqzoWebgeD/jZvJcDehjtqYY6PKcd7zPznsa.', 'usuario', 'SD BM', NULL, 1, '2026-02-15 03:24:52'),
(13, 'KARINE MIRANDA DE PAULA', 'karine_miranda@hotmail.com', '$2y$10$tFmCx8y6CVo57LltB9s.1.E7Y6RJjAJglxU/kfFdqEaXvlCmYJ7Ri', 'usuario', 'SD BM', NULL, 1, '2026-02-15 03:25:44'),
(14, 'LUCAS FERNANDO BARROS', 'lucasfbarros@hotmail.com', '$2y$10$WjWUjOeadOpUJcR7YGeuUeGC16UHJOxbDGWcOAjN40ozjJEJoRUJy', 'usuario', 'SD BM', NULL, 1, '2026-02-15 03:26:28'),
(15, 'MARCELO AUGUSTO NOVAIS RIBEIRO', 'marceloaugusto678@gmail.com', '$2y$10$9aDwkN3K1.ClWcE8YogxZ.T2LSeqj8NBnxlubIKTdecZsLwAeP/Lu', 'usuario', 'SD BM', NULL, 1, '2026-02-15 04:00:01');

-- Inserir módulos do sistema
INSERT INTO `modulos_sistema` (`nome`, `titulo`, `icone`, `descricao`, `ordem`, `nivel_acesso`, `status`) VALUES
('dashboard', 'Dashboard Principal', 'chart-pie', 'Visão geral do sistema', 1, 'todos', 'ativo'),
('eventos', 'Eventos', 'calendar-alt', 'Gerenciamento de eventos institucionais', 2, 'todos', 'ativo'),
('jornalismo', 'Jornalismo', 'newspaper', 'Gestão de conteúdo jornalístico', 3, 'todos', 'desenvolvimento'),
('marketing', 'Marketing', 'bullhorn', 'Campanhas e materiais de marketing', 4, 'todos', 'desenvolvimento'),
('aniversario', 'Aniversário', 'birthday-cake', 'Gestão de aniversariantes', 5, 'todos', 'desenvolvimento'),
('contratos', 'Contratos', 'file-signature', 'Contratos e convênios', 6, 'admin,master', 'desenvolvimento'),
('atribuicoes', 'Atribuições', 'tasks', 'Atribuições e tarefas da equipe', 7, 'todos', 'desenvolvimento'),
('checklist', 'Checklist', 'check-square', 'Listas de verificação', 8, 'todos', 'desenvolvimento'),
('cautela', 'Cautela', 'clipboard-list', 'Controle de materiais e equipamentos', 9, 'admin,master', 'desenvolvimento'),
('cerimonial', 'Cerimonial', 'users', 'Gestão de cerimonial', 10, 'todos', 'desenvolvimento'),
('apresentacao', 'Apresentação', 'tv', 'Modo apresentação com dashboards', 11, 'todos', 'desenvolvimento'),
('gestao', 'Gestão', 'cogs', 'Configurações avançadas', 12, 'master', 'desenvolvimento'),
('perfil', 'Meu Perfil', 'user', 'Perfil do usuário', 13, 'todos', 'ativo');

-- Inserir configurações do sistema
INSERT INTO `configuracoes` (`chave`, `valor`, `tipo`, `descricao`, `modulo`) VALUES
('sistema_nome', 'BM-5 CCSBM - Sistema Integrado', 'texto', 'Nome do sistema', 'geral'),
('sistema_sigla', 'BM-5', 'texto', 'Sigla do sistema', 'geral'),
('itens_por_pagina', '10', 'numero', 'Quantidade de itens por página', 'geral'),
('formato_data', 'd/m/Y', 'texto', 'Formato de data padrão', 'geral'),
('formato_hora', 'H:i', 'texto', 'Formato de hora padrão', 'geral'),
('permite_upload_massa', '1', 'booleano', 'Permite upload de eventos em massa', 'eventos'),
('tipos_evento_padrao', 'Solenidade Militar,Formatura,Evento Esportivo,Ação Social / Comunitária,Evento Educacional,Evento Comemorativo,Audiência Pública,Outro', 'lista', 'Tipos de evento disponíveis', 'eventos'),
('niveis_acesso', 'master,admin,usuario', 'lista', 'Níveis de acesso do sistema', 'geral'),
('timeout_sessao', '30', 'numero', 'Tempo de timeout da sessão em minutos', 'geral'),
('max_upload_tamanho', '10', 'numero', 'Tamanho máximo de upload em MB', 'geral'),
('modo_apresentacao_tempo', '30', 'numero', 'Tempo em segundos para cada slide na apresentação', 'apresentacao'),
('cores_primaria', '#e74c3c', 'texto', 'Cor primária do sistema', 'geral'),
('cores_secundaria', '#3498db', 'texto', 'Cor secundária do sistema', 'geral'),
('cores_escura', '#2c3e50', 'texto', 'Cor escura do sistema', 'geral');

-- Inserir eventos de exemplo
INSERT INTO `eventos` (`id`, `nome`, `tipo`, `data`, `hora_inicio`, `hora_termino`, `local`, `municipio`, `comandante_responsavel`, `publico_estimado`, `autoridades`, `apoio_necessario`, `status`, `ubm`, `responsavel_cerimonial_tipo`, `precisa_apoio`, `criado_por`, `criado_em`) VALUES
(9, 'INAUGURAÇÃO 6º NBM', 'Solenidade Militar', '2026-02-15', '08:30:00', '10:30:00', '6º NBM', 'Canarana', 'Ten Cel Neto', 'De 151 a 300 pessoas', 'Sim', 'Não necessita de apoio', 'realizado', '6º NBM', 'secom_prefeitura', 0, 6, '2026-02-15 12:49:53'),
(10, 'Entrega de viaturas e ativação do serviço médico avançado em Várzea Grande', 'Solenidade Militar', '2026-02-11', '16:30:00', '17:30:00', 'Parque Bernardo Bernek, Av. Governador Júlio Campos, SN', 'Várzea Grande', 'TEN CEL BM Souza', 'De 151 a 300 pessoas', 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', 'realizado', '2º BBM', 'bm5_ccsbm', 1, 6, '2026-02-15 13:14:39'),
(11, 'Transmissão de cargos de Diretorias', 'Solenidade Militar', '2026-02-05', '14:00:00', '15:00:00', 'Comando Geral do CBMMT', 'Cuiabá', 'CAP BM Cavalcante', 'Até 50 pessoas', 'Não', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', 'realizado', 'QCG', 'bm5_ccsbm', 1, 6, '2026-02-15 13:22:33'),
(12, 'Café da manhã dos veteranos', 'Solenidade Militar', '2026-02-20', '08:00:00', '12:00:00', 'QCG', 'Cuiabá', 'CCSBM', 'De 51 a 150 pessoas', 'Não', 'Cerimonial,Cobertura fotográfica', 'agendado', 'QCG', 'bm5_ccsbm', 1, 15, '2026-02-19 12:55:28'),
(13, 'PASSAGEM DE COMANDO 2° BBM', 'Solenidade Militar', '2026-02-26', '09:00:00', '11:00:00', 'AUDITÓRIO DO SENAI VG', 'VARZEA GRANDE', 'MAJ RODRIGO', 'De 51 a 150 pessoas', 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', 'planejado', '2° BBM', 'bm5_ccsbm', 1, 6, '2026-02-19 21:40:12'),
(14, 'PASSAGEM DE COMANDO BEA', 'Solenidade Militar', '2026-02-26', '16:30:00', '18:00:00', 'BEA', 'CUIABÁ', 'DOP', 'De 51 a 150 pessoas', 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite', 'planejado', 'BEA', 'bm5_ccsbm', 1, 7, '2026-02-20 17:46:07'),
(15, 'PASSAGEM DE COMANDO 1° BBM', 'Solenidade Militar', '2026-02-27', '09:00:00', '11:00:00', '1° BBM', 'CUIABÁ', 'DOP', 'De 51 a 150 pessoas', 'Não', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite', 'planejado', '1° BBM', 'bm5_ccsbm', 1, 7, '2026-02-20 17:51:36');

-- Reset da sequência de auto_increment para eventos
SELECT setval('eventos_id_seq', (SELECT MAX(id) FROM eventos));

-- Inserir histórico de status dos eventos
INSERT INTO `historico_status_eventos` (`id`, `evento_id`, `status_anterior`, `status_novo`, `observacao`, `assinatura_senha`, `usuario_id`, `data_alteracao`, `ip_address`, `user_agent`) VALUES
(11, 9, 'N/A', 'planejado', 'Evento criado', '', 6, '2026-02-15 12:49:53', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(12, 10, 'N/A', 'planejado', 'Evento criado', '', 6, '2026-02-15 13:14:39', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(13, 9, 'planejado', 'realizado', '', '', 6, '2026-02-15 13:15:34', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(14, 10, 'planejado', 'realizado', '', '', 6, '2026-02-15 13:15:53', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(15, 11, 'N/A', 'planejado', 'Evento criado', '', 6, '2026-02-15 13:22:33', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(16, 11, 'planejado', 'realizado', '', '', 6, '2026-02-15 13:23:10', '2804:18:189f:feed:1894:6a4a:994a:5ff3', 'Mozilla/5.0'),
(17, 12, 'N/A', 'planejado', 'Evento criado', '', 15, '2026-02-19 12:55:28', '177.174.239.127', 'Mozilla/5.0'),
(18, 12, 'planejado', 'agendado', 'Conforme informado verbalmente pelo CEL Rony ...', '', 13, '2026-02-19 16:38:33', '177.174.234.212', 'Mozilla/5.0'),
(19, 13, 'N/A', 'planejado', 'Evento criado', '', 6, '2026-02-19 21:40:12', '2804:18:1899:ff7e:e4fb:aed3:ca76:df3b', 'Mozilla/5.0'),
(20, 14, 'N/A', 'planejado', 'Evento criado', '', 7, '2026-02-20 17:46:07', '2804:18:1895:7687:1c2d:6eca:5681:d9d1', 'Mozilla/5.0'),
(21, 15, 'N/A', 'planejado', 'Evento criado', '', 7, '2026-02-20 17:51:36', '2804:18:1895:7687:1c2d:6eca:5681:d9d1', 'Mozilla/5.0');

-- Inserir módulos em desenvolvimento
INSERT INTO `modulos_em_desenvolvimento` (`modulo`, `descricao`, `previsao_lancamento`, `responsavel`, `status`, `progresso`) VALUES
('jornalismo', 'Módulo para gestão de conteúdo jornalístico', '2026-03-15', 'Equipe de Desenvolvimento', 'em_desenvolvimento', 25),
('marketing', 'Gestão de campanhas e materiais de marketing', '2026-03-30', 'Equipe de Desenvolvimento', 'planejado', 10),
('aniversario', 'Controle de aniversariantes e eventos', '2026-03-20', 'Equipe de Desenvolvimento', 'em_desenvolvimento', 30),
('contratos', 'Gestão de contratos e convênios', '2026-04-15', 'Equipe de Desenvolvimento', 'planejado', 5),
('atribuicoes', 'Sistema de tarefas e atribuições', '2026-03-25', 'Equipe de Desenvolvimento', 'em_desenvolvimento', 40),
('checklist', 'Checklists personalizados', '2026-04-01', 'Equipe de Desenvolvimento', 'planejado', 15),
('cautela', 'Controle de materiais e equipamentos', '2026-04-10', 'Equipe de Desenvolvimento', 'planejado', 20),
('cerimonial', 'Gestão completa de cerimonial', '2026-03-10', 'Equipe de Desenvolvimento', 'em_desenvolvimento', 60),
('apresentacao', 'Modo apresentação com dashboards dinâmicos', '2026-02-28', 'Equipe de Desenvolvimento', 'teste', 90),
('gestao', 'Configurações avançadas do sistema', '2026-03-05', 'Equipe de Desenvolvimento', 'em_desenvolvimento', 70);

-- =====================================================
-- CRIAÇÃO DAS FOREIGN KEYS
-- =====================================================

-- Adicionar constraints para usuários
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_criado_por_fk` FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `usuarios_atualizado_por_fk` FOREIGN KEY (`atualizado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

-- Adicionar constraints para configurações
ALTER TABLE `configuracoes`
  ADD CONSTRAINT `configuracoes_modificado_por_fk` FOREIGN KEY (`modificado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

-- Adicionar constraints para logs
ALTER TABLE `logs_sistema`
  ADD CONSTRAINT `logs_sistema_usuario_id_fk` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

-- Adicionar constraints para eventos
ALTER TABLE `eventos`
  ADD CONSTRAINT `eventos_criado_por_fk` FOREIGN KEY (`criado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `eventos_atualizado_por_fk` FOREIGN KEY (`atualizado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;

-- Adicionar constraints para histórico de status
ALTER TABLE `historico_status_eventos`
  ADD CONSTRAINT `historico_status_evento_id_fk` FOREIGN KEY (`evento_id`) REFERENCES `eventos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historico_status_usuario_id_fk` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

-- =====================================================
-- CRIAÇÃO DE VIEWS ÚTEIS
-- =====================================================

-- View para estatísticas rápidas de eventos
CREATE OR REPLACE VIEW view_estatisticas_eventos AS
SELECT
    COUNT(*) as total_eventos,
    COUNT(CASE WHEN data >= CURDATE() THEN 1 END) as eventos_futuros,
    COUNT(CASE WHEN data = CURDATE() THEN 1 END) as eventos_hoje,
    COUNT(CASE WHEN status = 'realizado' THEN 1 END) as eventos_realizados,
    COUNT(CASE WHEN status = 'planejado' THEN 1 END) as eventos_planejados,
    COUNT(CASE WHEN status = 'agendado' THEN 1 END) as eventos_agendados,
    COUNT(CASE WHEN status = 'cancelado' THEN 1 END) as eventos_cancelados,
    COUNT(CASE WHEN precisa_apoio = 1 THEN 1 END) as eventos_com_apoio
FROM eventos;

-- View para eventos por tipo
CREATE OR REPLACE VIEW view_eventos_por_tipo AS
SELECT
    tipo,
    COUNT(*) as quantidade,
    COUNT(CASE WHEN data >= CURDATE() THEN 1 END) as futuros,
    COUNT(CASE WHEN data < CURDATE() THEN 1 END) as passados
FROM eventos
GROUP BY tipo
ORDER BY quantidade DESC;

-- View para eventos por mês
CREATE OR REPLACE VIEW view_eventos_por_mes AS
SELECT
    YEAR(data) as ano,
    MONTH(data) as mes,
    COUNT(*) as quantidade
FROM eventos
GROUP BY YEAR(data), MONTH(data)
ORDER BY ano DESC, mes DESC;

-- =====================================================
-- CRIAÇÃO DE PROCEDURES
-- =====================================================

DELIMITER $$

-- Procedure para registrar log
CREATE PROCEDURE sp_registrar_log(
    IN p_usuario_id INT,
    IN p_acao VARCHAR(100),
    IN p_descricao TEXT,
    IN p_modulo VARCHAR(50),
    IN p_registro_id INT
)
BEGIN
    INSERT INTO logs_sistema (usuario_id, acao, descricao, ip_address, user_agent, modulo, registro_id)
    VALUES (p_usuario_id, p_acao, p_descricao, 
            SUBSTRING_INDEX(USER(), '@', -1), 
            'system',
            p_modulo,
            p_registro_id);
END$$

-- Procedure para alterar status de evento com histórico
CREATE PROCEDURE sp_alterar_status_evento(
    IN p_evento_id INT,
    IN p_novo_status VARCHAR(50),
    IN p_observacao TEXT,
    IN p_usuario_id INT,
    IN p_senha VARCHAR(255)
)
BEGIN
    DECLARE v_status_anterior VARCHAR(50);
    
    -- Verificar senha do usuário
    DECLARE v_senha_correta VARCHAR(255);
    SELECT senha INTO v_senha_correta FROM usuarios WHERE id = p_usuario_id;
    
    IF NOT (v_senha_correta IS NOT NULL AND p_senha = 'validado') THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Senha incorreta';
    END IF;
    
    -- Buscar status atual
    SELECT status INTO v_status_anterior FROM eventos WHERE id = p_evento_id;
    
    -- Atualizar evento
    UPDATE eventos 
    SET status = p_novo_status, 
        atualizado_por = p_usuario_id,
        atualizado_em = NOW()
    WHERE id = p_evento_id;
    
    -- Inserir histórico
    INSERT INTO historico_status_eventos (
        evento_id, status_anterior, status_novo, observacao, 
        usuario_id, ip_address, user_agent
    ) VALUES (
        p_evento_id, v_status_anterior, p_novo_status, p_observacao,
        p_usuario_id, SUBSTRING_INDEX(USER(), '@', -1), 'system'
    );
END$$

DELIMITER ;

-- =====================================================
-- CONFIGURAÇÕES FINAIS
-- =====================================================

-- Reset da sequência de auto_increment para todas as tabelas
SELECT setval('configuracoes_id_seq', (SELECT MAX(id) FROM configuracoes));
SELECT setval('logs_sistema_id_seq', (SELECT MAX(id) FROM logs_sistema));
SELECT setval('historico_status_eventos_id_seq', (SELECT MAX(id) FROM historico_status_eventos));
SELECT setval('modulos_sistema_id_seq', (SELECT MAX(id) FROM modulos_sistema));
SELECT setval('modulos_em_desenvolvimento_id_seq', (SELECT MAX(id) FROM modulos_em_desenvolvimento));

-- Commit da transação
COMMIT;

-- Reativar verificações de chave estrangeira
SET FOREIGN_KEY_CHECKS = 1;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;