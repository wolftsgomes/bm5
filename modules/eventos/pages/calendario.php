<?php
// modules/eventos/pages/calendario.php
// Calendário de eventos - Versão completa e corrigida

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

// Buscar estatísticas para o calendário
$hoje = date('Y-m-d');

// Total de eventos no mês atual
$query = "SELECT COUNT(*) as total FROM eventos WHERE MONTH(data) = MONTH(CURDATE()) AND YEAR(data) = YEAR(CURDATE())";
$stmt = $db->query($query);
$eventos_mes = $stmt->fetch()['total'];

// Eventos de hoje
$query = "SELECT COUNT(*) as total FROM eventos WHERE data = :hoje";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje]);
$eventos_hoje = $stmt->fetch()['total'];

// Próximos eventos
$query = "SELECT id, nome, data, local, status FROM eventos WHERE data >= :hoje ORDER BY data ASC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute([':hoje' => $hoje]);
$proximos_eventos = $stmt->fetchAll();

// Buscar tipos para o filtro
$query = "SELECT DISTINCT tipo FROM eventos WHERE tipo IS NOT NULL ORDER BY tipo";
$stmt = $db->query($query);
$tipos = $stmt->fetchAll();
?>

<div class="calendario-page">
    <!-- Mini cards de estatísticas -->
    <div style="display: flex; gap: 15px; margin-bottom: 25px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px; background: linear-gradient(135deg, #3498db, #2980b9); padding: 15px 20px; border-radius: 10px; color: white; box-shadow: 0 4px 12px rgba(52,152,219,0.3);">
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-calendar-alt" style="font-size: 2rem; opacity: 0.9;"></i>
                <div>
                    <div style="font-size: 0.9rem; opacity: 0.9;">Eventos no Mês</div>
                    <div style="font-size: 2rem; font-weight: 700; line-height: 1.2;"><?php echo $eventos_mes; ?></div>
                </div>
            </div>
        </div>
        
        <div style="flex: 1; min-width: 200px; background: linear-gradient(135deg, #e74c3c, #c0392b); padding: 15px 20px; border-radius: 10px; color: white; box-shadow: 0 4px 12px rgba(231,76,60,0.3);">
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-calendar-day" style="font-size: 2rem; opacity: 0.9;"></i>
                <div>
                    <div style="font-size: 0.9rem; opacity: 0.9;">Eventos Hoje</div>
                    <div style="font-size: 2rem; font-weight: 700; line-height: 1.2;"><?php echo $eventos_hoje; ?></div>
                </div>
            </div>
        </div>
        
        <div style="flex: 1; min-width: 200px; background: linear-gradient(135deg, #27ae60, #229954); padding: 15px 20px; border-radius: 10px; color: white; box-shadow: 0 4px 12px rgba(39,174,96,0.3);">
            <div style="display: flex; align-items: center; gap: 15px;">
                <i class="fas fa-calendar-week" style="font-size: 2rem; opacity: 0.9;"></i>
                <div>
                    <div style="font-size: 0.9rem; opacity: 0.9;">Próximos 30 dias</div>
                    <div style="font-size: 2rem; font-weight: 700; line-height: 1.2;"><?php echo count($proximos_eventos); ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros do calendário -->
    <div class="filters" style="margin-bottom: 25px; background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 5px solid #e74c3c;">
        <h3 style="margin-bottom: 15px; color: #2c3e50; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-filter" style="color: #e74c3c;"></i> Filtros do Calendário
        </h3>
        <div class="filter-group" style="display: flex; flex-wrap: wrap; gap: 15px;">
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="calendario-tipo" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Tipo de Evento</label>
                <select id="calendario-tipo" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <?php foreach ($tipos as $tipo): ?>
                    <option value="<?php echo htmlspecialchars($tipo['tipo']); ?>">
                        <?php echo htmlspecialchars($tipo['tipo']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-item" style="flex: 1; min-width: 200px;">
                <label for="calendario-status" style="display: block; margin-bottom: 5px; font-weight: 600; color: #2c3e50;">Status</label>
                <select id="calendario-status" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="">Todos</option>
                    <option value="planejado">Planejado</option>
                    <option value="agendado">Agendado</option>
                    <option value="realizado">Realizado</option>
                    <option value="cancelado">Cancelado</option>
                    <option value="reagendado">Reagendado</option>
                </select>
            </div>
            <div class="filter-item" style="flex: 0 0 auto; display: flex; align-items: flex-end;">
                <button class="btn btn-primary" onclick="atualizarCalendario()" style="padding: 10px 25px; background: #e74c3c; border: none; border-radius: 5px; color: white; font-weight: 600; cursor: pointer; transition: all 0.3s;">
                    <i class="fas fa-sync-alt"></i> Atualizar
                </button>
            </div>
        </div>
    </div>
    
    <!-- Container do Calendário -->
    <div style="background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.1);">
        <div id="calendar"></div>
    </div>

    <!-- Próximos Eventos -->
    <div style="margin-top: 25px; background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h4 style="color: #2c3e50; margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-clock" style="color: #e74c3c;"></i> Próximos Eventos
        </h4>
        <div class="table-responsive">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f8f9fa;">
                        <th style="padding: 12px; text-align: left; color: #2c3e50;">Evento</th>
                        <th style="padding: 12px; text-align: left; color: #2c3e50;">Data</th>
                        <th style="padding: 12px; text-align: left; color: #2c3e50;">Local</th>
                        <th style="padding: 12px; text-align: left; color: #2c3e50;">Status</th>
                        <th style="padding: 12px; text-align: left; color: #2c3e50;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($proximos_eventos as $evento): ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 12px; font-weight: 500;"><?php echo htmlspecialchars($evento['nome']); ?></td>
                        <td style="padding: 12px;"><?php echo date('d/m/Y', strtotime($evento['data'])); ?></td>
                        <td style="padding: 12px;"><?php echo htmlspecialchars($evento['local']); ?></td>
                        <td style="padding: 12px;">
                            <span class="status-<?php echo $evento['status']; ?>" style="padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                <?php echo ucfirst($evento['status']); ?>
                            </span>
                        </td>
                        <td style="padding: 12px;">
                            <button class="btn btn-sm btn-primary" onclick="verEvento(<?php echo $evento['id']; ?>)" style="padding: 6px 12px; background: #3498db; border: none; border-radius: 4px; color: white; cursor: pointer;">
                                <i class="fas fa-eye"></i> Ver
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($proximos_eventos)): ?>
                    <tr>
                        <td colspan="5" style="padding: 20px; text-align: center; color: #7f8c8d;">
                            Nenhum evento futuro encontrado
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Links para FullCalendar -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/pt-br.js"></script>

