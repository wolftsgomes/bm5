<?php
// modules/eventos/pages/eventos.php
// Lista de eventos com filtros - ATUALIZADO COM NOVOS CAMPOS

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

// Buscar tipos de evento únicos para o filtro
$query = "SELECT DISTINCT tipo FROM eventos WHERE tipo IS NOT NULL ORDER BY tipo";
$stmt = $db->query($query);
$tipos_evento = $stmt->fetchAll();

// Buscar UBM únicas para o filtro
$query = "SELECT DISTINCT ubm FROM eventos WHERE ubm IS NOT NULL AND ubm != '' ORDER BY ubm";
$stmt = $db->query($query);
$ubms = $stmt->fetchAll();
?>

<div class="eventos-page">
    <!-- Filtros -->
    <div class="filters" style="margin-bottom: 20px; background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-filter" style="color: #e74c3c;"></i> Filtrar Eventos
        </h3>
        <div class="filter-group" style="display: flex; flex-wrap: wrap; gap: 15px;">
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-type" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Tipo de Evento</label>
                <select id="filter-type" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <?php foreach ($tipos_evento as $tipo): ?>
                    <option value="<?php echo htmlspecialchars($tipo['tipo']); ?>">
                        <?php echo htmlspecialchars($tipo['tipo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-status" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Status</label>
                <select id="filter-status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <option value="planejado">Planejado</option>
                    <option value="agendado">Agendado</option>
                    <option value="realizado">Realizado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="reagendado">Reagendado</option>
                </select>
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-date-start" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Data Início</label>
                <input type="date" id="filter-date-start" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-date-end" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Data Fim</label>
                <input type="date" id="filter-date-end" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-municipio" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Município</label>
                <input type="text" id="filter-municipio" placeholder="Digite o município..." style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-ubm" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">UBM</label>
                <select id="filter-ubm" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todas</option>
                    <?php foreach ($ubms as $ubm): ?>
                    <option value="<?php echo htmlspecialchars($ubm['ubm']); ?>">
                        <?php echo htmlspecialchars($ubm['ubm']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-cerimonial" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Responsável Cerimonial</label>
                <select id="filter-cerimonial" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <option value="propria_ubm">A própria UBM</option>
                    <option value="bm5_ccsbm">BM5 - CCSBM</option>
                    <option value="secom_prefeitura">SECOM Prefeitura</option>
                    <option value="secom_estado">SECOM Estado</option>
                    <option value="outro">Outro</option>
                </select>
            </div>
            
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="filter-tipo-apoio" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Tipo de Apoio</label>
                <select id="filter-tipo-apoio" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <option value="com_apoio">Com apoio BM5</option>
                    <option value="sem_apoio">Sem apoio</option>
                    <option value="Cerimonial">Cerimonial</option>
                    <option value="Divulgação institucional">Divulgação institucional</option>
                    <option value="Cobertura fotográfica">Cobertura fotográfica</option>
                </select>
            </div>
            
            <div class="filter-item" style="display: flex; gap: 10px; align-items: flex-end;">
                <button class="btn btn-primary" onclick="aplicarFiltros()" style="padding: 10px 20px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-search"></i> Filtrar
                </button>
                <button class="btn btn-secondary" onclick="limparFiltros()" style="padding: 10px 20px; background: #95a5a6; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">
                    <i class="fas fa-eraser"></i> Limpar
                </button>
            </div>
        </div>
    </div>

    <!-- Botões de ação -->
    <div style="display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap;">
        <button class="btn btn-primary" onclick="abrirModalEvento()" style="padding: 12px 25px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-plus"></i> Novo Evento
        </button>
        <button class="btn btn-success" onclick="abrirModalUpload()" style="padding: 12px 25px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-upload"></i> Upload em Massa
        </button>
        <button class="btn btn-warning" onclick="exportarEventos('excel')" style="padding: 12px 25px; background: #f39c12; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-file-excel"></i> Exportar Excel
        </button>
        <button class="btn btn-danger" onclick="exportarEventos('pdf')" style="padding: 12px 25px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-file-pdf"></i> Exportar PDF
        </button>
    </div>

    <!-- Tabela de Eventos -->
    <div class="events-table-container" style="background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 15px rgba(0,0,0,0.1);">
        <div class="table-header" style="background: #2c3e50; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-list" style="color: #e74c3c;"></i> Lista de Eventos
            </h3>
            <button class="btn btn-primary btn-sm" onclick="carregarEventos()" style="padding: 8px 15px; background: #e74c3c; border: none; border-radius: 4px; color: white; cursor: pointer;">
                <i class="fas fa-sync-alt"></i> Atualizar
            </button>
        </div>
        
        <div class="table-responsive" style="overflow-x: auto;">
            <table id="tabela-eventos" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">ID</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Nome do Evento</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Tipo</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Data</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Local</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Município</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">UBM</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Status</th>
                        <th style="padding: 15px; text-align: left; border-bottom: 2px solid #e74c3c;">Ações</th>
                    </tr>
                </thead>
                <tbody id="events-table-body">
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px;">
                            <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
                            <p style="margin-top: 10px; color: #7f8c8d;">Carregando eventos...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal de Evento -->
<div class="modal" id="eventModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 900px; width: 95%; max-height: 90vh; overflow-y: auto;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 10;">
            <h3 id="modal-title" style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-calendar-plus" style="color: #e74c3c;"></i> Novo Evento</h3>
            <button class="close-modal" onclick="fecharModalEvento()" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <form id="eventForm">
                <input type="hidden" id="event-id">
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-tag" style="color: #e74c3c;"></i> Nome do Evento *</label>
                        <input type="text" id="event-name" required placeholder="Ex: Formatura de Soldados" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-list" style="color: #e74c3c;"></i> Tipo de Evento *</label>
                        <select id="event-type" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="">Selecione</option>
                            <option value="Solenidade Militar">Solenidade Militar</option>
                            <option value="Formatura">Formatura</option>
                            <option value="Evento Esportivo">Evento Esportivo</option>
                            <option value="Ação Social / Comunitária">Ação Social / Comunitária</option>
                            <option value="Evento Educacional">Evento Educacional</option>
                            <option value="Evento Comemorativo">Evento Comemorativo</option>
                            <option value="Audiência Pública">Audiência Pública</option>
                            <option value="Outro">Outro</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-calendar" style="color: #e74c3c;"></i> Data do Evento *</label>
                        <input type="date" id="event-date" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-clock" style="color: #e74c3c;"></i> Horário de Início *</label>
                        <input type="time" id="event-time-start" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 200px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-clock" style="color: #e74c3c;"></i> Horário de Término *</label>
                        <input type="time" id="event-time-end" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-map-marker-alt" style="color: #e74c3c;"></i> Local do Evento *</label>
                        <input type="text" id="event-location" required placeholder="Ex: Quartel do Comando Geral" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-city" style="color: #e74c3c;"></i> Município *</label>
                        <input type="text" id="event-municipio" required placeholder="Ex: Cuiabá" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-user-tie" style="color: #e74c3c;"></i> Comandante/Responsável *</label>
                        <input type="text" id="event-responsible" required placeholder="Cel BM Paulo Correia" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-building" style="color: #e74c3c;"></i> UBM *</label>
                        <input type="text" id="event-ubm" required placeholder="Ex: 1º BBM" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-users" style="color: #e74c3c;"></i> Público Estimado *</label>
                        <input type="text" id="event-public" required placeholder="Ex: 500" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-landmark" style="color: #e74c3c;"></i> Autoridades Políticas?</label>
                        <select id="event-authorities" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="Não">Não</option>
                            <option value="Sim">Sim</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row" style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group" style="flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-users-cog" style="color: #e74c3c;"></i> Responsável pelo Cerimonial *</label>
                        <select id="event-cerimonial-tipo" required onchange="toggleCerimonialOutro()" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="">Selecione</option>
                            <option value="propria_ubm">A própria UBM</option>
                            <option value="bm5_ccsbm">BM5 - CCSBM</option>
                            <option value="secom_prefeitura">SECOM - Prefeitura</option>
                            <option value="secom_estado">SECOM - Governo do Estado</option>
                            <option value="outro">Outro</option>
                        </select>
                    </div>
                    <div class="form-group" id="cerimonial-outro-group" style="display: none; flex: 1; min-width: 250px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Qual?</label>
                        <input type="text" id="event-cerimonial-outro" placeholder="Digite o responsável" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    </div>
                </div>
                
                <div class="form-row" style="margin-bottom: 20px;">
                    <div class="form-group" style="width: 100%;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-hand-holding-heart" style="color: #e74c3c;"></i> Precisa de Apoio da BM-5?</label>
                        <select id="event-precisa-apoio" onchange="toggleApoioCampos()" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                            <option value="1">Sim, precisa de apoio</option>
                            <option value="0" selected>Não, não precisa de apoio</option>
                        </select>
                    </div>
                </div>
                
                <!-- ÁREA DE APOIO - CHECKLIST COMPLETO ORGANIZADO POR GRUPOS -->
                <div id="apoio-campos" style="display: none; margin-bottom: 20px; background: #f8f9fa; padding: 20px; border-radius: 10px; border: 1px solid #e74c3c;">
                    <h4 style="color: #e74c3c; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; font-size: 1.2rem;">
                        <i class="fas fa-clipboard-check"></i> CHECKLIST COMPLETO PARA CERIMONIAL DE EVENTO
                    </h4>
                    
                    <!-- 1️⃣ Estrutura e Infraestrutura -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-hard-hat" style="color: #e74c3c; margin-right: 8px;"></i> 1️⃣ Estrutura e Infraestrutura
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Palco ou tablado"> Palco ou tablado</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Púlpito"> Púlpito</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Mesa de honra"> Mesa de honra</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Cadeiras"> Cadeiras</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Backdrop"> Backdrop</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Banner"> Banner</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Bandeiras oficiais (Brasil, Estado, Instituição)"> Bandeiras oficiais</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Iluminação"> Iluminação</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Climatização"> Climatização</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Extensões e estabilizadores"> Extensões e estabilizadores</label>
                        </div>
                    </div>
                    
                    <!-- 2️⃣ Som e Audiovisual -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-volume-up" style="color: #e74c3c; margin-right: 8px;"></i> 2️⃣ Som e Audiovisual
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Sistema de som"> Sistema de som</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Microfones"> Microfones</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Operador de som"> Operador de som</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Projetor ou telão LED"> Projetor ou telão LED</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Notebook"> Notebook</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Passador de slides"> Passador de slides</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Gravação do evento"> Gravação do evento</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Filmagem institucional"> Filmagem institucional</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Transmissão ao vivo"> Transmissão ao vivo</label>
                        </div>
                    </div>
                    
                    <!-- 3️⃣ Cerimonial / Protocolo -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-gavel" style="color: #e74c3c; margin-right: 8px;"></i> 3️⃣ Cerimonial / Protocolo
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Cerimonial"> Cerimonial</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Mestre de cerimônia"> Mestre de cerimônia</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Roteiro oficial do evento"> Roteiro oficial</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Ordem de precedência"> Ordem de precedência</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Lista de presença"> Lista de presença</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Fichas nominais"> Fichas nominais</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Placas de identificação"> Placas de identificação</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Água para mesa de honra"> Água para mesa</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Hino nacional"> Hino nacional</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Guarda-bandeira"> Guarda-bandeira</label>
                        </div>
                    </div>
                    
                    <!-- 4️⃣ Recepção e Apoio -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-handshake" style="color: #e74c3c; margin-right: 8px;"></i> 4️⃣ Recepção e Apoio
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Equipe de recepção"> Equipe de recepção</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Confecção de convite"> Confecção de convite</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Lista de inscritos"> Lista de inscritos</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Crachás"> Crachás</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Kit participante"> Kit participante</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Kit palestrante"> Kit palestrante</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Equipe de apoio"> Equipe de apoio</label>
                        </div>
                    </div>
                    
                    <!-- 5️⃣ Coffee Break -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-mug-hot" style="color: #e74c3c; margin-right: 8px;"></i> 5️⃣ Coffee Break
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Coffee Break"> Coffee Break</label>
                        </div>
                    </div>
                    
                    <!-- 6️⃣ Comunicação e Imagem -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-camera" style="color: #e74c3c; margin-right: 8px;"></i> 6️⃣ Comunicação e Imagem
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Divulgação institucional"> Divulgação institucional</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Assessoria de imprensa"> Assessoria de imprensa</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Produção de conteúdo"> Produção de conteúdo</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Mídias sociais preparadas"> Mídias sociais</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Cobertura fotográfica"> Cobertura fotográfica</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Fotógrafo oficial"> Fotógrafo oficial</label>
                        </div>
                    </div>
                    
                    <!-- 7️⃣ Segurança -->
                    <div style="margin-bottom: 20px;">
                        <h5 style="color: #2c3e50; margin-bottom: 10px; padding-bottom: 5px; border-bottom: 2px solid #e74c3c;">
                            <i class="fas fa-shield-alt" style="color: #e74c3c; margin-right: 8px;"></i> 7️⃣ Segurança
                        </h5>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Controle de acesso"> Controle de acesso</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Planejamento de segurança"> Planejamento de segurança</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Brigada de incêndio"> Brigada de incêndio</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Ambulância"> Ambulância</label>
                            <label class="checkbox-item"><input type="checkbox" name="apoio[]" value="Saídas de emergência sinalizadas"> Saídas de emergência</label>
                        </div>
                    </div>
                    
                    <!-- Campo para outro apoio (caso necessário) -->
                    <div class="form-row" id="apoio-outro-group" style="display: none; margin-top: 15px;">
                        <div class="form-group" style="width: 100%;">
                            <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Outro apoio (especifique):</label>
                            <input type="text" id="event-apoio-outro" placeholder="Digite o apoio necessário" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                        </div>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group" style="width: 100%;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;"><i class="fas fa-info-circle" style="color: #e74c3c;"></i> Informações Adicionais</label>
                        <textarea id="event-additional" rows="3" placeholder="Observações, detalhes importantes..." style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;"></textarea>
                    </div>
                </div>
            </form>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 10px; border-radius: 0 0 10px 10px; position: sticky; bottom: 0;">
            <button class="btn btn-danger" onclick="fecharModalEvento()" style="padding: 10px 20px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Cancelar</button>
            <button class="btn btn-success" onclick="salvarEvento()" style="padding: 10px 20px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Salvar Evento</button>
        </div>
    </div>
</div>

<!-- Modal de Status -->
<div class="modal" id="statusModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 500px; width: 90%;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-tag" style="color: #e74c3c;"></i> Alterar Status do Evento</h3>
            <button class="close-modal" onclick="fecharModal('statusModal')" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <input type="hidden" id="status_evento_id">
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="novo_status" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Novo Status *</label>
                <select id="novo_status" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Selecione...</option>
                    <option value="planejado">Planejado</option>
                    <option value="agendado">Agendado</option>
                    <option value="realizado">Realizado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="reagendado">Reagendado</option>
                </select>
            </div>
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="status_observacao" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Observação</label>
                <textarea id="status_observacao" rows="3" placeholder="Motivo da alteração (opcional)" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;"></textarea>
            </div>
            
            <div class="form-group">
                <label for="status_senha" style="display: block; margin-bottom: 8px; font-weight: 600; color: #2c3e50;">Assinatura com Senha *</label>
                <input type="password" id="status_senha" required placeholder="Digite sua senha para assinar" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px;">
                <small style="color: #7f8c8d; display: block; margin-top: 5px;">Esta ação ficará registrada em seu nome</small>
            </div>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end; gap: 10px;">
            <button class="btn btn-danger" onclick="fecharModal('statusModal')" style="padding: 10px 20px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Cancelar</button>
            <button class="btn btn-success" onclick="salvarStatus()" style="padding: 10px 20px; background: #27ae60; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Confirmar Alteração</button>
        </div>
    </div>
</div>

<!-- Modal de Upload -->
<div class="modal" id="uploadModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 600px; width: 90%;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-upload" style="color: #e74c3c;"></i> Upload em Massa de Eventos</h3>
            <button class="close-modal" onclick="fecharModal('uploadModal')" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" style="padding: 25px;">
            <div class="upload-area" id="uploadArea" style="border: 2px dashed #bdc3c7; border-radius: 8px; padding: 40px; text-align: center; background: #f8f9fa; cursor: pointer; transition: all 0.3s; margin-bottom: 20px;">
                <i class="fas fa-cloud-upload-alt" style="font-size: 3rem; color: #e74c3c; margin-bottom: 15px;"></i>
                <p style="color: #7f8c8d;">Arraste e solte seu arquivo .xlsx aqui ou clique para selecionar</p>
            </div>
            
            <div class="modelo-download" style="text-align: center;">
                <p><i class="fas fa-download"></i> Baixe o modelo de planilha:</p>
                <a href="../../assets/modelos/modelo_eventos.xlsx" class="btn btn-primary" download style="padding: 10px 20px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
                    <i class="fas fa-file-excel"></i> Modelo de Importação
                </a>
            </div>
            
            <input type="file" id="fileInput" accept=".xlsx,.xls" style="display: none;">
        </div>
    </div>
</div>

<!-- Modal de Histórico -->
<div class="modal" id="historicoModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 800px; width: 90%;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-history" style="color: #e74c3c;"></i> Histórico do Evento</h3>
            <button class="close-modal" onclick="fecharModal('historicoModal')" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" id="historicoContent" style="padding: 25px; max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; padding: 30px;">
                <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
                <p style="color: #7f8c8d;">Carregando histórico...</p>
            </div>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end;">
            <button class="btn btn-primary" onclick="fecharModal('historicoModal')" style="padding: 10px 20px; background: #3498db; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Fechar</button>
        </div>
    </div>
</div>

<!-- Modal de Visualização -->
<div class="modal" id="viewModal">
    <div class="modal-content" style="background: white; border-radius: 10px; max-width: 800px; width: 90%;">
        <div class="modal-header" style="background: #2c3e50; color: white; padding: 20px; border-radius: 10px 10px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; display: flex; align-items: center; gap: 8px;"><i class="fas fa-eye" style="color: #e74c3c;"></i> Detalhes do Evento</h3>
            <button class="close-modal" onclick="fecharModal('viewModal')" style="background: none; border: none; color: white; font-size: 1.8rem; cursor: pointer;">&times;</button>
        </div>
        <div class="modal-body" id="viewContent" style="padding: 25px; max-height: 70vh; overflow-y: auto;">
            <div style="text-align: center; padding: 30px;">
                <div class="spinner" style="border: 4px solid #f3f3f3; border-top: 4px solid #e74c3c; border-radius: 50%; width: 50px; height: 50px; animation: spin 1s linear infinite; margin: 0 auto 15px;"></div>
                <p style="color: #7f8c8d;">Carregando detalhes...</p>
            </div>
        </div>
        <div class="modal-footer" style="background: #f8f9fa; padding: 20px; border-top: 1px solid #ddd; display: flex; justify-content: flex-end;">
            <button class="btn btn-primary" onclick="fecharModal('viewModal')" style="padding: 10px 20px; background: #3498db; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer;">Fechar</button>
        </div>
    </div>
</div>

<script src="modules/eventos/assets/js/eventos.js"></script>

<style>
.checkbox-item {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 5px;
    cursor: pointer;
    transition: background 0.3s;
    border-radius: 4px;
    background: white;
    border: 1px solid #eee;
}

.checkbox-item:hover {
    background: #fef5f5;
    border-color: #e74c3c;
}

.checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #e74c3c;
}

.checkbox-item:has(input:checked) {
    background: #fef5f5;
    border-color: #e74c3c;
    font-weight: 500;
}

/* Estilo para os títulos das seções */
h5 {
    font-size: 1rem;
    font-weight: 600;
    margin-top: 15px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
}

h5 i {
    font-size: 1.1rem;
}
</style>