<?php
// modules/eventos/pages/relatorios.php
// Relatórios de eventos - CORRIGIDO

// Definir caminho absoluto se não estiver definido
if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(dirname(__DIR__))) . DIRECTORY_SEPARATOR);
}

// Carregar configuração
$config_file = ROOT_PATH . 'config/database.php';
if (file_exists($config_file)) {
    require_once $config_file;
} else {
    die("Erro: Arquivo de configuração não encontrado em: " . $config_file);
}

$database = new Database();
$db = $database->getConnection();

// Buscar tipos de evento
$query = "SELECT DISTINCT tipo FROM eventos WHERE tipo IS NOT NULL ORDER BY tipo";
$stmt = $db->query($query);
$tipos = $stmt->fetchAll();

// Buscar municípios
$query = "SELECT DISTINCT municipio FROM eventos WHERE municipio IS NOT NULL ORDER BY municipio";
$stmt = $db->query($query);
$municipios = $stmt->fetchAll();

// Buscar anos disponíveis
$query = "SELECT DISTINCT YEAR(data) as ano FROM eventos ORDER BY ano DESC";
$stmt = $db->query($query);
$anos = $stmt->fetchAll();
?>

<div class="relatorios-page">
    <div class="filters" style="margin-bottom: 20px; background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <h3 style="margin-bottom: 20px; color: #2c3e50; display: flex; align-items: center; gap: 8px; font-size: 1.3rem;">
            <i class="fas fa-chart-bar" style="color: #e74c3c;"></i> Gerar Relatório de Eventos
        </h3>
        
        <div class="filter-group" style="margin-bottom: 15px;">
            <div class="filter-item" style="margin-bottom: 10px;">
                <label for="relatorio-tipo" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Tipo de Relatório</label>
                <select id="relatorio-tipo" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="completo">Relatório Completo</option>
                    <option value="por-tipo">Por Tipo de Evento</option>
                    <option value="por-status">Por Status</option>
                    <option value="por-periodo">Por Período</option>
                    <option value="por-municipio">Por Município</option>
                    <option value="por-ano">Por Ano</option>
                </select>
            </div>
        </div>
        
        <div class="filter-group" style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 15px;">
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-data-inicio" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Data Início</label>
                <input type="date" id="relatorio-data-inicio" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-data-fim" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Data Fim</label>
                <input type="date" id="relatorio-data-fim" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-ano" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Ano</label>
                <select id="relatorio-ano" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <?php foreach ($anos as $ano): ?>
                    <option value="<?php echo $ano['ano']; ?>"><?php echo $ano['ano']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="filter-group" style="display: flex; flex-wrap: wrap; gap: 15px; margin-bottom: 20px;">
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-tipo-evento" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Tipo de Evento</label>
                <select id="relatorio-tipo-evento" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <?php foreach ($tipos as $tipo): ?>
                    <option value="<?php echo htmlspecialchars($tipo['tipo']); ?>">
                        <?php echo htmlspecialchars($tipo['tipo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-status" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Status</label>
                <select id="relatorio-status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <option value="planejado">Planejado</option>
                    <option value="agendado">Agendado</option>
                    <option value="realizado">Realizado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="reagendado">Reagendado</option>
                </select>
            </div>
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="relatorio-municipio" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Município</label>
                <select id="relatorio-municipio" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <?php foreach ($municipios as $m): ?>
                    <option value="<?php echo htmlspecialchars($m['municipio']); ?>">
                        <?php echo htmlspecialchars($m['municipio']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <div class="filter-group">
            <div class="filter-item" style="display: flex; gap: 15px; flex-wrap: wrap;">
                <button class="btn btn-success" onclick="exportarRelatorio('excel')" style="padding: 12px 25px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-file-excel"></i> Exportar Excel
                </button>
                <button class="btn btn-danger" onclick="exportarRelatorio('pdf')" style="padding: 12px 25px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-file-pdf"></i> Exportar PDF
                </button>
                <button class="btn btn-primary" onclick="visualizarRelatorio()" style="padding: 12px 25px; background: #3498db; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-eye"></i> Visualizar
                </button>
                <button class="btn btn-secondary" onclick="limparFiltrosRelatorio()" style="padding: 12px 25px; background: #95a5a6; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-eraser"></i> Limpar Filtros
                </button>
            </div>
        </div>
    </div>
    
    <!-- Área de visualização do relatório -->
    <div class="events-table-container" id="relatorio-preview" style="display: none; margin-top: 20px;">
        <div class="table-header" style="background: #2c3e50; color: white; padding: 15px 20px; border-radius: 8px 8px 0 0;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-file-alt" style="color: #e74c3c;"></i> Prévia do Relatório
            </h3>
            <div>
                <span id="relatorio-total-eventos" style="margin-right: 15px; font-weight: 600;"></span>
                <button class="btn btn-sm btn-secondary" onclick="fecharPreview()" style="padding: 5px 10px; background: #95a5a6; border: none; border-radius: 4px; color: white; cursor: pointer;">
                    <i class="fas fa-times"></i> Fechar
                </button>
            </div>
        </div>
        <div class="table-responsive" id="relatorio-conteudo" style="background: white; padding: 20px; border-radius: 0 0 8px 8px;">
            <div style="text-align: center; padding: 40px;">
                <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
                <p style="color: #7f8c8d;">Carregando dados...</p>
            </div>
        </div>
    </div>
</div>

<script>
function visualizarRelatorio() {
    document.getElementById('relatorio-preview').style.display = 'block';
    
    const params = new URLSearchParams({
        acao: 'listar',
        tipo_evento: document.getElementById('relatorio-tipo-evento').value,
        status: document.getElementById('relatorio-status').value,
        data_inicio: document.getElementById('relatorio-data-inicio').value,
        data_fim: document.getElementById('relatorio-data-fim').value,
        municipio: document.getElementById('relatorio-municipio').value,
        ano: document.getElementById('relatorio-ano').value
    });
    
    document.getElementById('relatorio-conteudo').innerHTML = `
        <div style="text-align: center; padding: 40px;">
            <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
            <p style="color: #7f8c8d;">Carregando dados...</p>
        </div>
    `;
    
    // CORREÇÃO: Caminho absoluto com /bm5/
    fetch(`/api/eventos.php?${params.toString()}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                mostrarPreviewRelatorio(data.data);
            } else {
                throw new Error(data.erro || 'Erro ao carregar dados');
            }
        })
        .catch(error => {
            document.getElementById('relatorio-conteudo').innerHTML = `
                <div style="text-align: center; padding: 40px; color: #e74c3c;">
                    <i class="fas fa-exclamation-circle" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <p>Erro ao carregar dados: ${error.message}</p>
                    <button class="btn btn-primary" onclick="visualizarRelatorio()" style="margin-top: 15px;">
                        <i class="fas fa-sync-alt"></i> Tentar novamente
                    </button>
                </div>
            `;
        });
}

function mostrarPreviewRelatorio(eventos) {
    const conteudo = document.getElementById('relatorio-conteudo');
    const totalEventos = document.getElementById('relatorio-total-eventos');
    
    if (!eventos || eventos.length === 0) {
        conteudo.innerHTML = `
            <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                <i class="fas fa-search" style="font-size: 48px; margin-bottom: 15px; opacity: 0.5;"></i>
                <p style="font-size: 1.1rem;">Nenhum evento encontrado com os filtros selecionados.</p>
            </div>
        `;
        totalEventos.textContent = 'Total: 0 eventos';
        return;
    }
    
    totalEventos.textContent = `Total: ${eventos.length} evento(s)`;
    
    let html = `
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">ID</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Nome do Evento</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Tipo</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Data</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Local</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Município</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 2px solid #e74c3c;">Status</th>
                </tr>
            </thead>
            <tbody>
    `;
    
    eventos.forEach(evento => {
        html += `
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 12px;">#${evento.id}</td>
                <td style="padding: 12px; font-weight: 500;">${escapeHtml(evento.nome)}</td>
                <td style="padding: 12px;">${escapeHtml(evento.tipo || 'N/A')}</td>
                <td style="padding: 12px;">${formatarData(evento.data)}</td>
                <td style="padding: 12px;">${escapeHtml(evento.local)}</td>
                <td style="padding: 12px;">${escapeHtml(evento.municipio)}</td>
                <td style="padding: 12px;"><span class="status-${evento.status}">${capitalize(evento.status)}</span></td>
            </tr>
        `;
    });
    
    html += `
            </tbody>
        </table>
        <div style="margin-top: 25px; padding: 15px; background: #f8f9fa; border-radius: 5px; border-left: 4px solid #e74c3c;">
            <p style="margin: 0;"><strong>Relatório gerado em:</strong> ${new Date().toLocaleString('pt-BR')}</p>
            <p style="margin: 5px 0 0 0;"><strong>Total de eventos:</strong> ${eventos.length}</p>
            <p style="margin: 5px 0 0 0;"><strong>Filtros aplicados:</strong> ${getFiltrosDescricao()}</p>
        </div>
    `;
    
    conteudo.innerHTML = html;
}

function getFiltrosDescricao() {
    const partes = [];
    const tipo = document.getElementById('relatorio-tipo-evento').value;
    const status = document.getElementById('relatorio-status').value;
    const dataInicio = document.getElementById('relatorio-data-inicio').value;
    const dataFim = document.getElementById('relatorio-data-fim').value;
    const municipio = document.getElementById('relatorio-municipio').value;
    const ano = document.getElementById('relatorio-ano').value;
    
    if (tipo) partes.push(`Tipo: ${tipo}`);
    if (status) partes.push(`Status: ${status}`);
    if (dataInicio) partes.push(`Data início: ${formatarData(dataInicio)}`);
    if (dataFim) partes.push(`Data fim: ${formatarData(dataFim)}`);
    if (municipio) partes.push(`Município: ${municipio}`);
    if (ano) partes.push(`Ano: ${ano}`);
    
    return partes.length ? partes.join(' | ') : 'Nenhum filtro';
}

function exportarRelatorio(formato) {
    const params = new URLSearchParams({
        formato: formato,
        tipo_evento: document.getElementById('relatorio-tipo-evento').value,
        status: document.getElementById('relatorio-status').value,
        data_inicio: document.getElementById('relatorio-data-inicio').value,
        data_fim: document.getElementById('relatorio-data-fim').value,
        municipio: document.getElementById('relatorio-municipio').value,
        ano: document.getElementById('relatorio-ano').value
    });
    
    window.location.href = '/api/exportar.php?' + params.toString();
}

function limparFiltrosRelatorio() {
    document.getElementById('relatorio-tipo').value = 'completo';
    document.getElementById('relatorio-data-inicio').value = '';
    document.getElementById('relatorio-data-fim').value = '';
    document.getElementById('relatorio-ano').value = '';
    document.getElementById('relatorio-tipo-evento').value = '';
    document.getElementById('relatorio-status').value = '';
    document.getElementById('relatorio-municipio').value = '';
    
    mostrarNotificacao('Filtros limpos com sucesso!', 'success');
}

function fecharPreview() {
    document.getElementById('relatorio-preview').style.display = 'none';
}

function formatarData(data) {
    if (!data) return '';
    const partes = data.split('-');
    return partes.length === 3 ? `${partes[2]}/${partes[1]}/${partes[0]}` : data;
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function capitalize(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
}

function mostrarNotificacao(mensagem, tipo) {
    if (typeof window.mostrarNotificacao === 'function') {
        window.mostrarNotificacao(mensagem, tipo);
    } else {
        alert(mensagem);
    }
}
</script>