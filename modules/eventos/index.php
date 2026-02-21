<?php
// modules/eventos/index.php
// Ponto de entrada do módulo Eventos - SEM ANIMAÇÕES

// Verificar se está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../login.php");
    exit();
}

// DEFINIR CAMINHO ABSOLUTO DA RAIZ DO PROJETO
define('ROOT_PATH', dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR);

// CARREGAR CONFIGURAÇÃO COM CAMINHO ABSOLUTO
$config_file = ROOT_PATH . 'config/database.php';
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    die("Erro: Arquivo de configuração não encontrado em: " . $config_file);
}

// Definir a página atual do submódulo
$pagina = $_GET['pagina'] ?? 'dashboard';
$paginas_permitidas = ['dashboard', 'eventos', 'calendario', 'relatorios', 'relatorio_anual'];

if (!in_array($pagina, $paginas_permitidas)) {
    $pagina = 'dashboard';
}

// Caminho para o arquivo da página
$arquivo_pagina = __DIR__ . "/pages/{$pagina}.php";

// Verificar se o arquivo existe
if (!file_exists($arquivo_pagina)) {
    echo "<div style='text-align: center; padding: 50px; background: white; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);'>";
    echo "<i class='fas fa-exclamation-triangle' style='font-size: 48px; color: #e74c3c; margin-bottom: 20px;'></i>";
    echo "<h2 style='color: #2c3e50; margin-bottom: 15px;'>Página não encontrada</h2>";
    echo "<p style='color: #7f8c8d; margin-bottom: 20px;'>A página que você está procurando não existe no módulo Eventos.</p>";
    echo "<a href='index.php?modulo=eventos&pagina=dashboard' class='btn btn-primary'>Voltar ao Dashboard</a>";
    echo "</div>";
    exit();
}

// Conectar ao banco de dados
$database = new Database();
$db = $database->getConnection();

// Ano vigente
$ano_vigente = date('Y');

// Estatísticas APENAS do ano vigente
$hoje = date('Y-m-d');

// Total de eventos do ano vigente
$query = "SELECT COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$total_eventos_ano = $stmt->fetch()['total'];

// Eventos futuros do ano vigente
$query = "SELECT COUNT(*) as total FROM eventos WHERE data >= :hoje AND YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje, ':ano' => $ano_vigente]);
$eventos_futuros = $stmt->fetch()['total'];

// Eventos hoje
$query = "SELECT COUNT(*) as total FROM eventos WHERE data = :hoje";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje]);
$eventos_hoje = $stmt->fetch()['total'];

// Eventos realizados do ano vigente
$query = "SELECT COUNT(*) as total FROM eventos WHERE status = 'realizado' AND YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$eventos_realizados = $stmt->fetch()['total'];

// Eventos por status do ano vigente
$query = "SELECT status, COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano GROUP BY status";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$eventos_por_status = [];
while ($row = $stmt->fetch()) {
    $eventos_por_status[$row['status']] = $row['total'];
}
?>

<!-- CSS específico do módulo -->
<link rel="stylesheet" href="modules/eventos/assets/css/eventos.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Cabeçalho com estatísticas - 4 CARDS (SEM ANIMAÇÕES) -->
<div class="eventos-module-header" style="margin-bottom: 20px;">
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-bottom: 15px;">
        <!-- Card 1: Total de Eventos do Ano Vigente -->
        <div class="stat-card" style="background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white; box-shadow: 0 4px 15px rgba(44,62,80,0.4); padding: 18px; border-radius: 12px; display: flex; align-items: center;">
            <div class="stat-icon" style="font-size: 2.2rem; margin-right: 15px;">
                <i class="fas fa-calendar-alt" style="color: white;"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label" style="color: rgba(255,255,255,0.9); font-size: 0.85rem; text-transform: uppercase;">Total de Eventos <?php echo $ano_vigente; ?></span>
                <span class="stat-value" style="color: white; font-size: 2.2rem; font-weight: 700;"><?php echo $total_eventos_ano; ?></span>
            </div>
        </div>
        
        <!-- Card 2: Eventos Futuros do Ano Vigente -->
        <div class="stat-card" style="background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; box-shadow: 0 4px 15px rgba(52,152,219,0.4); padding: 18px; border-radius: 12px; display: flex; align-items: center;">
            <div class="stat-icon" style="font-size: 2.2rem; margin-right: 15px;">
                <i class="fas fa-calendar-week" style="color: white;"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label" style="color: rgba(255,255,255,0.9); font-size: 0.85rem; text-transform: uppercase;">Eventos Futuros</span>
                <span class="stat-value" style="color: white; font-size: 2.2rem; font-weight: 700;"><?php echo $eventos_futuros; ?></span>
            </div>
        </div>
        
        <!-- Card 3: Eventos Hoje -->
        <div class="stat-card" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); color: white; box-shadow: 0 4px 15px rgba(231,76,60,0.4); padding: 18px; border-radius: 12px; display: flex; align-items: center;">
            <div class="stat-icon" style="font-size: 2.2rem; margin-right: 15px;">
                <i class="fas fa-calendar-day" style="color: white;"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label" style="color: rgba(255,255,255,0.9); font-size: 0.85rem; text-transform: uppercase;">Eventos Hoje</span>
                <span class="stat-value" style="color: white; font-size: 2.2rem; font-weight: 700;"><?php echo $eventos_hoje; ?></span>
                <span style="color: rgba(255,255,255,0.7); font-size: 0.75rem;"><?php echo date('d/m/Y'); ?></span>
            </div>
        </div>
        
        <!-- Card 4: Eventos Realizados do Ano Vigente -->
        <div class="stat-card" style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; box-shadow: 0 4px 15px rgba(39,174,96,0.4); padding: 18px; border-radius: 12px; display: flex; align-items: center;">
            <div class="stat-icon" style="font-size: 2.2rem; margin-right: 15px;">
                <i class="fas fa-check-circle" style="color: white;"></i>
            </div>
            <div class="stat-content">
                <span class="stat-label" style="color: rgba(255,255,255,0.9); font-size: 0.85rem; text-transform: uppercase;">Eventos Realizados</span>
                <span class="stat-value" style="color: white; font-size: 2.2rem; font-weight: 700;"><?php echo $eventos_realizados; ?></span>
            </div>
        </div>
    </div>

    <!-- Mini cards de status do ano vigente (SEM ANIMAÇÕES) -->
    <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
        <div style="background: white; padding: 8px 18px; border-radius: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px; border-left: 4px solid #f39c12;">
            <i class="fas fa-tag" style="color: #f39c12;"></i>
            <span><strong>Planejados:</strong> <?php echo $eventos_por_status['planejado'] ?? 0; ?></span>
        </div>
        <div style="background: white; padding: 8px 18px; border-radius: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px; border-left: 4px solid #3498db;">
            <i class="fas fa-clock" style="color: #3498db;"></i>
            <span><strong>Agendados:</strong> <?php echo $eventos_por_status['agendado'] ?? 0; ?></span>
        </div>
        <div style="background: white; padding: 8px 18px; border-radius: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px; border-left: 4px solid #e74c3c;">
            <i class="fas fa-times-circle" style="color: #e74c3c;"></i>
            <span><strong>Cancelados:</strong> <?php echo $eventos_por_status['cancelado'] ?? 0; ?></span>
        </div>
        <div style="background: white; padding: 8px 18px; border-radius: 30px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); display: flex; align-items: center; gap: 10px; border-left: 4px solid #9b59b6;">
            <i class="fas fa-redo-alt" style="color: #9b59b6;"></i>
            <span><strong>Reagendados:</strong> <?php echo $eventos_por_status['reagendado'] ?? 0; ?></span>
        </div>
    </div>
