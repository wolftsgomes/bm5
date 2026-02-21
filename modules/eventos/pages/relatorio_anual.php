<?php
// modules/eventos/pages/relatorio_anual.php
// Relatório Anual - SEM ANIMAÇÕES

// Definir caminho absoluto
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR);
}

require_once ROOT_PATH . 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Parâmetros
$ano_inicio = isset($_GET['ano_inicio']) ? intval($_GET['ano_inicio']) : date('Y');
$ano_fim = isset($_GET['ano_fim']) ? intval($_GET['ano_fim']) : date('Y');
$tipo_filtro = $_GET['tipo_filtro'] ?? 'anual';
$tipo_evento = $_GET['tipo_evento'] ?? '';
$status = $_GET['status'] ?? '';
$municipio = $_GET['municipio'] ?? '';

// Buscar todos os anos disponíveis
$query = "SELECT DISTINCT YEAR(data) as ano FROM eventos ORDER BY ano DESC";
$stmt = $db->query($query);
$anos_disponiveis = $stmt->fetchAll();

// Buscar tipos de evento
$query = "SELECT DISTINCT tipo FROM eventos WHERE tipo IS NOT NULL ORDER BY tipo";
$stmt = $db->query($query);
$tipos = $stmt->fetchAll();

// Buscar municípios
$query = "SELECT DISTINCT municipio FROM eventos WHERE municipio IS NOT NULL ORDER BY municipio";
$stmt = $db->query($query);
$municipios = $stmt->fetchAll();

// Construir WHERE baseado nos filtros
$where_conditions = [];
$params = [];

if ($tipo_filtro === 'anual') {
    $where_conditions[] = "YEAR(data) = :ano";
    $params[':ano'] = $ano_inicio;
} elseif ($tipo_filtro === 'periodo') {
    $where_conditions[] = "YEAR(data) BETWEEN :ano_inicio AND :ano_fim";
    $params[':ano_inicio'] = $ano_inicio;
    $params[':ano_fim'] = $ano_fim;
}

if (!empty($tipo_evento)) {
    $where_conditions[] = "tipo = :tipo";
    $params[':tipo'] = $tipo_evento;
}

if (!empty($status)) {
    $where_conditions[] = "status = :status";
    $params[':status'] = $status;
}

if (!empty($municipio)) {
    $where_conditions[] = "municipio LIKE :municipio";
    $params[':municipio'] = "%$municipio%";
}

$where_sql = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

// =====================================================
// ESTATÍSTICAS GERAIS
// =====================================================

// Total de eventos
$query = "SELECT COUNT(*) as total FROM eventos $where_sql";
$stmt = $db->prepare($query);
$stmt->execute($params);
$total_eventos = $stmt->fetch()['total'];

// Eventos por status
$query = "SELECT status, COUNT(*) as total FROM eventos $where_sql GROUP BY status";
$stmt = $db->prepare($query);
$stmt->execute($params);
$eventos_por_status = [];
while ($row = $stmt->fetch()) {
    $eventos_por_status[$row['status']] = $row['total'];
}

// Eventos por tipo
$query = "SELECT tipo, COUNT(*) as total FROM eventos $where_sql GROUP BY tipo ORDER BY total DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$eventos_por_tipo = $stmt->fetchAll();

// Eventos por responsável cerimonial
$query = "SELECT 
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'propria_ubm' THEN 1 ELSE 0 END) as propria_ubm,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'bm5_ccsbm' THEN 1 ELSE 0 END) as bm5_ccsbm,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'secom_prefeitura' THEN 1 ELSE 0 END) as secom_prefeitura,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'secom_estado' THEN 1 ELSE 0 END) as secom_estado,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'outro' THEN 1 ELSE 0 END) as outro
          FROM eventos $where_sql";
$stmt = $db->prepare($query);
$stmt->execute($params);
$responsaveis = $stmt->fetch();

