<?php
// modules/apresentacao/index.php
// Menu de Apresentação - TELA CHEIA SEM SCROLL - ÍCONES REORGANIZADOS

// Verificar se está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../login.php");
    exit();
}

// Definir caminho absoluto
define('ROOT_PATH', dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR);

// Carregar configuração
$config_file = ROOT_PATH . 'config/database.php';
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    die("Erro: Arquivo de configuração não encontrado em: " . $config_file);
}

$database = new Database();
$db = $database->getConnection();

// Ano vigente
$ano_vigente = date('Y');
$hoje = date('Y-m-d');

// =====================================================
// DADOS DO MÓDULO EVENTOS (ANO VIGENTE)
// =====================================================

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

// Eventos por tipo do ano vigente
$query = "SELECT tipo, COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano GROUP BY tipo ORDER BY total DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$eventos_por_tipo = $stmt->fetchAll();

// Eventos por mês do ano vigente
$query = "SELECT MONTH(data) as mes, COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano GROUP BY MONTH(data) ORDER BY mes";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$eventos_por_mes = $stmt->fetchAll();

// Responsáveis pelo Cerimonial do ano vigente
$query = "SELECT 
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'bm5_ccsbm' THEN 1 ELSE 0 END) as cerimonial_bm5,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'propria_ubm' THEN 1 ELSE 0 END) as cerimonial_ubm
          FROM eventos
          WHERE YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$cerimonial = $stmt->fetch();

// Próximos eventos do ano vigente (LIMITADOS A 5)
$query = "SELECT nome, data, local, hora_inicio FROM eventos 
          WHERE data >= CURDATE() AND YEAR(data) = :ano
          ORDER BY data ASC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$proximos_eventos = $stmt->fetchAll();

// Eventos com apoio do ano vigente
$query = "SELECT COUNT(*) as total FROM eventos 
          WHERE YEAR(data) = :ano
          AND (apoio_necessario IS NOT NULL 
          AND apoio_necessario != '' 
          AND apoio_necessario NOT LIKE '%Não necessita%')";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_vigente]);
$eventos_com_apoio = $stmt->fetch()['total'];

