-- PARA CRIAR TABELA DE MÓDULOS POR USUÁRIO
-- Tabela para armazenar os módulos permitidos para cada usuário
CREATE TABLE IF NOT EXISTS `usuarios_modulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `modulo_nome` varchar(50) NOT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_usuario_modulo` (`usuario_id`, `modulo_nome`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `usuarios_modulos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Atualizar a tabela de módulos do sistema (caso não exista)
CREATE TABLE IF NOT EXISTS `modulos_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `nivel_acesso` varchar(100) DEFAULT 'todos',
  `status` enum('ativo','inativo','desenvolvimento') DEFAULT 'ativo',
  `url` varchar(255) DEFAULT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir módulos padrão (caso não existam)
INSERT IGNORE INTO `modulos_sistema` (`nome`, `titulo`, `icone`, `descricao`, `ordem`, `nivel_acesso`, `status`) VALUES
('dashboard', 'Dashboard Principal', 'chart-pie', 'Visão geral do sistema', 1, 'todos', 'ativo'),
('eventos', 'Eventos', 'calendar-alt', 'Gerenciamento de eventos institucionais', 2, 'todos', 'ativo'),
('jornalismo', 'Jornalismo', 'newspaper', 'Gestão de conteúdo jornalístico', 3, 'todos', 'ativo'),
('marketing', 'Marketing', 'bullhorn', 'Campanhas e materiais de marketing', 4, 'todos', 'ativo'),
('aniversario', 'Aniversário', 'birthday-cake', 'Gestão de aniversariantes', 5, 'todos', 'ativo'),
('contratos', 'Contratos', 'file-signature', 'Contratos e convênios', 6, 'admin,master', 'ativo'),
('atribuicoes', 'Atribuições', 'tasks', 'Atribuições e tarefas da equipe', 7, 'todos', 'ativo'),
('checklist', 'Checklist', 'check-square', 'Listas de verificação', 8, 'todos', 'ativo'),
('cautela', 'Cautela', 'clipboard-list', 'Controle de materiais e equipamentos', 9, 'admin,master', 'ativo'),
('cerimonial', 'Cerimonial', 'users', 'Gestão de cerimonial', 10, 'todos', 'ativo'),
('apresentacao', 'Apresentação', 'tv', 'Modo apresentação com dashboards', 11, 'todos', 'ativo'),
('gestao', 'Gestão', 'cogs', 'Configurações avançadas', 12, 'master', 'ativo'),
('perfil', 'Meu Perfil', 'user', 'Perfil do usuário', 13, 'todos', 'ativo');





















-- Criar tabela de módulos do sistema
CREATE TABLE IF NOT EXISTS `modulos_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `icone` varchar(50) DEFAULT NULL,
  `descricao` text DEFAULT NULL,
  `ordem` int(11) DEFAULT 0,
  `nivel_acesso` varchar(100) DEFAULT 'todos',
  `status` enum('ativo','inativo','desenvolvimento') DEFAULT 'ativo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nome` (`nome`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir módulo usuários (se não existir)
INSERT IGNORE INTO `modulos_sistema` (`nome`, `titulo`, `icone`, `descricao`, `ordem`, `nivel_acesso`, `status`) VALUES
('usuarios', 'Usuários', 'users-cog', 'Gerenciamento de usuários e permissões', 14, 'admin,master', 'ativo');

-- Criar tabela de módulos por usuário
CREATE TABLE IF NOT EXISTS `usuarios_modulos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario_id` int(11) NOT NULL,
  `modulo_nome` varchar(50) NOT NULL,
  `criado_em` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_usuario_modulo` (`usuario_id`, `modulo_nome`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `usuarios_modulos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verificar se a tabela usuarios_modulos foi criada
SHOW TABLES;