// Eventos por mês/ano (para gráfico)
if ($tipo_filtro === 'anual') {
    $query = "SELECT MONTH(data) as mes, COUNT(*) as total 
              FROM eventos 
              WHERE YEAR(data) = :ano
              GROUP BY MONTH(data)
              ORDER BY mes";
    $stmt = $db->prepare($query);
    $stmt->execute([':ano' => $ano_inicio]);
    $eventos_por_mes = $stmt->fetchAll();
    
    $dados_mensais = array_fill(1, 12, 0);
    foreach ($eventos_por_mes as $item) {
        $dados_mensais[$item['mes']] = (int)$item['total'];
    }
    $grafico_labels = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
    $grafico_dados = array_values($dados_mensais);
    $grafico_titulo = "Distribuição Mensal - $ano_inicio";
    $grafico_tipo = 'bar';
    
} elseif ($tipo_filtro === 'periodo') {
    $query = "SELECT YEAR(data) as ano, COUNT(*) as total 
              FROM eventos 
              WHERE YEAR(data) BETWEEN :ano_inicio AND :ano_fim
              GROUP BY YEAR(data)
              ORDER BY ano";
    $stmt = $db->prepare($query);
    $stmt->execute([':ano_inicio' => $ano_inicio, ':ano_fim' => $ano_fim]);
    $eventos_por_ano_periodo = $stmt->fetchAll();
    
    $grafico_labels = [];
    $grafico_dados = [];
    foreach ($eventos_por_ano_periodo as $item) {
        $grafico_labels[] = (string)$item['ano'];
        $grafico_dados[] = (int)$item['total'];
    }
    $grafico_titulo = "Distribuição por Ano - $ano_inicio a $ano_fim";
    $grafico_tipo = 'bar';
    
} else {
    $query = "SELECT YEAR(data) as ano, COUNT(*) as total 
              FROM eventos 
              GROUP BY YEAR(data)
              ORDER BY ano";
    $stmt = $db->query($query);
    $eventos_por_ano = $stmt->fetchAll();
    
    $grafico_labels = [];
    $grafico_dados = [];
    foreach ($eventos_por_ano as $item) {
        $grafico_labels[] = (string)$item['ano'];
        $grafico_dados[] = (int)$item['total'];
    }
    $grafico_titulo = "Distribuição por Ano - Todos os Registros";
    $grafico_tipo = 'bar';
}

// Eventos por município
$query = "SELECT municipio, COUNT(*) as total 
          FROM eventos $where_sql 
          GROUP BY municipio 
          ORDER BY total DESC 
          LIMIT 10";
$stmt = $db->prepare($query);
$stmt->execute($params);
$eventos_por_municipio = $stmt->fetchAll();

// Eventos com apoio
$query = "SELECT COUNT(*) as total FROM eventos $where_sql AND (precisa_apoio = 1 OR (apoio_necessario IS NOT NULL AND apoio_necessario != '' AND apoio_necessario NOT LIKE '%Não necessita%'))";
$stmt = $db->prepare($query);
$stmt->execute($params);
$eventos_com_apoio = $stmt->fetch()['total'];
?>

