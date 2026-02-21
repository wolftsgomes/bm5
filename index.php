<?php
// index.php - Hub Central do Sistema BM-5 CCSBM
require_once 'config/config.php';
require_once 'config/database.php';
require_once 'config/session.php';
SessionManager::verificarSessao();

$modulo = $_GET['modulo'] ?? 'dashboard';
$usuario_tipo = $_SESSION['usuario_tipo'] ?? 'usuario';
$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';

// Definição dos módulos/menus do sistema
$modulos = [
    'dashboard' => ['nome' => 'Dashboard', 'icone' => 'chart-pie', 'nivel' => 'todos'],
    'eventos' => ['nome' => 'Eventos', 'icone' => 'calendar-alt', 'nivel' => 'todos'],
    'jornalismo' => ['nome' => 'Jornalismo', 'icone' => 'newspaper', 'nivel' => 'todos'],
    'marketing' => ['nome' => 'Marketing', 'icone' => 'bullhorn', 'nivel' => 'todos'],
    'aniversario' => ['nome' => 'Aniversário', 'icone' => 'birthday-cake', 'nivel' => 'todos'],
    'contratos' => ['nome' => 'Contratos', 'icone' => 'file-signature', 'nivel' => 'admin,master'],
    'atribuicoes' => ['nome' => 'Atribuições', 'icone' => 'tasks', 'nivel' => 'todos'],
    'checklist' => ['nome' => 'Checklist', 'icone' => 'check-square', 'nivel' => 'todos'],
    'cautela' => ['nome' => 'Cautela', 'icone' => 'clipboard-list', 'nivel' => 'admin,master'],
    'cerimonial' => ['nome' => 'Cerimonial', 'icone' => 'users', 'nivel' => 'todos'],
    'apresentacao' => ['nome' => 'Apresentação', 'icone' => 'tv', 'nivel' => 'todos'],
    'gestao' => ['nome' => 'Gestão', 'icone' => 'cogs', 'nivel' => 'master'],
    'usuarios' => ['nome' => 'Usuários', 'icone' => 'users-cog', 'nivel' => 'admin,master'], // ADICIONADO
    'perfil' => ['nome' => 'Meu Perfil', 'icone' => 'user', 'nivel' => 'todos']
];

// Verificar se o módulo existe
if (!array_key_exists($modulo, $modulos)) {
    $modulo = 'dashboard';
}

// Verificar permissão de acesso ao módulo
$niveis_permitidos = explode(',', $modulos[$modulo]['nivel']);
if (!in_array('todos', $niveis_permitidos) && !in_array($usuario_tipo, $niveis_permitidos)) {
    header("Location: index.php?modulo=dashboard&erro=acesso_negado");
    exit();
}

// Caminho para o arquivo do módulo
if ($modulo == 'dashboard') {
    // Se não tiver dashboard principal, usa o do eventos como fallback
    if (file_exists("modules/eventos/pages/dashboard.php")) {
        $arquivo_modulo = "modules/eventos/pages/dashboard.php";
    } else {
        $arquivo_modulo = "pages/em_construcao.php";
    }
} else {
    $arquivo_modulo = "modules/{$modulo}/index.php";
}

// Se o módulo não existe, mostra página em construção
if (!file_exists($arquivo_modulo)) {
    $arquivo_modulo = "pages/em_construcao.php";
}

// Título da página
$titulo_pagina = "BM-5 CCSBM - " . ($modulos[$modulo]['nome'] ?? 'Sistema');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $titulo_pagina; ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    
    <meta name="theme-color" content="#e74c3c">
</head>
<body>
    <!-- Menu Hamburguer para Mobile -->
    <div class="mobile-header">
        <button class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="mobile-logo">
            <h2>BM-5 <span>CCSBM</span></h2>
            <span>Sistema Integrado</span>
        </div>
    </div>
    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="container">
        <!-- Sidebar com todos os menus -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="main-content">
            <!-- Header -->
            <?php include 'includes/header.php'; ?>
            
            <!-- Content -->
            <div class="content">
                <?php include $arquivo_modulo; ?>
            </div>
        </main>
    </div>
    
    <!-- Scripts Globais -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="assets/js/main.js"></script>
    
    <script>
        window.usuarioTipo = '<?php echo htmlspecialchars($usuario_tipo); ?>';
        window.usuarioNome = '<?php echo htmlspecialchars($usuario_nome); ?>';
        window.moduloAtual = '<?php echo $modulo; ?>';
    </script>
</body>
</html>