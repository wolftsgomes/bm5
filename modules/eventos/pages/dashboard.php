<?php
// modules/eventos/pages/dashboard.php
// Dashboard do módulo Eventos - SEM ANIMAÇÕES

// Definir caminho absoluto se não estiver definido
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR);
}

require_once ROOT_PATH . 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Ano corrente
$ano_atual = date('Y');

// Estatísticas do ano corrente
$stats = [];

// Total de eventos no ano
$query = "SELECT COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$stats['total_eventos_ano'] = $stmt->fetch()['total'];

// Eventos hoje
$hoje = date('Y-m-d');
$query = "SELECT COUNT(*) as total FROM eventos WHERE data = :hoje";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje]);
$stats['eventos_hoje'] = $stmt->fetch()['total'];

// Eventos futuros no ano
$query = "SELECT COUNT(*) as total FROM eventos WHERE data >= :hoje AND YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje, ':ano' => $ano_atual]);
$stats['eventos_futuros'] = $stmt->fetch()['total'];

// Eventos realizados no ano
$query = "SELECT COUNT(*) as total FROM eventos WHERE status = 'realizado' AND YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$stats['eventos_realizados'] = $stmt->fetch()['total'];

// Eventos por tipo no ano
$query = "SELECT tipo, COUNT(*) as total FROM eventos WHERE YEAR(data) = :ano GROUP BY tipo ORDER BY total DESC";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$eventos_por_tipo = $stmt->fetchAll();

// Eventos por mês no ano
$query = "SELECT MONTH(data) as mes, COUNT(*) as total 
          FROM eventos 
          WHERE YEAR(data) = :ano
          GROUP BY MONTH(data)
          ORDER BY mes";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$eventos_por_mes = $stmt->fetchAll();

// Responsáveis pelo Cerimonial no ano
$query = "SELECT 
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'propria_ubm' THEN 1 ELSE 0 END) as propria_ubm,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'bm5_ccsbm' THEN 1 ELSE 0 END) as bm5_ccsbm,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'secom_prefeitura' THEN 1 ELSE 0 END) as secom_prefeitura,
            SUM(CASE WHEN responsavel_cerimonial_tipo = 'secom_estado' THEN 1 ELSE 0 END) as secom_estado
          FROM eventos
          WHERE YEAR(data) = :ano";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$cerimonial = $stmt->fetch();

// Eventos que precisam de apoio no ano
$query = "SELECT COUNT(*) as total FROM eventos 
          WHERE YEAR(data) = :ano
          AND (apoio_necessario LIKE '%Cerimonial%' 
          OR apoio_necessario LIKE '%Cobertura fotográfica%'
          OR apoio_necessario LIKE '%Divulgação institucional%')";
$stmt = $db->prepare($query);
$stmt->execute([':ano' => $ano_atual]);
$stats['precisa_apoio'] = $stmt->fetch()['total'];

// Próximos eventos
$query = "SELECT id, nome, data, local, status FROM eventos 
          WHERE data >= :hoje 
          ORDER BY data ASC 
          LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje]);
$proximos_eventos = $stmt->fetchAll();
?>