<!-- CONTEÚDO DO RELATÓRIO ANUAL -->
<div class="relatorio-anual-page">
    <!-- Filtros -->
    <div class="filters" style="margin-bottom: 25px; background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <h3 style="margin-bottom: 20px; color: #2c3e50; display: flex; align-items: center; gap: 8px; font-size: 1.4rem;">
            <i class="fas fa-chart-bar" style="color: #e74c3c;"></i> Relatório Anual de Eventos
        </h3>
        
        <form method="GET" action="" style="display: flex; flex-direction: column; gap: 20px;">
            <input type="hidden" name="modulo" value="eventos">
            <input type="hidden" name="pagina" value="relatorio_anual">
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 250px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Tipo de Visualização</label>
                    <select name="tipo_filtro" id="tipo_filtro" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;" onchange="toggleAnoPeriodo()">
                        <option value="anual" <?php echo $tipo_filtro == 'anual' ? 'selected' : ''; ?>>📅 Anual (um ano específico)</option>
                        <option value="periodo" <?php echo $tipo_filtro == 'periodo' ? 'selected' : ''; ?>>📆 Período (anos X a Y)</option>
                        <option value="total" <?php echo $tipo_filtro == 'total' ? 'selected' : ''; ?>>📊 Total (todos os anos)</option>
                    </select>
                </div>
            </div>
            
            <div id="ano_unico" style="display: <?php echo $tipo_filtro == 'anual' ? 'flex' : 'none'; ?>; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 250px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Selecione o Ano</label>
                    <select name="ano_inicio" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <?php 
                        $anos_lista = [];
                        foreach ($anos_disponiveis as $ano) {
                            $anos_lista[] = $ano['ano'];
                        }
                        $ano_atual = date('Y');
                        if (!in_array($ano_atual, $anos_lista)) $anos_lista[] = $ano_atual;
                        if (!in_array($ano_atual+1, $anos_lista)) $anos_lista[] = $ano_atual+1;
                        rsort($anos_lista);
                        
                        foreach ($anos_lista as $ano): 
                        ?>
                        <option value="<?php echo $ano; ?>" <?php echo $ano_inicio == $ano ? 'selected' : ''; ?>>
                            <?php echo $ano; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div id="ano_periodo" style="display: <?php echo $tipo_filtro == 'periodo' ? 'flex' : 'none'; ?>; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Ano Início</label>
                    <select name="ano_inicio" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <?php 
                        $anos_lista = [];
                        foreach ($anos_disponiveis as $ano) {
                            $anos_lista[] = $ano['ano'];
                        }
                        rsort($anos_lista);
                        foreach ($anos_lista as $ano): 
                        ?>
                        <option value="<?php echo $ano; ?>" <?php echo $ano_inicio == $ano ? 'selected' : ''; ?>>
                            <?php echo $ano; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Ano Fim</label>
                    <select name="ano_fim" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <?php 
                        $anos_lista = [];
                        foreach ($anos_disponiveis as $ano) {
                            $anos_lista[] = $ano['ano'];
                        }
                        sort($anos_lista);
                        foreach ($anos_lista as $ano): 
                        ?>
                        <option value="<?php echo $ano; ?>" <?php echo $ano_fim == $ano ? 'selected' : ''; ?>>
                            <?php echo $ano; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Tipo de Evento</label>
                    <select name="tipo_evento" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <option value="">Todos</option>
                        <?php foreach ($tipos as $t): ?>
                        <option value="<?php echo htmlspecialchars($t['tipo']); ?>" <?php echo $tipo_evento == $t['tipo'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($t['tipo']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Status</label>
                    <select name="status" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <option value="">Todos</option>
                        <option value="planejado" <?php echo $status == 'planejado' ? 'selected' : ''; ?>>Planejado</option>
                        <option value="agendado" <?php echo $status == 'agendado' ? 'selected' : ''; ?>>Agendado</option>
                        <option value="realizado" <?php echo $status == 'realizado' ? 'selected' : ''; ?>>Realizado</option>
                        <option value="cancelado" <?php echo $status == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        <option value="reagendado" <?php echo $status == 'reagendado' ? 'selected' : ''; ?>>Reagendado</option>
                    </select>
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Município</label>
                    <select name="municipio" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
                        <option value="">Todos</option>
                        <?php foreach ($municipios as $m): ?>
                        <option value="<?php echo htmlspecialchars($m['municipio']); ?>" <?php echo $municipio == $m['municipio'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m['municipio']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div style="display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary" style="padding: 14px 30px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; font-size: 1rem; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-search"></i> Gerar Relatório
                </button>
                <a href="?modulo=eventos&pagina=relatorio_anual" class="btn btn-secondary" style="padding: 14px 30px; background: #95a5a6; border: none; border-radius: 5px; color: white; font-weight: 600; font-size: 1rem; text-decoration: none; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-eraser"></i> Limpar Filtros
                </a>                
            </div>
        </form>
    </div>

    <!-- Cards de Estatísticas -->
    <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
        <div class="card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 4px solid #e74c3c;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 class="card-title" style="font-size: 1rem; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Total de Eventos</h3>
                <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; background-color: #e74c3c; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
            <div class="card-value" style="font-size: 2.2rem; font-weight: 700; color: #e74c3c; margin-bottom: 5px;"><?php echo $total_eventos; ?></div>
            <p class="card-description" style="font-size: 0.9rem; color: #95a5a6;">
                <?php 
                if ($tipo_filtro == 'anual') echo "Ano: $ano_inicio";
                elseif ($tipo_filtro == 'periodo') echo "Período: $ano_inicio - $ano_fim";
                else echo "Todos os anos";
                ?>
            </p>
        </div>
        
        <div class="card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 4px solid #3498db;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 class="card-title" style="font-size: 1rem; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Eventos Realizados</h3>
                <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; background-color: #3498db; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
            <div class="card-value" style="font-size: 2.2rem; font-weight: 700; color: #3498db; margin-bottom: 5px;"><?php echo $eventos_por_status['realizado'] ?? 0; ?></div>
            <p class="card-description" style="font-size: 0.9rem; color: #95a5a6;"><?php echo $total_eventos > 0 ? round(($eventos_por_status['realizado'] ?? 0) * 100 / $total_eventos, 1) : 0; ?>% do total</p>
        </div>
        
        <div class="card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 4px solid #f39c12;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 class="card-title" style="font-size: 1rem; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Eventos Planejados</h3>
                <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; background-color: #f39c12; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-tag"></i>
                </div>
            </div>
            <div class="card-value" style="font-size: 2.2rem; font-weight: 700; color: #f39c12; margin-bottom: 5px;"><?php echo $eventos_por_status['planejado'] ?? 0; ?></div>
            <p class="card-description" style="font-size: 0.9rem; color: #95a5a6;"><?php echo $total_eventos > 0 ? round(($eventos_por_status['planejado'] ?? 0) * 100 / $total_eventos, 1) : 0; ?>% do total</p>
        </div>
        
        <div class="card" style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); border-left: 4px solid #27ae60;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h3 class="card-title" style="font-size: 1rem; color: #7f8c8d; font-weight: 600; text-transform: uppercase;">Eventos com Apoio</h3>
                <div class="card-icon" style="width: 50px; height: 50px; border-radius: 50%; background-color: #27ae60; display: flex; align-items: center; justify-content: center; color: white;">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
            </div>
            <div class="card-value" style="font-size: 2.2rem; font-weight: 700; color: #27ae60; margin-bottom: 5px;"><?php echo $eventos_com_apoio; ?></div>
            <p class="card-description" style="font-size: 0.9rem; color: #95a5a6;"><?php echo $total_eventos > 0 ? round($eventos_com_apoio * 100 / $total_eventos, 1) : 0; ?>% do total</p>
        </div>
    </div>

    <!-- GRÁFICO PRINCIPAL -->
    <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px;">
        <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
            <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-chart-line" style="color: #e74c3c;"></i> <?php echo $grafico_titulo; ?>
            </h3>
        </div>
        <div class="item-content" style="padding: 20px; height: 350px; position: relative;">
            <canvas id="graficoPrincipal" style="max-height: 310px; width: 100%;"></canvas>
        </div>
    </div>

    <!-- GRÁFICOS SECUNDÁRIOS -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px;">
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-chart-pie" style="color: #e74c3c;"></i> Eventos por Tipo
                </h3>
            </div>
            <div class="item-content" style="padding: 20px; height: 300px; position: relative;">
                <canvas id="graficoTipo" style="max-height: 260px; width: 100%;"></canvas>
                <?php if (empty($eventos_por_tipo)): ?>
                <p style="text-align: center; color: #7f8c8d; padding: 20px;">Nenhum dado disponível</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-users-cog" style="color: #e74c3c;"></i> Responsáveis pelo Cerimonial
                </h3>
            </div>
            <div class="item-content" style="padding: 20px; height: 300px; position: relative;">
                <canvas id="graficoResponsaveis" style="max-height: 260px; width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- TABELAS E STATUS -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-city" style="color: #e74c3c;"></i> Top 10 Municípios
                </h3>
            </div>
            <div class="item-content" style="padding: 20px;">
                <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Posição</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Município</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Quantidade</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $pos = 1;
                            foreach ($eventos_por_municipio as $municipio): 
                            ?>
                            <tr style="border-bottom: 1px solid #eee;">
                                <td style="padding: 12px;"><strong>#<?php echo $pos++; ?></strong></td>
                                <td style="padding: 12px;"><?php echo htmlspecialchars($municipio['municipio']); ?></td>
                                <td style="padding: 12px;"><?php echo $municipio['total']; ?></td>
                                <td style="padding: 12px;"><?php echo $total_eventos > 0 ? round($municipio['total'] * 100 / $total_eventos, 1) : 0; ?>%</td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($eventos_por_municipio)): ?>
                            <tr>
                                <td colspan="4" style="padding: 20px; text-align: center; color: #7f8c8d;">Nenhum dado disponível</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-tags" style="color: #e74c3c;"></i> Distribuição por Status
                </h3>
            </div>
            <div class="item-content" style="padding: 20px;">
                <div style="display: flex; flex-direction: column; gap: 15px;">
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #f39c12;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><strong>Planejados</strong></span>
                            <span style="font-weight: 700;"><?php echo $eventos_por_status['planejado'] ?? 0; ?></span>
                        </div>
                        <div style="height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?php echo $total_eventos > 0 ? (($eventos_por_status['planejado'] ?? 0) * 100 / $total_eventos) : 0; ?>%; background: #f39c12;"></div>
                        </div>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #3498db;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><strong>Agendados</strong></span>
                            <span style="font-weight: 700;"><?php echo $eventos_por_status['agendado'] ?? 0; ?></span>
                        </div>
                        <div style="height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?php echo $total_eventos > 0 ? (($eventos_por_status['agendado'] ?? 0) * 100 / $total_eventos) : 0; ?>%; background: #3498db;"></div>
                        </div>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #27ae60;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><strong>Realizados</strong></span>
                            <span style="font-weight: 700;"><?php echo $eventos_por_status['realizado'] ?? 0; ?></span>
                        </div>
                        <div style="height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?php echo $total_eventos > 0 ? (($eventos_por_status['realizado'] ?? 0) * 100 / $total_eventos) : 0; ?>%; background: #27ae60;"></div>
                        </div>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #e74c3c;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><strong>Cancelados</strong></span>
                            <span style="font-weight: 700;"><?php echo $eventos_por_status['cancelado'] ?? 0; ?></span>
                        </div>
                        <div style="height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?php echo $total_eventos > 0 ? (($eventos_por_status['cancelado'] ?? 0) * 100 / $total_eventos) : 0; ?>%; background: #e74c3c;"></div>
                        </div>
                    </div>
                    
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; border-left: 4px solid #9b59b6;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                            <span><strong>Reagendados</strong></span>
                            <span style="font-weight: 700;"><?php echo $eventos_por_status['reagendado'] ?? 0; ?></span>
                        </div>
                        <div style="height: 8px; background: #ecf0f1; border-radius: 4px; overflow: hidden;">
                            <div style="height: 100%; width: <?php echo $total_eventos > 0 ? (($eventos_por_status['reagendado'] ?? 0) * 100 / $total_eventos) : 0; ?>%; background: #9b59b6;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Função para mostrar/esconder campos de ano
function toggleAnoPeriodo() {
    const tipo = document.getElementById('tipo_filtro').value;
    document.getElementById('ano_unico').style.display = tipo === 'anual' ? 'flex' : 'none';
    document.getElementById('ano_periodo').style.display = tipo === 'periodo' ? 'flex' : 'none';
}

// Função para exportar relatório Excel
function exportarRelatorio() {
    const params = new URLSearchParams(window.location.search);
    params.set('exportar', 'excel');
    window.location.href = '/api/exportar.php?' + params.toString();
}

// Função para exportar relatório PDF
function exportarRelatorioPDF() {
    const params = new URLSearchParams(window.location.search);
    params.set('exportar', 'pdf');
    window.location.href = '/api/exportar.php?' + params.toString();
}

// Dados para os gráficos
const dadosGraficoPrincipal = {
    labels: <?php echo json_encode($grafico_labels); ?>,
    dados: <?php echo json_encode($grafico_dados); ?>
};

const dadosTipo = <?php echo json_encode($eventos_por_tipo); ?>;
const dadosResponsaveis = {
    propria_ubm: <?php echo $responsaveis['propria_ubm'] ?? 0; ?>,
    bm5_ccsbm: <?php echo $responsaveis['bm5_ccsbm'] ?? 0; ?>,
    secom_prefeitura: <?php echo $responsaveis['secom_prefeitura'] ?? 0; ?>,
    secom_estado: <?php echo $responsaveis['secom_estado'] ?? 0; ?>,
    outro: <?php echo $responsaveis['outro'] ?? 0; ?>
};

// Inicialização imediata (SEM SCROLL-TRIGGERED)
document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficos();
});