</div>

<!-- Submenu do módulo (SEM ANIMAÇÕES) -->
<div class="modulo-submenu" style="background: white; border-radius: 12px; padding: 15px; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); display: flex; flex-wrap: wrap; gap: 10px; border-left: 6px solid #e74c3c;">
    <a href="index.php?modulo=eventos&pagina=dashboard" class="submenu-link <?php echo $pagina == 'dashboard' ? 'active' : ''; ?>" style="padding: 12px 25px; background: <?php echo $pagina == 'dashboard' ? '#e74c3c' : '#ecf0f1'; ?>; color: <?php echo $pagina == 'dashboard' ? 'white' : '#2c3e50'; ?>; text-decoration: none; border-radius: 40px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>
    <a href="index.php?modulo=eventos&pagina=eventos" class="submenu-link <?php echo $pagina == 'eventos' ? 'active' : ''; ?>" style="padding: 12px 25px; background: <?php echo $pagina == 'eventos' ? '#e74c3c' : '#ecf0f1'; ?>; color: <?php echo $pagina == 'eventos' ? 'white' : '#2c3e50'; ?>; text-decoration: none; border-radius: 40px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-list"></i> Lista de Eventos
    </a>
    <a href="index.php?modulo=eventos&pagina=calendario" class="submenu-link <?php echo $pagina == 'calendario' ? 'active' : ''; ?>" style="padding: 12px 25px; background: <?php echo $pagina == 'calendario' ? '#e74c3c' : '#ecf0f1'; ?>; color: <?php echo $pagina == 'calendario' ? 'white' : '#2c3e50'; ?>; text-decoration: none; border-radius: 40px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-calendar"></i> Calendário
    </a>
    <a href="index.php?modulo=eventos&pagina=relatorios" class="submenu-link <?php echo $pagina == 'relatorios' ? 'active' : ''; ?>" style="padding: 12px 25px; background: <?php echo $pagina == 'relatorios' ? '#e74c3c' : '#ecf0f1'; ?>; color: <?php echo $pagina == 'relatorios' ? 'white' : '#2c3e50'; ?>; text-decoration: none; border-radius: 40px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-file-alt"></i> Relatórios
    </a>
    <a href="index.php?modulo=eventos&pagina=relatorio_anual" class="submenu-link <?php echo $pagina == 'relatorio_anual' ? 'active' : ''; ?>" style="padding: 12px 25px; background: <?php echo $pagina == 'relatorio_anual' ? '#e74c3c' : '#ecf0f1'; ?>; color: <?php echo $pagina == 'relatorio_anual' ? 'white' : '#2c3e50'; ?>; text-decoration: none; border-radius: 40px; font-weight: 600; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-chart-bar"></i> Relatório Anual
    </a>
</div>

<!-- Conteúdo da página -->
<div class="modulo-conteudo">
    <?php include $arquivo_pagina; ?>
</div>

<!-- SEM SCRIPTS DE ANIMAÇÃO -->
<!-- Apenas CSS básico sem @keyframes -->
<style>
.stat-card {
    transition: box-shadow 0.2s ease;
}

.stat-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.2) !important;
}

.submenu-link {
    transition: background-color 0.2s ease, color 0.2s ease;
}

.submenu-link:hover {
    opacity: 0.9;
}

@media (max-width: 992px) {
    .eventos-module-header > div:first-child {
        grid-template-columns: repeat(2, 1fr) !important;
    }
}

@media (max-width: 768px) {
    .eventos-module-header > div:first-child {
        grid-template-columns: 1fr !important;
    }
    
    .modulo-submenu {
        flex-direction: column;
    }
    
    .submenu-link {
        width: 100%;
        justify-content: center;
    }
}
</style>