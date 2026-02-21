-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 21/02/2026 às 07:25
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `bm5_ccsbm_sistema`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `configuracoes`
--

CREATE TABLE `configuracoes` (
  `id` int(11) NOT NULL,
  `chave` varchar(100) NOT NULL,
  `valor` text DEFAULT NULL,
  `tipo` enum('texto','numero','booleano','lista','json') DEFAULT 'texto',
  `descricao` text DEFAULT NULL,
  `modulo` varchar(50) DEFAULT 'geral',
  `ordem` int(11) DEFAULT 0,
  `modificado_por` int(11) DEFAULT NULL,
  `modificado_em` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `configuracoes`
--

INSERT INTO `configuracoes` (`id`, `chave`, `valor`, `tipo`, `descricao`, `modulo`, `ordem`, `modificado_por`, `modificado_em`) VALUES
(1, 'sistema_nome', 'BM-5 CCSBM - Sistema Integrado', 'texto', 'Nome do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(2, 'sistema_sigla', 'BM-5', 'texto', 'Sigla do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(3, 'itens_por_pagina', '10', 'numero', 'Quantidade de itens por página', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(4, 'formato_data', 'd/m/Y', 'texto', 'Formato de data padrão', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(5, 'formato_hora', 'H:i', 'texto', 'Formato de hora padrão', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(6, 'permite_upload_massa', '1', 'booleano', 'Permite upload de eventos em massa', 'eventos', 0, NULL, '2026-02-21 00:50:07'),
(7, 'tipos_evento_padrao', 'Solenidade Militar,Formatura,Evento Esportivo,Ação Social / Comunitária,Evento Educacional,Evento Comemorativo,Audiência Pública,Outro', 'lista', 'Tipos de evento disponíveis', 'eventos', 0, NULL, '2026-02-21 00:50:07'),
(8, 'niveis_acesso', 'master,admin,usuario', 'lista', 'Níveis de acesso do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(9, 'timeout_sessao', '30', 'numero', 'Tempo de timeout da sessão em minutos', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(10, 'max_upload_tamanho', '10', 'numero', 'Tamanho máximo de upload em MB', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(11, 'modo_apresentacao_tempo', '30', 'numero', 'Tempo em segundos para cada slide na apresentação', 'apresentacao', 0, NULL, '2026-02-21 00:50:07'),
(12, 'cores_primaria', '#e74c3c', 'texto', 'Cor primária do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(13, 'cores_secundaria', '#3498db', 'texto', 'Cor secundária do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07'),
(14, 'cores_escura', '#2c3e50', 'texto', 'Cor escura do sistema', 'geral', 0, NULL, '2026-02-21 00:50:07');

-- --------------------------------------------------------

--
-- Estrutura para tabela `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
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
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `eventos`
--

INSERT INTO `eventos` (`id`, `nome`, `tipo`, `data`, `hora_inicio`, `hora_termino`, `local`, `municipio`, `comandante_responsavel`, `responsavel_preenchimento`, `publico_estimado`, `responsavel_cerimonial`, `autoridades`, `apoio_necessario`, `informacoes_adicionais`, `status`, `ubm`, `ubm_responsavel`, `responsavel_cerimonial_tipo`, `responsavel_cerimonial_outro`, `precisa_apoio`, `apoio_outro`, `criado_por`, `criado_em`, `atualizado_por`, `atualizado_em`) VALUES
(9, 'INAUGURAÇÃO 6º NBM', 'Solenidade Militar', '2026-02-15', '08:30:00', '10:30:00', '6º NBM', 'Canarana', 'Ten Cel Neto', NULL, 'De 151 a 300 pessoas', NULL, 'Sim', 'Não necessita de apoio', NULL, 'realizado', '6º NBM', NULL, 'secom_prefeitura', NULL, 0, NULL, 6, '2026-02-15 16:49:53', NULL, NULL),
(10, 'Entrega de viaturas e ativação do serviço médico avançado em Várzea Grande', 'Solenidade Militar', '2026-02-11', '16:30:00', '17:30:00', 'Parque Bernardo Bernek, Av. Governador Júlio Campos, SN', 'Várzea Grande', 'TEN CEL BM Souza', NULL, 'De 151 a 300 pessoas', NULL, 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', NULL, 'realizado', '2º BBM', NULL, 'bm5_ccsbm', NULL, 1, NULL, 6, '2026-02-15 17:14:39', NULL, NULL),
(11, 'Transmissão de cargos de Diretorias', 'Solenidade Militar', '2026-02-05', '14:00:00', '15:00:00', 'Comando Geral do CBMMT', 'Cuiabá', 'CAP BM Cavalcante', NULL, 'Até 50 pessoas', NULL, 'Não', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', NULL, 'realizado', 'QCG', NULL, 'bm5_ccsbm', NULL, 1, NULL, 6, '2026-02-15 17:22:33', NULL, NULL),
(12, 'CAFÉ DA MANHÃ DOS VETERANOS', 'Solenidade Militar', '2026-02-20', '08:00:00', '12:00:00', 'QCG', 'Cuiabá', 'CCSBM', NULL, 'De 51 a 150 pessoas', NULL, 'Não', 'Cerimonial,Cobertura fotográfica', '', 'realizado', 'QCG', NULL, 'bm5_ccsbm', '', 1, NULL, 15, '2026-02-19 16:55:28', 6, '2026-02-21 06:20:05'),
(13, 'PASSAGEM DE COMANDO 2° BBM', 'Solenidade Militar', '2026-02-26', '09:00:00', '11:00:00', 'AUDITÓRIO DO SENAI VG', 'VARZEA GRANDE', 'MAJ RODRIGO', NULL, 'De 51 a 150 pessoas', NULL, 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite,Assessoria de imprensa', NULL, 'planejado', '2° BBM', NULL, 'bm5_ccsbm', NULL, 1, NULL, 6, '2026-02-20 01:40:12', NULL, NULL),
(14, 'PASSAGEM DE COMANDO BEA', 'Solenidade Militar', '2026-02-26', '16:30:00', '18:00:00', 'BEA', 'CUIABÁ', 'DOP', NULL, 'De 51 a 150 pessoas', NULL, 'Sim', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite', NULL, 'planejado', 'BEA', NULL, 'bm5_ccsbm', NULL, 1, NULL, 7, '2026-02-20 21:46:07', NULL, NULL),
(15, 'PASSAGEM DE COMANDO 1° BBM', 'Solenidade Militar', '2026-02-27', '09:00:00', '11:00:00', '1° BBM', 'CUIABÁ', 'DOP', NULL, 'De 51 a 150 pessoas', NULL, 'Não', 'Cerimonial,Divulgação institucional,Cobertura fotográfica,Produção de conteúdo,Confecção de convite', NULL, 'planejado', '1° BBM', NULL, 'bm5_ccsbm', NULL, 1, NULL, 7, '2026-02-20 21:51:36', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `historico_status_eventos`
--

CREATE TABLE `historico_status_eventos` (
  `id` int(11) NOT NULL,
  `evento_id` int(11) NOT NULL,
  `status_anterior` varchar(50) DEFAULT NULL,
  `status_novo` varchar(50) NOT NULL,
  `observacao` text DEFAULT NULL,
  `assinatura_senha` varchar(255) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_alteracao` timestamp NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `historico_status_eventos`
--

INSERT INTO `historico_status_eventos` (`id`, `evento_id`, `status_anterior`, `status_novo`, `observacao`, `assinatura_senha`, `usuario_id`, `data_alteracao`, `ip_address`, `user_agent`) VALUES
(26, 12, 'agendado', 'realizado', '', '', 6, '2026-02-21 06:20:05', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36');

-- --------------------------------------------------------

--
-- Estrutura para tabela `logs_sistema`
--

CREATE TABLE `logs_sistema` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `acao` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `modulo` varchar(50) DEFAULT NULL,
  `registro_id` int(11) DEFAULT NULL,
  `dados_anteriores` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_anteriores`)),
  `dados_novos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`dados_novos`)),
  `data_hora` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `logs_sistema`
--

INSERT INTO `logs_sistema` (`id`, `usuario_id`, `acao`, `descricao`, `ip_address`, `user_agent`, `modulo`, `registro_id`, `dados_anteriores`, `dados_novos`, `data_hora`) VALUES
(1, 1, 'criar_usuario', 'Usuário criado: Administrador Master', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(2, 2, 'criar_usuario', 'Usuário criado: Administrador Geral', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(3, 3, 'criar_usuario', 'Usuário criado: Usuário Comum', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(4, 5, 'criar_usuario', 'Usuário criado: POLIANA KEILA CÂNDIDO SOBRINHO SIMÕES', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(5, 6, 'criar_usuario', 'Usuário criado: WOLF TARIK SOUZA GOMES', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(6, 7, 'criar_usuario', 'Usuário criado: CLELSON MACHADO DE OLIVEIRA', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(7, 8, 'criar_usuario', 'Usuário criado: LUDMYLLA BIANCHINI', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(8, 9, 'criar_usuario', 'Usuário criado: INGRID HELENA ROCHA CAVALCANTE', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(9, 10, 'criar_usuario', 'Usuário criado: HECTOR LOPES DE OLIVEIRA', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(10, 11, 'criar_usuario', 'Usuário criado: RAYLANDER LARA DO PRADO', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(11, 12, 'criar_usuario', 'Usuário criado: THARIK ELTON TORTORELLI NUNES', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(12, 13, 'criar_usuario', 'Usuário criado: KARINE MIRANDA DE PAULA', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(13, 14, 'criar_usuario', 'Usuário criado: LUCAS FERNANDO BARROS', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(14, 15, 'criar_usuario', 'Usuário criado: MARCELO AUGUSTO NOVAIS RIBEIRO', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 00:50:06'),
(58, 1, 'editar_usuario', 'Editou usuário ID: 6', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:09:17'),
(59, 1, 'editar_usuario', 'Editou usuário ID: 5', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:09:36'),
(60, 1, 'editar_usuario', 'Editou usuário ID: 7', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:09:52'),
(61, 1, 'editar_usuario', 'Editou usuário ID: 15', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:10:38'),
(62, 1, 'editar_usuario', 'Editou usuário ID: 14', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:11:00'),
(63, 1, 'editar_usuario', 'Editou usuário ID: 13', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:11:24'),
(64, 1, 'editar_usuario', 'Editou usuário ID: 12', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:11:38'),
(65, 1, 'editar_usuario', 'Editou usuário ID: 11', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:11:55'),
(66, 1, 'editar_usuario', 'Editou usuário ID: 10', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:12:08'),
(67, 1, 'editar_usuario', 'Editou usuário ID: 9', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:12:27'),
(68, 1, 'editar_usuario', 'Editou usuário ID: 8', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:12:42'),
(69, 1, 'editar_usuario', 'Editou usuário ID: 3', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:13:07'),
(70, 1, 'editar_usuario', 'Editou usuário ID: 2', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:13:22'),
(71, 6, 'excluir_usuario', 'Excluiu usuário ID: 3', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:16:59'),
(72, 6, 'excluir_usuario', 'Excluiu usuário ID: 2', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:17:02'),
(73, 6, 'excluir_usuario', 'Excluiu usuário ID: 5', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:17:32'),
(74, 16, 'criar_usuario', 'Usuário criado: POLIANA KEILA CÂNDIDO SOBRINHO SIMÕES', 'system', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:18:04'),
(75, 6, 'criar_usuario', 'Criou usuário: poliana@cbm.mt.gov.br', '::1', NULL, NULL, NULL, NULL, NULL, '2026-02-21 06:18:04');

-- --------------------------------------------------------

--
-- Estrutura para tabela `modulos_em_desenvolvimento`
--

CREATE TABLE `modulos_em_desenvolvimento` (
  `id` int(11) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `descricao` text DEFAULT NULL,
  `previsao_lancamento` date DEFAULT NULL,
  `responsavel` varchar(100) DEFAULT NULL,
  `status` enum('planejado','em_desenvolvimento','teste','concluido') DEFAULT 'planejado',
  `progresso` int(11) DEFAULT 0,
  `criado_em` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `modulos_sistema`
--

CREATE TABLE `modulos_sistema` (
  `id` int(11) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `nivel_acesso` varchar(100) DEFAULT 'todos',
  `status` enum('ativo','inativo','desenvolvimento') DEFAULT 'desenvolvimento',
  `url` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `modulos_sistema`
--

INSERT INTO `modulos_sistema` (`id`, `nome`, `titulo`, `icone`, `descricao`, `ordem`, `nivel_acesso`, `status`, `url`, `criado_em`) VALUES
(1, 'dashboard', 'Dashboard Principal', 'chart-pie', 'Visão geral do sistema', 1, 'todos', 'ativo', NULL, '2026-02-21 00:50:07'),
(2, 'eventos', 'Eventos', 'calendar-alt', 'Gerenciamento de eventos institucionais', 2, 'todos', 'ativo', NULL, '2026-02-21 00:50:07'),
(3, 'jornalismo', 'Jornalismo', 'newspaper', 'Gestão de conteúdo jornalístico', 3, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(4, 'marketing', 'Marketing', 'bullhorn', 'Campanhas e materiais de marketing', 4, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(5, 'aniversario', 'Aniversário', 'birthday-cake', 'Gestão de aniversariantes', 5, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(6, 'contratos', 'Contratos', 'file-signature', 'Contratos e convênios', 6, 'admin,master', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(7, 'atribuicoes', 'Atribuições', 'tasks', 'Atribuições e tarefas da equipe', 7, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(8, 'checklist', 'Checklist', 'check-square', 'Listas de verificação', 8, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(9, 'cautela', 'Cautela', 'clipboard-list', 'Controle de materiais e equipamentos', 9, 'admin,master', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(10, 'cerimonial', 'Cerimonial', 'users', 'Gestão de cerimonial', 10, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(11, 'apresentacao', 'Apresentação', 'tv', 'Modo apresentação com dashboards', 11, 'todos', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(12, 'gestao', 'Gestão', 'cogs', 'Configurações avançadas', 12, 'master', 'desenvolvimento', NULL, '2026-02-21 00:50:07'),
(13, 'perfil', 'Meu Perfil', 'user', 'Perfil do usuário', 13, 'todos', 'ativo', NULL, '2026-02-21 00:50:07'),
(27, 'usuarios', 'Usuários', 'users-cog', 'Gerenciamento de usuários e permissões', 14, 'admin,master', 'ativo', NULL, '2026-02-21 05:57:03');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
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
  `atualizado_em` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `cargo`, `telefone`, `assinatura_hash`, `foto`, `ativo`, `ultimo_acesso`, `criado_por`, `criado_em`, `atualizado_por`, `atualizado_em`) VALUES
(6, 'WOLF TARIK SOUZA GOMES', 'wolftsgomes@gmail.com', '$2y$10$IvAWL6KkMbUxutrEIkB7fuuJ/t4FBXysP5pdVKyqXy0Up10VnuQme', 'master', 'CAP BM', NULL, NULL, NULL, 1, '2026-02-21 06:16:46', NULL, '2026-02-15 07:17:44', NULL, '2026-02-21 06:16:46'),
(7, 'CLELSON MACHADO DE OLIVEIRA', 'clelsonmachado@hotmail.com', '$2y$10$138U4VxuC7ikQNTGgOGXOOamG5tuqumlBi8ygH8whw15aJZ4qpkG6', 'master', '2° TEN BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:19:06', NULL, '2026-02-21 06:09:52'),
(8, 'LUDMYLLA BIANCHINI', 'ludmylla_bianchini@hotmail.com', '$2y$10$d72NNCGm5nHk51KilYRBjeLIuaROgztWfT7obvyDQ8StadHE2brbC', 'usuario', '2° TEN BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:20:53', NULL, '2026-02-21 06:12:42'),
(9, 'INGRID HELENA ROCHA CAVALCANTE', 'ingridcavalcantebm@gmail.com', '$2y$10$jUM/EzNhPFDX5v/nZVN5Ge4m/EDvN1XrZ58gdTrmr9TI7eb1V6WGK', 'usuario', 'CAP BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:21:46', NULL, '2026-02-21 06:12:27'),
(10, 'HECTOR LOPES DE OLIVEIRA', 'hector@cbm.com', '$2y$10$DMSHjkB0W2R6jnRhgUAKJ.P2K0dib0P7Nn8QqcskkuSWTNwkcmY1a', 'usuario', '2° TEN BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:23:14', NULL, '2026-02-21 06:12:08'),
(11, 'RAYLANDER LARA DO PRADO', 'raylander.prado@gmail.com', '$2y$10$xfEulvllBBe0njfj8GmxK.DcTpMhUniR5Bq9uXTGZuJOLdpa8UMqa', 'usuario', 'CB BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:23:58', NULL, '2026-02-21 06:11:55'),
(12, 'THARIK ELTON TORTORELLI NUNES', 'tharik.br@gmail.com', '$2y$10$7lf37QOROwluyIzJ3L23yukfvcA2OnATRkW5X1V3ZfzkGpWhX8PsW', 'usuario', 'SD BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:24:52', NULL, '2026-02-21 06:11:38'),
(13, 'KARINE MIRANDA DE PAULA', 'karine_miranda@hotmail.com', '$2y$10$xZU9VJ2dJcg7lAm7lzAaMuQabOUC51ZSAffYmr7K8BeUQGwKj2mpm', 'usuario', 'SD BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:25:44', NULL, '2026-02-21 06:11:24'),
(14, 'LUCAS FERNANDO BARROS', 'lucasfbarros@hotmail.com', '$2y$10$d7e0f1DjCVdnbg0psdPqFePSf6m/EjT52eNJtCP0KbkkJ76d3Ked2', 'usuario', 'SD BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 07:26:28', NULL, '2026-02-21 06:11:00'),
(15, 'MARCELO AUGUSTO NOVAIS RIBEIRO', 'marceloaugusto678@gmail.com', '$2y$10$OXkCSRZTgoB/88XkqLdh0evuk3NUyby4IAyxHRDvl8UIirWeavitu', 'usuario', 'SD BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-15 08:00:01', NULL, '2026-02-21 06:10:38'),
(16, 'POLIANA KEILA CÂNDIDO SOBRINHO SIMÕES', 'poliana@cbm.mt.gov.br', '$2y$10$qgwwKB5S1VwvRu7e8LywhuVDN.BpP/y9Hfx8rIfxo6oP41zNQLwhG', 'master', 'TEN CEL BM', NULL, NULL, NULL, 1, NULL, NULL, '2026-02-21 06:18:04', NULL, NULL);

--
-- Acionadores `usuarios`
--
DELIMITER $$
CREATE TRIGGER `usuarios_insert_log` AFTER INSERT ON `usuarios` FOR EACH ROW BEGIN
    INSERT INTO logs_sistema (usuario_id, acao, descricao, ip_address) 
    VALUES (NEW.id, 'criar_usuario', CONCAT('Usuário criado: ', NEW.nome), 'system');
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios_modulos`
--

CREATE TABLE `usuarios_modulos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `modulo_nome` varchar(50) NOT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios_modulos`
--

INSERT INTO `usuarios_modulos` (`id`, `usuario_id`, `modulo_nome`, `criado_em`) VALUES
(1, 6, 'dashboard', '2026-02-21 06:09:17'),
(2, 6, 'eventos', '2026-02-21 06:09:17'),
(3, 6, 'jornalismo', '2026-02-21 06:09:17'),
(4, 6, 'marketing', '2026-02-21 06:09:17'),
(5, 6, 'aniversario', '2026-02-21 06:09:17'),
(6, 6, 'contratos', '2026-02-21 06:09:17'),
(7, 6, 'atribuicoes', '2026-02-21 06:09:17'),
(8, 6, 'checklist', '2026-02-21 06:09:17'),
(9, 6, 'cautela', '2026-02-21 06:09:17'),
(10, 6, 'cerimonial', '2026-02-21 06:09:17'),
(11, 6, 'apresentacao', '2026-02-21 06:09:17'),
(12, 6, 'gestao', '2026-02-21 06:09:17'),
(13, 6, 'perfil', '2026-02-21 06:09:17'),
(14, 6, 'usuarios', '2026-02-21 06:09:17'),
(29, 7, 'dashboard', '2026-02-21 06:09:52'),
(30, 7, 'eventos', '2026-02-21 06:09:52'),
(31, 7, 'jornalismo', '2026-02-21 06:09:52'),
(32, 7, 'marketing', '2026-02-21 06:09:52'),
(33, 7, 'aniversario', '2026-02-21 06:09:52'),
(34, 7, 'contratos', '2026-02-21 06:09:52'),
(35, 7, 'atribuicoes', '2026-02-21 06:09:52'),
(36, 7, 'checklist', '2026-02-21 06:09:52'),
(37, 7, 'cautela', '2026-02-21 06:09:52'),
(38, 7, 'cerimonial', '2026-02-21 06:09:52'),
(39, 7, 'apresentacao', '2026-02-21 06:09:52'),
(40, 7, 'gestao', '2026-02-21 06:09:52'),
(41, 7, 'perfil', '2026-02-21 06:09:52'),
(42, 7, 'usuarios', '2026-02-21 06:09:52'),
(43, 15, 'dashboard', '2026-02-21 06:10:38'),
(44, 15, 'eventos', '2026-02-21 06:10:38'),
(45, 15, 'jornalismo', '2026-02-21 06:10:38'),
(46, 15, 'marketing', '2026-02-21 06:10:38'),
(47, 15, 'aniversario', '2026-02-21 06:10:38'),
(48, 15, 'contratos', '2026-02-21 06:10:38'),
(49, 15, 'atribuicoes', '2026-02-21 06:10:38'),
(50, 15, 'checklist', '2026-02-21 06:10:38'),
(51, 15, 'cautela', '2026-02-21 06:10:38'),
(52, 15, 'cerimonial', '2026-02-21 06:10:38'),
(53, 15, 'apresentacao', '2026-02-21 06:10:38'),
(54, 15, 'perfil', '2026-02-21 06:10:38'),
(55, 14, 'dashboard', '2026-02-21 06:11:00'),
(56, 14, 'eventos', '2026-02-21 06:11:00'),
(57, 14, 'jornalismo', '2026-02-21 06:11:00'),
(58, 14, 'marketing', '2026-02-21 06:11:00'),
(59, 14, 'aniversario', '2026-02-21 06:11:00'),
(60, 14, 'contratos', '2026-02-21 06:11:00'),
(61, 14, 'atribuicoes', '2026-02-21 06:11:00'),
(62, 14, 'checklist', '2026-02-21 06:11:00'),
(63, 14, 'cautela', '2026-02-21 06:11:00'),
(64, 14, 'cerimonial', '2026-02-21 06:11:00'),
(65, 14, 'apresentacao', '2026-02-21 06:11:00'),
(66, 14, 'perfil', '2026-02-21 06:11:00'),
(67, 13, 'dashboard', '2026-02-21 06:11:24'),
(68, 13, 'eventos', '2026-02-21 06:11:24'),
(69, 13, 'jornalismo', '2026-02-21 06:11:24'),
(70, 13, 'marketing', '2026-02-21 06:11:24'),
(71, 13, 'aniversario', '2026-02-21 06:11:24'),
(72, 13, 'contratos', '2026-02-21 06:11:24'),
(73, 13, 'atribuicoes', '2026-02-21 06:11:24'),
(74, 13, 'checklist', '2026-02-21 06:11:24'),
(75, 13, 'cautela', '2026-02-21 06:11:24'),
(76, 13, 'cerimonial', '2026-02-21 06:11:24'),
(77, 13, 'apresentacao', '2026-02-21 06:11:24'),
(78, 13, 'perfil', '2026-02-21 06:11:24'),
(79, 12, 'dashboard', '2026-02-21 06:11:38'),
(80, 12, 'eventos', '2026-02-21 06:11:38'),
(81, 12, 'jornalismo', '2026-02-21 06:11:38'),
(82, 12, 'marketing', '2026-02-21 06:11:38'),
(83, 12, 'aniversario', '2026-02-21 06:11:38'),
(84, 12, 'contratos', '2026-02-21 06:11:38'),
(85, 12, 'atribuicoes', '2026-02-21 06:11:38'),
(86, 12, 'checklist', '2026-02-21 06:11:38'),
(87, 12, 'cautela', '2026-02-21 06:11:38'),
(88, 12, 'cerimonial', '2026-02-21 06:11:38'),
(89, 12, 'apresentacao', '2026-02-21 06:11:38'),
(90, 12, 'perfil', '2026-02-21 06:11:38'),
(91, 11, 'dashboard', '2026-02-21 06:11:55'),
(92, 11, 'eventos', '2026-02-21 06:11:55'),
(93, 11, 'jornalismo', '2026-02-21 06:11:55'),
(94, 11, 'marketing', '2026-02-21 06:11:55'),
(95, 11, 'aniversario', '2026-02-21 06:11:55'),
(96, 11, 'contratos', '2026-02-21 06:11:55'),
(97, 11, 'atribuicoes', '2026-02-21 06:11:55'),
(98, 11, 'checklist', '2026-02-21 06:11:55'),
(99, 11, 'cautela', '2026-02-21 06:11:55'),
(100, 11, 'cerimonial', '2026-02-21 06:11:55'),
(101, 11, 'apresentacao', '2026-02-21 06:11:55'),
(102, 11, 'perfil', '2026-02-21 06:11:55'),
(103, 10, 'dashboard', '2026-02-21 06:12:08'),
(104, 10, 'eventos', '2026-02-21 06:12:08'),
(105, 10, 'jornalismo', '2026-02-21 06:12:08'),
(106, 10, 'marketing', '2026-02-21 06:12:08'),
(107, 10, 'aniversario', '2026-02-21 06:12:08'),
(108, 10, 'contratos', '2026-02-21 06:12:08'),
(109, 10, 'atribuicoes', '2026-02-21 06:12:08'),
(110, 10, 'checklist', '2026-02-21 06:12:08'),
(111, 10, 'cautela', '2026-02-21 06:12:08'),
(112, 10, 'cerimonial', '2026-02-21 06:12:08'),
(113, 10, 'apresentacao', '2026-02-21 06:12:08'),
(114, 10, 'perfil', '2026-02-21 06:12:08'),
(115, 9, 'dashboard', '2026-02-21 06:12:27'),
(116, 9, 'eventos', '2026-02-21 06:12:27'),
(117, 9, 'jornalismo', '2026-02-21 06:12:27'),
(118, 9, 'marketing', '2026-02-21 06:12:27'),
(119, 9, 'aniversario', '2026-02-21 06:12:27'),
(120, 9, 'contratos', '2026-02-21 06:12:27'),
(121, 9, 'atribuicoes', '2026-02-21 06:12:27'),
(122, 9, 'checklist', '2026-02-21 06:12:27'),
(123, 9, 'cautela', '2026-02-21 06:12:27'),
(124, 9, 'cerimonial', '2026-02-21 06:12:27'),
(125, 9, 'apresentacao', '2026-02-21 06:12:27'),
(126, 9, 'perfil', '2026-02-21 06:12:27'),
(127, 8, 'dashboard', '2026-02-21 06:12:42'),
(128, 8, 'eventos', '2026-02-21 06:12:42'),
(129, 8, 'jornalismo', '2026-02-21 06:12:42'),
(130, 8, 'marketing', '2026-02-21 06:12:42'),
(131, 8, 'aniversario', '2026-02-21 06:12:42'),
(132, 8, 'contratos', '2026-02-21 06:12:42'),
(133, 8, 'atribuicoes', '2026-02-21 06:12:42'),
(134, 8, 'checklist', '2026-02-21 06:12:42'),
(135, 8, 'cautela', '2026-02-21 06:12:42'),
(136, 8, 'cerimonial', '2026-02-21 06:12:42'),
(137, 8, 'apresentacao', '2026-02-21 06:12:42'),
(138, 8, 'perfil', '2026-02-21 06:12:42'),
(167, 16, 'dashboard', '2026-02-21 06:18:04'),
(168, 16, 'eventos', '2026-02-21 06:18:04'),
(169, 16, 'jornalismo', '2026-02-21 06:18:04'),
(170, 16, 'marketing', '2026-02-21 06:18:04'),
(171, 16, 'aniversario', '2026-02-21 06:18:04'),
(172, 16, 'contratos', '2026-02-21 06:18:04'),
(173, 16, 'atribuicoes', '2026-02-21 06:18:04'),
(174, 16, 'checklist', '2026-02-21 06:18:04'),
(175, 16, 'cautela', '2026-02-21 06:18:04'),
(176, 16, 'cerimonial', '2026-02-21 06:18:04'),
(177, 16, 'apresentacao', '2026-02-21 06:18:04'),
(178, 16, 'gestao', '2026-02-21 06:18:04'),
(179, 16, 'perfil', '2026-02-21 06:18:04'),
(180, 16, 'usuarios', '2026-02-21 06:18:04');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `chave` (`chave`),
  ADD KEY `modificado_por` (`modificado_por`),
  ADD KEY `modulo` (`modulo`);

--
-- Índices de tabela `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `criado_por` (`criado_por`),
  ADD KEY `atualizado_por` (`atualizado_por`),
  ADD KEY `idx_eventos_data` (`data`),
  ADD KEY `idx_eventos_status` (`status`),
  ADD KEY `idx_eventos_tipo` (`tipo`),
  ADD KEY `idx_eventos_municipio` (`municipio`),
  ADD KEY `idx_eventos_ubm` (`ubm`),
  ADD KEY `idx_eventos_data_status` (`data`,`status`);
ALTER TABLE `eventos` ADD FULLTEXT KEY `idx_eventos_busca` (`nome`,`local`,`municipio`);

--
-- Índices de tabela `historico_status_eventos`
--
ALTER TABLE `historico_status_eventos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `evento_id` (`evento_id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `idx_historico_data` (`data_alteracao`);

--
-- Índices de tabela `logs_sistema`
--
ALTER TABLE `logs_sistema`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `acao` (`acao`),
  ADD KEY `modulo` (`modulo`),
  ADD KEY `data_hora` (`data_hora`),
  ADD KEY `registro_id` (`registro_id`);

--
-- Índices de tabela `modulos_em_desenvolvimento`
--
ALTER TABLE `modulos_em_desenvolvimento`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `modulo` (`modulo`);

--
-- Índices de tabela `modulos_sistema`
--
ALTER TABLE `modulos_sistema`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nome` (`nome`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `criado_por` (`criado_por`),
  ADD KEY `atualizado_por` (`atualizado_por`);

--
-- Índices de tabela `usuarios_modulos`
--
ALTER TABLE `usuarios_modulos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_usuario_modulo` (`usuario_id`,`modulo_nome`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `configuracoes`
--
ALTER TABLE `configuracoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de tabela `historico_status_eventos`
--
ALTER TABLE `historico_status_eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de tabela `logs_sistema`
--
ALTER TABLE `logs_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT de tabela `modulos_em_desenvolvimento`
--
ALTER TABLE `modulos_em_desenvolvimento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de tabela `modulos_sistema`
--
ALTER TABLE `modulos_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de tabela `usuarios_modulos`
--
ALTER TABLE `usuarios_modulos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `usuarios_modulos`
--
ALTER TABLE `usuarios_modulos`
  ADD CONSTRAINT `usuarios_modulos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