<script>
// Variável global do calendário
let calendar = null;

// Inicialização
document.addEventListener('DOMContentLoaded', function() {
    console.log('Inicializando calendário...');
    if (document.getElementById('calendar')) {
        inicializarCalendario();
    }
});

// Função para inicializar o calendário
function inicializarCalendario() {
    const calendarEl = document.getElementById('calendar');
    
    if (!calendarEl) return;
    
    calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'pt-br',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today: 'Hoje',
            month: 'Mês',
            week: 'Semana',
            day: 'Dia'
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            carregarEventosCalendario(fetchInfo.start, fetchInfo.end, successCallback, failureCallback);
        },
        eventClick: function(info) {
            verEvento(info.event.id);
        },
        eventDidMount: function(info) {
            // Adicionar tooltip
            info.el.setAttribute('title', 
                info.event.title + '\n' + 
                (info.event.extendedProps.local || 'Local não informado') + '\n' +
                'Status: ' + (info.event.extendedProps.status || 'N/A')
            );
            
            // Adicionar estilo personalizado
            info.el.style.borderRadius = '6px';
            info.el.style.padding = '4px 6px';
            info.el.style.fontSize = '0.85rem';
            info.el.style.fontWeight = '500';
            info.el.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
            info.el.style.transition = 'all 0.3s';
            info.el.style.cursor = 'pointer';
            
            info.el.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 4px 10px rgba(0,0,0,0.15)';
            });
            
            info.el.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '0 2px 5px rgba(0,0,0,0.1)';
            });
        },
        height: 'auto',
        firstDay: 0,
        slotMinTime: '06:00:00',
        slotMaxTime: '22:00:00',
        allDayText: 'Dia inteiro',
        noEventsText: 'Nenhum evento encontrado',
        loading: function(isLoading) {
            if (isLoading) {
                console.log('Carregando eventos...');
            } else {
                console.log('Eventos carregados');
            }
        }
    });
    
    calendar.render();
    console.log('Calendário inicializado com sucesso');
}