<div class="dashboard">
    <!-- Gráficos - CARREGAMENTO IMEDIATO (SEM SCROLL-TRIGGERED) -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 20px;">
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-chart-pie" style="color: #e74c3c;"></i> Eventos por Tipo - <?php echo $ano_atual; ?>
                </h3>
            </div>
            <div class="item-content" style="padding: 20px; height: 300px; position: relative;">
                <canvas id="graficoTipo" style="max-height: 260px; width: 100%;"></canvas>
            </div>
        </div>
        
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-chart-line" style="color: #e74c3c;"></i> Eventos por Mês - <?php echo $ano_atual; ?>
                </h3>
            </div>
            <div class="item-content" style="padding: 20px; height: 300px; position: relative;">
                <canvas id="graficoMes" style="max-height: 260px; width: 100%;"></canvas>
            </div>
        </div>
        
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-users-cog" style="color: #e74c3c;"></i> Responsáveis pelo Cerimonial - <?php echo $ano_atual; ?>
                </h3>
            </div>
            <div class="item-content" style="padding: 20px; height: 300px; position: relative;">
                <canvas id="graficoCerimonial" style="max-height: 260px; width: 100%;"></canvas>
            </div>
        </div>
        
        <div class="dashboard-item" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); grid-column: span 2;">
            <div class="item-header" style="padding: 15px 20px; background: #2c3e50; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="color: white; font-size: 1.1rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-list" style="color: #e74c3c;"></i> Próximos Eventos
                </h3>
                <a href="index.php?modulo=eventos&pagina=eventos" style="padding: 5px 15px; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">Ver Todos</a>
            </div>
            <div class="item-content" style="padding: 20px;">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">ID</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Evento</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Data</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Local</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Status</th>
                                <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proximos_eventos as $evento): ?>
                            <tr>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><span style="font-family: monospace; background: #e74c3c; color: white; padding: 2px 6px; border-radius: 4px;">CCSBM-<?php echo date('Y', strtotime($evento['data'])); ?>-<?php echo str_pad($evento['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><strong><?php echo htmlspecialchars($evento['nome']); ?></strong></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo date('d/m/Y', strtotime($evento['data'])); ?></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;"><?php echo htmlspecialchars($evento['local']); ?></td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;">
                                    <span class="status-<?php echo $evento['status']; ?>" style="padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                        <?php echo ucfirst($evento['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 12px; border-bottom: 1px solid #eee;">
                                    <button class="action-btn view" onclick="verEvento(<?php echo $evento['id']; ?>)" title="Visualizar" style="width: 35px; height: 35px; border-radius: 50%; background: #3498db; border: none; color: white; cursor: pointer;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($proximos_eventos)): ?>
                            <tr>
                                <td colspan="6" style="padding: 20px; text-align: center; color: #7f8c8d;">Nenhum evento próximo encontrado</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Dados para os gráficos
const dadosTipo = <?php echo json_encode($eventos_por_tipo); ?>;
const dadosMes = <?php echo json_encode($eventos_por_mes); ?>;
const dadosCerimonial = {
    propria_ubm: <?php echo $cerimonial['propria_ubm'] ?? 0; ?>,
    bm5_ccsbm: <?php echo $cerimonial['bm5_ccsbm'] ?? 0; ?>,
    secom_prefeitura: <?php echo $cerimonial['secom_prefeitura'] ?? 0; ?>,
    secom_estado: <?php echo $cerimonial['secom_estado'] ?? 0; ?>
};

// Inicialização imediata (SEM SCROLL-TRIGGERED)
document.addEventListener('DOMContentLoaded', function() {
    inicializarGraficos();
});

function inicializarGraficos() {
    if (typeof Chart === 'undefined') {
        console.error('Chart.js não está disponível!');
        return;
    }
    
    // Gráfico de Pizza - Tipos de Evento
    const ctxTipo = document.getElementById('graficoTipo')?.getContext('2d');
    if (ctxTipo && dadosTipo.length > 0) {
        new Chart(ctxTipo, {
            type: 'doughnut',
            data: {
                labels: dadosTipo.map(item => item.tipo || 'Sem tipo'),
                datasets: [{
                    data: dadosTipo.map(item => parseInt(item.total) || 0),
                    backgroundColor: [
                        '#e74c3c', '#3498db', '#f39c12', '#27ae60', 
                        '#9b59b6', '#1abc9c', '#e67e22', '#95a5a6'
                    ],
                    borderWidth: 0,
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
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
    } else if (ctxTipo) {
        ctxTipo.canvas.parentNode.innerHTML = '<p style="text-align: center; color: #7f8c8d; padding: 20px;">Nenhum dado disponível para <?php echo $ano_atual; ?></p>';
    }
    
    // Gráfico de Barras - Eventos por Mês
    const ctxMes = document.getElementById('graficoMes')?.getContext('2d');
    if (ctxMes) {
        const meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
        const valores = Array(12).fill(0);
        
        dadosMes.forEach(item => {
            const mesIndex = parseInt(item.mes) - 1;
            valores[mesIndex] = parseInt(item.total) || 0;
        });
        
        new Chart(ctxMes, {
            type: 'bar',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Quantidade de Eventos',
                    data: valores,
                    backgroundColor: '#3498db',
                    borderRadius: 5,
                    barPercentage: 0.7,
                    categoryPercentage: 0.8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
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
    
    // Gráfico de Barras - Responsáveis pelo Cerimonial
    const ctxCerimonial = document.getElementById('graficoCerimonial')?.getContext('2d');
    if (ctxCerimonial) {
        new Chart(ctxCerimonial, {
            type: 'bar',
            data: {
                labels: ['Própria UBM', 'BM5-CCSBM', 'SECOM Prefeitura', 'SECOM Estado'],
                datasets: [{
                    label: 'Quantidade de Eventos',
                    data: [
                        dadosCerimonial.propria_ubm,
                        dadosCerimonial.bm5_ccsbm,
                        dadosCerimonial.secom_prefeitura,
                        dadosCerimonial.secom_estado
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
                        ticks: { 
                            font: { size: 11 },
                            maxRotation: 45,
                            minRotation: 45
                        },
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

// Função para ver evento
function verEvento(eventoId) {
    if (typeof window.verEvento === 'function') {
        window.verEvento(eventoId);
    } else {
        window.location.href = `index.php?modulo=eventos&pagina=eventos&id=${eventoId}`;
    }
}
</script>