// =====================================================
// DADOS DE OUTROS MÓDULOS (Placeholders)
// =====================================================
$jornalismo_total = 24;
$jornalismo_publicacoes = 156;
$marketing_campanhas = 8;
$marketing_alcance = 12500;
$aniversariantes_mes = 12;
$contratos_ativos = 15;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Apresentação BM-5 CCSBM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: #2c3e50;
        }

        /* Container principal */
        .apresentacao-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Overlay animado */
        .animated-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 50%, rgba(231,76,60,0.1) 0%, transparent 50%);
            animation: pulseOverlay 8s ease-in-out infinite;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes pulseOverlay {
            0% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.2); }
            100% { opacity: 0.3; transform: scale(1); }
        }

        /* Slides */
        .slides-container {
            position: relative;
            width: 100%;
            height: 100%;
            z-index: 2;
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            visibility: hidden;
            transition: opacity 1.5s ease-in-out, visibility 1.5s ease-in-out;
            padding: 15px 25px;
            display: flex;
            flex-direction: column;
            color: white;
            overflow: hidden;
        }

        .slide.active {
            opacity: 1;
            visibility: visible;
        }

        /* Cabeçalho do slide */
        .slide-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
            padding: 10px 20px;
            background: rgba(0,0,0,0.3);
            border-radius: 40px;
            border-left: 5px solid #e74c3c;
            backdrop-filter: blur(10px);
            animation: slideInDown 1s ease;
            flex-shrink: 0;
            height: 60px;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-header h2 {
            font-size: clamp(1.3rem, 2.5vw, 1.8rem);
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }

        .slide-header h2 i {
            color: #e74c3c;
            filter: drop-shadow(0 0 8px rgba(231,76,60,0.5));
            animation: rotateIcon 10s linear infinite;
        }

        @keyframes rotateIcon {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .slide-timer {
            font-size: clamp(1rem, 2vw, 1.5rem);
            font-weight: 700;
            color: #e74c3c;
            background: rgba(255,255,255,0.1);
            padding: 8px 20px;
            border-radius: 30px;
            border: 2px solid rgba(231,76,60,0.5);
            animation: pulse 1s ease infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        /* Grid de estatísticas - REORGANIZADO */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 10px;
            flex-shrink: 0;
        }

        .stat-card {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,0.2);
            animation: fadeInScale 0.8s ease;
            display: flex;
            align-items: center;
            height: 100px;
            padding: 0 10px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes fadeInScale {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* Ícone à esquerda */
        .stat-icon {
            font-size: clamp(1.8rem, 2.5vw, 2.2rem);
            min-width: 60px;
            text-align: center;
            color: #e74c3c;
            animation: bounce 2s ease infinite;
            z-index: 2;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        /* Container do texto centralizado */
        .stat-text {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            z-index: 2;
        }

        .stat-value {
            font-size: clamp(1.8rem, 2.8vw, 2.5rem);
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, #fff, #e74c3c);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: countUp 2s ease-out;
            white-space: nowrap;
        }

        .stat-label {
            font-size: clamp(0.7rem, 1.1vw, 0.85rem);
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        /* Grid de gráficos */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-bottom: 10px;
            flex: 1;
            min-height: 0;
            height: calc(35vh - 50px);
        }

        .chart-container {
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 10px;
            border: 1px solid rgba(255,255,255,0.1);
            height: 100%;
            width: 100%;
            position: relative;
            overflow: hidden;
            animation: slideInRight 0.8s ease;
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .chart-container canvas {
            width: 100% !important;
            height: 100% !important;
            max-height: 100%;
        }

        /* Tabela de próximos eventos - COM TEXTO COMPLETO */
        .events-table {
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 10px 12px;
            border: 1px solid rgba(255,255,255,0.1);
            animation: slideInUp 0.8s ease;
            height: 180px; /* Altura ajustada para texto completo */
            overflow: hidden;
            flex-shrink: 0;
            margin-top: 5px;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .events-table h3 {
            margin-bottom: 8px;
            color: #e74c3c;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: clamp(0.95rem, 1.3vw, 1.1rem);
            position: sticky;
            top: 0;
            background: rgba(0,0,0,0.3);
            padding: 4px 0;
            z-index: 5;
        }

        .events-table table {
            width: 100%;
            border-collapse: collapse;
            font-size: clamp(0.85rem, 1.2vw, 0.95rem);
            table-layout: fixed; /* Para controle de largura */
        }

        .events-table th {
            text-align: left;
            padding: 6px 8px;
            border-bottom: 2px solid #e74c3c;
            color: rgba(255,255,255,0.9);
            font-weight: 600;
            font-size: 0.85rem;
        }

        .events-table td {
            padding: 5px 8px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            white-space: normal; /* Permite quebra de linha */
            word-wrap: break-word; /* Quebra palavras longas */
            overflow: visible;
            text-overflow: clip;
        }

        /* Larguras fixas para colunas */
        .events-table th:nth-child(1) { width: 35%; } /* Evento */
        .events-table th:nth-child(2) { width: 15%; } /* Data */
        .events-table th:nth-child(3) { width: 15%; } /* Horário */
        .events-table th:nth-child(4) { width: 35%; } /* Local */

        .events-table tbody tr {
            height: auto;
            min-height: 28px;
        }

        .events-table tbody tr:nth-child(5) td {
            border-bottom: none;
        }

        /* Tabela de Status */
        .events-table.status-table th:nth-child(1) { width: 40%; }
        .events-table.status-table th:nth-child(2) { width: 20%; }
        .events-table.status-table th:nth-child(3) { width: 40%; }

        /* Controles */
        .controls {
            position: fixed;
            bottom: 15px;
            right: 15px;
            z-index: 100;
            display: flex;
            gap: 8px;
        }

        .control-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            border: 2px solid #e74c3c;
            color: white;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        .control-btn:hover {
            background: #e74c3c;
            transform: scale(1.1);
        }

        /* Barra de progresso */
        .progress-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #e74c3c, #f39c12);
            width: 0%;
            transition: width 0.3s linear;
            z-index: 200;
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .slide { padding: 10px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .charts-grid { grid-template-columns: 1fr; height: 30vh; }
            .events-table { height: 170px; }
            .events-table td { font-size: 0.75rem; }
        }

        @media (max-height: 600px) {
            .stats-grid { gap: 5px; }
            .stat-card { height: 80px; }
            .stat-icon { font-size: 1.5rem; min-width: 45px; }
            .stat-value { font-size: 1.5rem; }
            .events-table { height: 160px; }
        }

        @media (max-width: 480px) {
            .slide-header h2 { font-size: 1rem; }
            .slide-timer { padding: 5px 12px; font-size: 0.9rem; }
            .events-table td { font-size: 0.7rem; }
        }
    </style>
</head>
<body>
    <div class="apresentacao-container">
        <div class="animated-overlay"></div>
        <div class="progress-bar" id="progressBar"></div>
        
        <div class="slides-container" id="slidesContainer">
            <!-- SLIDE 1: Dashboard Eventos -->
            <div class="slide active" id="slide1">
                <div class="slide-header">
                    <h2><i class="fas fa-calendar-alt"></i> Eventos <?php echo $ano_vigente; ?></h2>
                    <div class="slide-timer" id="timer1">30s</div>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $total_eventos_ano; ?>">0</div>
                            <div class="stat-label">Total de Eventos</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $eventos_futuros; ?>">0</div>
                            <div class="stat-label">Eventos Futuros</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $eventos_hoje; ?>">0</div>
                            <div class="stat-label">Eventos Hoje</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $eventos_realizados; ?>">0</div>
                            <div class="stat-label">Realizados</div>
                        </div>
                    </div>
                </div>
                
                <div class="charts-grid">
                    <div class="chart-container">
                        <canvas id="graficoTipo"></canvas>
                    </div>
                    <div class="chart-container">
                        <canvas id="graficoMensal"></canvas>
                    </div>
                </div>
                
                <div class="events-table">
                    <h3><i class="fas fa-clock"></i> Próximos Eventos</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Evento</th>
                                <th>Data</th>
                                <th>Horário</th>
                                <th>Local</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 0;
                            foreach ($proximos_eventos as $evento): 
                                $count++;
                            ?>
                            <tr>
                                <td><?php echo htmlspecialchars($evento['nome']); ?></td>
                                <td><?php echo date('d/m', strtotime($evento['data'])); ?></td>
                                <td><?php echo substr($evento['hora_inicio'], 0, 5); ?></td>
                                <td><?php echo htmlspecialchars($evento['local']); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php 
                            // Preencher linhas vazias se necessário para manter 5 linhas
                            for ($i = $count; $i < 5; $i++): 
                            ?>
                            <tr>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                                <td>-</td>
                            </tr>
                            <?php endfor; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- SLIDE 2: Dashboard Cerimonial -->
            <div class="slide" id="slide2">
                <div class="slide-header">
                    <h2><i class="fas fa-users"></i> Cerimonial <?php echo $ano_vigente; ?></h2>
                    <div class="slide-timer" id="timer2">30s</div>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $cerimonial['cerimonial_bm5'] ?? 0; ?>">0</div>
                            <div class="stat-label">Cerimonial BM5</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-building"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $cerimonial['cerimonial_ubm'] ?? 0; ?>">0</div>
                            <div class="stat-label">Própria UBM</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-hand-holding-heart"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $eventos_com_apoio; ?>">0</div>
                            <div class="stat-label">Eventos com Apoio</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $eventos_por_status['agendado'] ?? 0; ?>">0</div>
                            <div class="stat-label">Agendados</div>
                        </div>
                    </div>
                </div>
                
                <div class="charts-grid">
                    <div class="chart-container">
                        <canvas id="graficoStatus"></canvas>
                    </div>
                    <div class="chart-container">
                        <canvas id="graficoApoio"></canvas>
                    </div>
                </div>
                
                <div class="events-table status-table">
                    <h3><i class="fas fa-chart-pie"></i> Status dos Eventos</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Quantidade</th>
                                <th>Percentual</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $total = $total_eventos_ano ?: 1;
                            $status_list = [
                                'planejado' => 'Planejados',
                                'agendado' => 'Agendados',
                                'realizado' => 'Realizados',
                                'cancelado' => 'Cancelados',
                                'reagendado' => 'Reagendados'
                            ];
                            $count = 0;
                            foreach ($status_list as $key => $label):
                                $qtd = $eventos_por_status[$key] ?? 0;
                                $perc = round(($qtd * 100) / $total, 1);
                                $count++;
                            ?>
                            <tr>
                                <td><?php echo $label; ?></td>
                                <td><?php echo $qtd; ?></td>
                                <td><?php echo $perc; ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- SLIDE 3: Visão Geral Módulos -->
            <div class="slide" id="slide3">
                <div class="slide-header">
                    <h2><i class="fas fa-chart-pie"></i> Visão Geral dos Módulos</h2>
                    <div class="slide-timer" id="timer3">30s</div>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $jornalismo_total; ?>">0</div>
                            <div class="stat-label">Matérias</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-bullhorn"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $marketing_campanhas; ?>">0</div>
                            <div class="stat-label">Campanhas</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-birthday-cake"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $aniversariantes_mes; ?>">0</div>
                            <div class="stat-label">Aniversariantes</div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon"><i class="fas fa-file-signature"></i></div>
                        <div class="stat-text">
                            <div class="stat-value" data-count="<?php echo $contratos_ativos; ?>">0</div>
                            <div class="stat-label">Contratos</div>
                        </div>
                    </div>
                </div>
                
                <div class="charts-grid">
                    <div class="chart-container">
                        <canvas id="graficoModulos"></canvas>
                    </div>
                    <div class="chart-container">
                        <div style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%;">
                            <div style="font-size: 3rem; color: #e74c3c; animation: pulse 2s infinite;">
                                <i class="fas fa-chart-simple"></i>
                            </div>
                            <div style="font-size: 1rem; margin-top: 10px;">BM-5 CCSBM</div>
                            <div style="font-size: 1.5rem; font-weight: 700;"><?php echo $ano_vigente; ?></div>
                        </div>
                    </div>
                </div>
                
                <div class="events-table">
                    <h3><i class="fas fa-trophy"></i> Resumo do Ano</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Indicador</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $resumo_items = [
                                ['Total de Eventos', $total_eventos_ano],
                                ['Eventos Realizados', $eventos_realizados],
                                ['Taxa de Realização', ($total_eventos_ano ? round(($eventos_realizados * 100) / $total_eventos_ano, 1) : 0) . '%'],
                                ['Eventos com Apoio', $eventos_com_apoio],
                                ['Média Mensal', $total_eventos_ano ? round($total_eventos_ano / 12, 1) : 0]
                            ];
                            foreach ($resumo_items as $item): 
                            ?>
                            <tr>
                                <td><?php echo $item[0]; ?></td>
                                <td><strong><?php echo $item[1]; ?></strong></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Controles -->
        <div class="controls">
            <button class="control-btn pause" id="btnPause" onclick="togglePause()">
                <i class="fas fa-pause"></i>
            </button>
            <button class="control-btn" onclick="prevSlide()">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="control-btn" onclick="nextSlide()">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // =====================================================
        // CONFIGURAÇÕES DA APRESENTAÇÃO
        // =====================================================
        let currentSlide = 1;
        const totalSlides = 3;
        let timerInterval = null;
        let timeLeft = 30;
        let isPaused = false;
        let charts = {};

        // Dados dos gráficos
        const eventosTipo = <?php echo json_encode($eventos_por_tipo); ?>;
        const eventosMes = <?php echo json_encode($eventos_por_mes); ?>;
        const eventosStatus = {
            planejado: <?php echo $eventos_por_status['planejado'] ?? 0; ?>,
            agendado: <?php echo $eventos_por_status['agendado'] ?? 0; ?>,
            realizado: <?php echo $eventos_por_status['realizado'] ?? 0; ?>,
            cancelado: <?php echo $eventos_por_status['cancelado'] ?? 0; ?>,
            reagendado: <?php echo $eventos_por_status['reagendado'] ?? 0; ?>
        };

        // =====================================================
        // INICIALIZAÇÃO
        // =====================================================
        document.addEventListener('DOMContentLoaded', function() {
            iniciarContagemNumeros();
            iniciarGraficos();
            iniciarTimer();
            
            // Ajustar tamanhos na inicialização
            ajustarTamanhos();
            
            // Reajustar quando a janela for redimensionada
            window.addEventListener('resize', ajustarTamanhos);
        });

        function ajustarTamanhos() {
            // Ajustar alturas dos elementos para garantir que tudo caiba
            const vh = window.innerHeight;
            
            // Alturas fixas para garantir que tudo fique visível
            document.querySelectorAll('.stats-grid').forEach(grid => {
                grid.style.height = 'auto';
            });
            
            document.querySelectorAll('.charts-grid').forEach(grid => {
                // Altura dinâmica baseada no espaço disponível
                const headerHeight = document.querySelector('.slide-header')?.offsetHeight || 60;
                const statsHeight = document.querySelector('.stats-grid')?.offsetHeight || 100;
                const tableHeight = 180; // Altura fixa da tabela
                
                const chartsHeight = vh - headerHeight - statsHeight - tableHeight - 40;
                grid.style.height = Math.max(180, chartsHeight) + 'px';
            });
        }

        function iniciarContagemNumeros() {
            const statValues = document.querySelectorAll('.stat-value[data-count]');
            statValues.forEach(element => {
                const target = parseInt(element.getAttribute('data-count'));
                let current = 0;
                const increment = Math.ceil(target / 40);
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    element.textContent = current;
                }, 25);
            });
        }

        // =====================================================
        // GRÁFICOS
        // =====================================================
        function iniciarGraficos() {
            if (typeof Chart === 'undefined') {
                console.error('Chart.js não disponível');
                return;
            }
            
            // Gráfico de Tipos de Evento
            const ctxTipo = document.getElementById('graficoTipo')?.getContext('2d');
            if (ctxTipo) {
                charts.tipo = new Chart(ctxTipo, {
                    type: 'doughnut',
                    data: {
                        labels: eventosTipo.map(item => item.tipo || 'Outros'),
                        datasets: [{
                            data: eventosTipo.map(item => parseInt(item.total) || 0),
                            backgroundColor: ['#e74c3c', '#3498db', '#f39c12', '#27ae60', '#9b59b6'],
                            borderWidth: 0,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: true }
                        },
                        animation: {
                            animateRotate: true,
                            animateScale: true,
                            duration: 1500,
                            easing: 'easeInOutQuart'
                        }
                    }
                });
            }

            // Gráfico Mensal
            const ctxMensal = document.getElementById('graficoMensal')?.getContext('2d');
            if (ctxMensal) {
                const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
                const valores = Array(12).fill(0);
                eventosMes.forEach(item => {
                    valores[parseInt(item.mes) - 1] = parseInt(item.total) || 0;
                });

                charts.mensal = new Chart(ctxMensal, {
                    type: 'bar',
                    data: {
                        labels: meses,
                        datasets: [{
                            label: 'Eventos',
                            data: valores,
                            backgroundColor: '#e74c3c',
                            borderRadius: 6,
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                grid: { color: 'rgba(255,255,255,0.1)' },
                                ticks: { color: 'white', font: { size: 9 } }
                            },
                            x: { 
                                grid: { display: false },
                                ticks: { color: 'white', font: { size: 8 } }
                            }
                        },
                        plugins: { legend: { display: false } },
                        animation: {
                            duration: 1500,
                            easing: 'easeInOutBounce'
                        }
                    }
                });
            }

            // Gráfico de Status
            const ctxStatus = document.getElementById('graficoStatus')?.getContext('2d');
            if (ctxStatus) {
                charts.status = new Chart(ctxStatus, {
                    type: 'pie',
                    data: {
                        labels: ['Planejados', 'Agendados', 'Realizados', 'Cancelados', 'Reagendados'],
                        datasets: [{
                            data: [
                                eventosStatus.planejado,
                                eventosStatus.agendado,
                                eventosStatus.realizado,
                                eventosStatus.cancelado,
                                eventosStatus.reagendado
                            ],
                            backgroundColor: ['#f39c12', '#3498db', '#27ae60', '#e74c3c', '#9b59b6'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { 
                            legend: { 
                                position: 'bottom',
                                labels: { color: 'white', font: { size: 8 }, boxWidth: 10 }
                            } 
                        },
                        animation: {
                            animateRotate: true,
                            duration: 1500
                        }
                    }
                });
            }

            // Gráfico de Apoio
            const ctxApoio = document.getElementById('graficoApoio')?.getContext('2d');
            if (ctxApoio) {
                charts.apoio = new Chart(ctxApoio, {
                    type: 'bar',
                    data: {
                        labels: ['Com Apoio', 'Sem Apoio'],
                        datasets: [{
                            data: [
                                <?php echo $eventos_com_apoio; ?>,
                                <?php echo $total_eventos_ano - $eventos_com_apoio; ?>
                            ],
                            backgroundColor: ['#e74c3c', '#3498db'],
                            borderRadius: 6,
                            barPercentage: 0.6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                grid: { color: 'rgba(255,255,255,0.1)' },
                                ticks: { color: 'white', font: { size: 9 } }
                            },
                            x: { ticks: { color: 'white', font: { size: 9 } } }
                        },
                        plugins: { legend: { display: false } },
                        animation: {
                            duration: 1500,
                            easing: 'easeInOutElastic'
                        }
                    }
                });
            }

            // Gráfico de Módulos
            const ctxModulos = document.getElementById('graficoModulos')?.getContext('2d');
            if (ctxModulos) {
                charts.modulos = new Chart(ctxModulos, {
                    type: 'radar',
                    data: {
                        labels: ['Eventos', 'Jornalismo', 'Marketing', 'Aniversário', 'Contratos'],
                        datasets: [{
                            label: 'Atividades',
                            data: [
                                <?php echo $total_eventos_ano; ?>,
                                <?php echo $jornalismo_total; ?>,
                                <?php echo $marketing_campanhas; ?>,
                                <?php echo $aniversariantes_mes; ?>,
                                <?php echo $contratos_ativos; ?>
                            ],
                            backgroundColor: 'rgba(231,76,60,0.2)',
                            borderColor: '#e74c3c',
                            pointBackgroundColor: '#e74c3c'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { 
                            r: { 
                                beginAtZero: true, 
                                grid: { color: 'rgba(255,255,255,0.1)' },
                                ticks: { color: 'white', backdropColor: 'transparent', font: { size: 8 } }
                            } 
                        },
                        plugins: { legend: { display: false } },
                        animation: {
                            duration: 1500,
                            easing: 'easeInOutQuad'
                        }
                    }
                });
            }
        }

        // =====================================================
        // CONTROLE DE SLIDES
        // =====================================================
        function iniciarTimer() {
            if (timerInterval) clearInterval(timerInterval);
            timeLeft = 30;
            atualizarTimerDisplay();
            
            timerInterval = setInterval(() => {
                if (!isPaused) {
                    timeLeft--;
                    atualizarTimerDisplay();
                    
                    const progress = ((30 - timeLeft) / 30) * 100;
                    document.getElementById('progressBar').style.width = progress + '%';
                    
                    if (timeLeft <= 0) {
                        nextSlide();
                    }
                }
            }, 1000);
        }

        function atualizarTimerDisplay() {
            for (let i = 1; i <= totalSlides; i++) {
                const timer = document.getElementById(`timer${i}`);
                if (timer) timer.textContent = timeLeft + 's';
            }
        }

        function nextSlide() {
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
            });
            
            currentSlide++;
            if (currentSlide > totalSlides) currentSlide = 1;
            
            document.getElementById(`slide${currentSlide}`).classList.add('active');
            iniciarTimer();
            iniciarContagemNumeros();
        }

        function prevSlide() {
            document.querySelectorAll('.slide').forEach(slide => {
                slide.classList.remove('active');
            });
            
            currentSlide--;
            if (currentSlide < 1) currentSlide = totalSlides;
            
            document.getElementById(`slide${currentSlide}`).classList.add('active');
            iniciarTimer();
            iniciarContagemNumeros();
        }

        function togglePause() {
            isPaused = !isPaused;
            const btn = document.getElementById('btnPause');
            btn.innerHTML = isPaused ? '<i class="fas fa-play"></i>' : '<i class="fas fa-pause"></i>';
            
            if (!isPaused) {
                iniciarTimer();
            }
        }

        // Animação periódica nos cards (suave)
        setInterval(() => {
            document.querySelectorAll('.stat-card').forEach((card, index) => {
                setTimeout(() => {
                    card.style.transform = 'scale(1.01)';
                    setTimeout(() => {
                        card.style.transform = 'scale(1)';
                    }, 150);
                }, index * 80);
            });
        }, 4000);
    </script>
</body>
</html>