// Função para carregar eventos via API
function carregarEventosCalendario(start, end, successCallback, failureCallback) {
    const tipo = document.getElementById('calendario-tipo')?.value || '';
    const status = document.getElementById('calendario-status')?.value || '';
    
    const params = new URLSearchParams({
        acao: 'listar',
        data_inicio: start.toISOString().split('T')[0],
        data_fim: end.toISOString().split('T')[0]
    });
    
    if (tipo) params.append('tipo', tipo);
    if (status) params.append('status', status);
    
    console.log('Carregando eventos para o período:', start.toISOString().split('T')[0], 'até', end.toISOString().split('T')[0]);
    
    // CORREÇÃO: Caminho absoluto com /bm5/
    // CORREÇÃO: Caminho absoluto com detecção automática
    const apiBase = window.location.pathname.includes('/bm5/') ? '/bm5/api/' : '/api/';
    fetch(`${apiBase}eventos.php?${params.toString()}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erro HTTP: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const eventos = data.data.map(evento => ({
                    id: evento.id,
                    title: evento.nome,
                    start: evento.data,
                    allDay: true,
                    backgroundColor: getCorStatus(evento.status),
                    borderColor: getCorStatus(evento.status),
                    textColor: '#ffffff',
                    extendedProps: {
                        local: evento.local,
                        municipio: evento.municipio,
                        tipo: evento.tipo,
                        status: evento.status,
                        horario: `${evento.hora_inicio} - ${evento.hora_termino}`
                    }
                }));
                console.log(`${eventos.length} eventos carregados para o calendário`);
                successCallback(eventos);
            } else {
                console.error('Erro na API:', data.erro);
                failureCallback(data.erro);
            }
        })
        .catch(error => {
            console.error('Erro ao carregar eventos:', error);
            failureCallback(error);
        });
}

// Função para obter cor baseada no status
function getCorStatus(status) {
    const cores = {
        'planejado': '#f39c12',
        'agendado': '#3498db',
        'realizado': '#27ae60',
        'cancelado': '#e74c3c',
        'reagendado': '#9b59b6'
    };
    return cores[status] || '#95a5a6';
}

// Função para atualizar o calendário
function atualizarCalendario() {
    if (calendar) {
        console.log('Atualizando calendário com novos filtros...');
        calendar.refetchEvents();
        mostrarNotificacao('Calendário atualizado!', 'success');
    }
}

// Função para ver evento
function verEvento(eventoId) {
    if (typeof window.verEvento === 'function') {
        window.verEvento(eventoId);
    } else {
        console.log('Visualizar evento ID:', eventoId);
        window.location.href = `index.php?modulo=eventos&pagina=eventos&id=${eventoId}`;
    }
}

// Função auxiliar para notificações (CORRIGIDA - sem recursão)
function mostrarNotificacao(mensagem, tipo = 'info') {
    if (typeof window.mostrarNotificacao === 'function') {
        window.mostrarNotificacao(mensagem, tipo);
    } else {
        console.log(`[${tipo.toUpperCase()}] ${mensagem}`);
        if (tipo === 'error') {
            alert(mensagem);
        }
    }
}

// Estilos adicionais para o calendário
(function addCalendarStyles() {
    if (!document.getElementById('calendar-styles')) {
        const style = document.createElement('style');
        style.id = 'calendar-styles';
        style.textContent = `
            .fc-toolbar-title {
                color: #2c3e50 !important;
                font-weight: 600 !important;
                font-size: 1.5rem !important;
            }
            .fc-button-primary {
                background-color: #e74c3c !important;
                border-color: #e74c3c !important;
            }
            .fc-button-primary:hover {
                background-color: #c0392b !important;
                border-color: #c0392b !important;
            }
            .fc-button-primary:disabled {
                background-color: #95a5a6 !important;
                border-color: #95a5a6 !important;
            }
            .fc-day-today {
                background-color: rgba(231, 76, 60, 0.05) !important;
            }
            .fc-event {
                cursor: pointer;
                transition: all 0.2s;
            }
            .fc-event:hover {
                opacity: 0.9;
                transform: scale(1.02);
            }
            .fc-daygrid-day-number {
                color: #2c3e50;
                font-weight: 500;
            }
            .fc-col-header-cell-cushion {
                color: #2c3e50;
                font-weight: 600;
            }
        `;
        document.head.appendChild(style);
    }
})();
</script>