function inicializarGraficos() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js não disponível');
        return;
    }
    
    // Gráfico Principal
    const ctxPrincipal = document.getElementById('graficoPrincipal')?.getContext('2d');
    if (ctxPrincipal && dadosGraficoPrincipal.labels.length > 0) {
        new Chart(ctxPrincipal, {
            type: '<?php echo $grafico_tipo; ?>',
            data: {
                labels: dadosGraficoPrincipal.labels,
                datasets: [{
                    label: 'Quantidade de Eventos',
                    data: dadosGraficoPrincipal.dados,
                    backgroundColor: '#e74c3c',
                    borderColor: '#c0392b',
                    borderWidth: 1,
                    borderRadius: 5,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        stepSize: 1,
                        ticks: { 
                            precision: 0,
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        ticks: { font: { size: 11 } },
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                animation: false // SEM ANIMAÇÃO
            }
        });
    } else if (ctxPrincipal) {
        ctxPrincipal.canvas.parentNode.innerHTML = '<p style="text-align: center; color: #7f8c8d; padding: 40px;">Nenhum dado disponível para o período selecionado</p>';
    }
    
    // Gráfico de Tipos
    const ctxTipo = document.getElementById('graficoTipo')?.getContext('2d');
    if (ctxTipo && dadosTipo.length > 0) {
        new Chart(ctxTipo, {
            type: 'doughnut',
            data: {
                labels: dadosTipo.map(item => item.tipo || 'Sem tipo'),
                datasets: [{
                    data: dadosTipo.map(item => parseInt(item.total)),
                    backgroundColor: ['#e74c3c', '#3498db', '#f39c12', '#27ae60', '#9b59b6', '#1abc9c', '#e67e22', '#95a5a6'],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { 
                            font: { size: 11 },
                            boxWidth: 12,
                            padding: 15
                        }
                    }
                },
                animation: false // SEM ANIMAÇÃO
            }
        });
    }
    
    // Gráfico de Responsáveis
    const ctxResp = document.getElementById('graficoResponsaveis')?.getContext('2d');
    if (ctxResp) {
        new Chart(ctxResp, {
            type: 'bar',
            data: {
                labels: ['Própria UBM', 'BM5-CCSBM', 'SECOM Pref.', 'SECOM Estado', 'Outro'],
                datasets: [{
                    label: 'Quantidade',
                    data: [
                        dadosResponsaveis.propria_ubm,
                        dadosResponsaveis.bm5_ccsbm,
                        dadosResponsaveis.secom_prefeitura,
                        dadosResponsaveis.secom_estado,
                        dadosResponsaveis.outro
                    ],
                    backgroundColor: '#e74c3c',
                    borderRadius: 5,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        stepSize: 1,
                        ticks: { 
                            precision: 0,
                            font: { size: 11 }
                        },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: { 
                        ticks: { font: { size: 11 } },
                        grid: { display: false }
                    }
                },
                plugins: { 
                    legend: { display: false },
                    tooltip: { enabled: true }
                },
                animation: false // SEM ANIMAÇÃO
            }
        });
    }
}
</script>