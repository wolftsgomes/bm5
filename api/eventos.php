<?php
// api/eventos.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Definir caminho absoluto
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Carregar configurações
require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'config/session.php';

// Iniciar sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticação
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'erro' => 'Não autenticado']);
    exit();
}

$database = new Database();
$db = $database->getConnection();
$usuario_id = $_SESSION['usuario_id'];
$tipo_usuario = $_SESSION['usuario_tipo'];

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

try {
    switch ($acao) {
        case 'listar':
            listarEventos($db);
            break;
        case 'salvar':
            salvarEvento($db, $usuario_id, $tipo_usuario);
            break;
        case 'get':
            getEvento($db);
            break;
        case 'excluir':
            excluirEvento($db, $usuario_id, $tipo_usuario);
            break;
        case 'historico':
            getHistorico($db);
            break;
        default:
            echo json_encode(['success' => false, 'erro' => 'Ação inválida']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'erro' => $e->getMessage()]);
}

function listarEventos($db) {
    try {
        $where = [];
        $params = [];
        
        // Só adiciona filtros se os valores NÃO estiverem vazios
        if (!empty($_GET['tipo']) && $_GET['tipo'] !== '') {
            $where[] = "e.tipo = :tipo";
            $params[':tipo'] = $_GET['tipo'];
        }
        
        if (!empty($_GET['status']) && $_GET['status'] !== '') {
            $where[] = "e.status = :status";
            $params[':status'] = $_GET['status'];
        }
        
        if (!empty($_GET['data_inicio']) && $_GET['data_inicio'] !== '') {
            $where[] = "e.data >= :data_inicio";
            $params[':data_inicio'] = $_GET['data_inicio'];
        }
        
        if (!empty($_GET['data_fim']) && $_GET['data_fim'] !== '') {
            $where[] = "e.data <= :data_fim";
            $params[':data_fim'] = $_GET['data_fim'];
        }
        
        if (!empty($_GET['municipio']) && $_GET['municipio'] !== '') {
            $where[] = "e.municipio LIKE :municipio";
            $params[':municipio'] = "%{$_GET['municipio']}%";
        }
        
        if (!empty($_GET['ubm']) && $_GET['ubm'] !== '') {
            $where[] = "e.ubm = :ubm";
            $params[':ubm'] = $_GET['ubm'];
        }
        
        if (!empty($_GET['cerimonial']) && $_GET['cerimonial'] !== '') {
            $where[] = "e.responsavel_cerimonial_tipo = :cerimonial";
            $params[':cerimonial'] = $_GET['cerimonial'];
        }
        
        if (!empty($_GET['tipo_apoio']) && $_GET['tipo_apoio'] !== '') {
            if ($_GET['tipo_apoio'] == 'com_apoio') {
                $where[] = "(e.apoio_necessario IS NOT NULL AND e.apoio_necessario != '' AND e.apoio_necessario NOT LIKE '%Não necessita de apoio%')";
            } elseif ($_GET['tipo_apoio'] == 'sem_apoio') {
                $where[] = "(e.apoio_necessario IS NULL OR e.apoio_necessario = '' OR e.apoio_necessario LIKE '%Não necessita de apoio%')";
            } else {
                $where[] = "e.apoio_necessario LIKE :tipo_apoio";
                $params[':tipo_apoio'] = "%{$_GET['tipo_apoio']}%";
            }
        }
        
        // Filtro para próximos eventos
        if (!empty($_GET['proximos'])) {
            $where[] = "e.data >= CURDATE()";
        }
        
        $sql = "SELECT e.*, 
                u.nome as criado_por_nome,
                u2.nome as atualizado_por_nome
                FROM eventos e 
                LEFT JOIN usuarios u ON e.criado_por = u.id
                LEFT JOIN usuarios u2 ON e.atualizado_por = u2.id";
                
        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }
        $sql .= " ORDER BY e.data DESC, e.id DESC";
        
        // Limite de resultados
        if (!empty($_GET['limite'])) {
            $sql .= " LIMIT :limite";
            $params[':limite'] = intval($_GET['limite']);
        }
        
        $stmt = $db->prepare($sql);
        
        foreach ($params as $key => $value) {
            if ($key == ':limite') {
                $stmt->bindValue($key, $value, PDO::PARAM_INT);
            } else {
                $stmt->bindValue($key, $value);
            }
        }
        
        $stmt->execute();
        $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $eventos]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'erro' => 'Erro ao listar eventos: ' . $e->getMessage()]);
    }
}

function getEvento($db) {
    $id = $_GET['id'] ?? 0;
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'erro' => 'ID não fornecido']);
        return;
    }
    
    try {
        $sql = "SELECT e.*, 
                u.nome as criado_por_nome,
                u2.nome as atualizado_por_nome
                FROM eventos e 
                LEFT JOIN usuarios u ON e.criado_por = u.id
                LEFT JOIN usuarios u2 ON e.atualizado_por = u2.id
                WHERE e.id = :id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $evento = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($evento) {
            echo json_encode(['success' => true, 'data' => $evento]);
        } else {
            echo json_encode(['success' => false, 'erro' => 'Evento não encontrado']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'erro' => 'Erro ao buscar evento: ' . $e->getMessage()]);
    }
}

function salvarEvento($db, $usuario_id, $tipo_usuario) {
    $dados = json_decode(file_get_contents('php://input'), true);
    
    if (!$dados) {
        echo json_encode(['success' => false, 'erro' => 'Dados inválidos']);
        return;
    }
    
    // Validar campos obrigatórios
    $campos_obrigatorios = ['nome', 'tipo', 'data', 'hora_inicio', 'hora_termino', 
                            'local', 'municipio', 'comandante_responsavel', 'publico_estimado', 'ubm'];
    
    foreach ($campos_obrigatorios as $campo) {
        if (empty($dados[$campo])) {
            echo json_encode(['success' => false, 'erro' => "Campo $campo é obrigatório"]);
            return;
        }
    }
    
    // Validar responsável pelo cerimonial
    if (empty($dados['cerimonial_tipo'])) {
        echo json_encode(['success' => false, 'erro' => "Responsável pelo cerimonial é obrigatório"]);
        return;
    }
    
    $tipo_evento = trim($dados['tipo']);
    if (empty($tipo_evento)) {
        $tipo_evento = 'Outro';
    }
    
    // Processar apoio
    $precisa_apoio = isset($dados['precisa_apoio']) ? intval($dados['precisa_apoio']) : 0;
    $apoio = '';
    
    if ($precisa_apoio == 1 && isset($dados['apoio']) && is_array($dados['apoio']) && count($dados['apoio']) > 0) {
        $apoio_array = array_filter($dados['apoio'], function($item) {
            return !empty($item) && $item !== 'Não necessita de apoio';
        });
        
        if (count($apoio_array) > 0) {
            $apoio = implode(',', $apoio_array);
            if (in_array('Outro', $apoio_array) && !empty($dados['apoio_outro'])) {
                $apoio .= ',Outro: ' . $dados['apoio_outro'];
            }
        } else {
            $apoio = 'Não necessita de apoio';
            $precisa_apoio = 0;
        }
    } else {
        $apoio = 'Não necessita de apoio';
        $precisa_apoio = 0;
    }
    
    // Processar responsável pelo cerimonial
    $cerimonial_tipo = $dados['cerimonial_tipo'];
    $cerimonial_outro = ($cerimonial_tipo == 'outro' && !empty($dados['cerimonial_outro'])) ? $dados['cerimonial_outro'] : '';
    
    $db->beginTransaction();
    
    try {
        if (empty($dados['id'])) {
            // Inserir novo evento
            $sql = "INSERT INTO eventos (
                        nome, tipo, data, hora_inicio, hora_termino, local, municipio,
                        comandante_responsavel, ubm, publico_estimado,
                        autoridades, apoio_necessario, informacoes_adicionais,
                        responsavel_cerimonial_tipo, responsavel_cerimonial_outro,
                        precisa_apoio, status, criado_por
                    ) VALUES (
                        :nome, :tipo, :data, :hora_inicio, :hora_termino, :local, :municipio,
                        :comandante, :ubm, :publico,
                        :autoridades, :apoio, :adicional,
                        :cerimonial_tipo, :cerimonial_outro,
                        :precisa_apoio, :status, :criado_por
                    )";
            
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute([
                ':nome' => $dados['nome'],
                ':tipo' => $tipo_evento,
                ':data' => $dados['data'],
                ':hora_inicio' => $dados['hora_inicio'],
                ':hora_termino' => $dados['hora_termino'],
                ':local' => $dados['local'],
                ':municipio' => $dados['municipio'],
                ':comandante' => $dados['comandante_responsavel'],
                ':ubm' => $dados['ubm'],
                ':publico' => $dados['publico_estimado'],
                ':autoridades' => $dados['autoridades'] ?? 'Não',
                ':apoio' => $apoio,
                ':adicional' => $dados['informacoes_adicionais'] ?? '',
                ':cerimonial_tipo' => $cerimonial_tipo,
                ':cerimonial_outro' => $cerimonial_outro,
                ':precisa_apoio' => $precisa_apoio,
                ':status' => $dados['status'] ?? 'planejado',
                ':criado_por' => $usuario_id
            ]);
            
            if (!$resultado) {
                throw new Exception('Erro ao inserir evento');
            }
            
            $evento_id = $db->lastInsertId();
            
            // Registrar histórico de criação
            $sql_hist = "INSERT INTO historico_status_eventos (
                            evento_id, status_anterior, status_novo, observacao, 
                            usuario_id, ip_address, user_agent
                        ) VALUES (
                            :evento_id, 'N/A', :status, 'Evento criado', 
                            :usuario_id, :ip, :user_agent
                        )";
            
            $stmt_hist = $db->prepare($sql_hist);
            $stmt_hist->execute([
                ':evento_id' => $evento_id,
                ':status' => $dados['status'] ?? 'planejado',
                ':usuario_id' => $usuario_id,
                ':ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
                ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
            ]);
            
        } else {
            // Atualizar evento existente
            $sql = "UPDATE eventos SET
                        nome = :nome,
                        tipo = :tipo,
                        data = :data,
                        hora_inicio = :hora_inicio,
                        hora_termino = :hora_termino,
                        local = :local,
                        municipio = :municipio,
                        comandante_responsavel = :comandante,
                        ubm = :ubm,
                        publico_estimado = :publico,
                        autoridades = :autoridades,
                        apoio_necessario = :apoio,
                        informacoes_adicionais = :adicional,
                        responsavel_cerimonial_tipo = :cerimonial_tipo,
                        responsavel_cerimonial_outro = :cerimonial_outro,
                        precisa_apoio = :precisa_apoio,
                        atualizado_por = :atualizado_por
                    WHERE id = :id";
            
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute([
                ':id' => $dados['id'],
                ':nome' => $dados['nome'],
                ':tipo' => $tipo_evento,
                ':data' => $dados['data'],
                ':hora_inicio' => $dados['hora_inicio'],
                ':hora_termino' => $dados['hora_termino'],
                ':local' => $dados['local'],
                ':municipio' => $dados['municipio'],
                ':comandante' => $dados['comandante_responsavel'],
                ':ubm' => $dados['ubm'],
                ':publico' => $dados['publico_estimado'],
                ':autoridades' => $dados['autoridades'] ?? 'Não',
                ':apoio' => $apoio,
                ':adicional' => $dados['informacoes_adicionais'] ?? '',
                ':cerimonial_tipo' => $cerimonial_tipo,
                ':cerimonial_outro' => $cerimonial_outro,
                ':precisa_apoio' => $precisa_apoio,
                ':atualizado_por' => $usuario_id
            ]);
            
            if (!$resultado) {
                throw new Exception('Erro ao atualizar evento');
            }
            
            $evento_id = $dados['id'];
        }
        
        $db->commit();
        echo json_encode(['success' => true, 'id' => $evento_id]);
        
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'erro' => $e->getMessage()]);
    }
}

function excluirEvento($db, $usuario_id, $tipo_usuario) {
    if ($tipo_usuario !== 'master') {
        echo json_encode(['success' => false, 'erro' => 'Apenas administrador master pode excluir eventos']);
        return;
    }
    
    $dados = json_decode(file_get_contents('php://input'), true);
    $id = $dados['id'] ?? 0;
    
    if (empty($id)) {
        echo json_encode(['success' => false, 'erro' => 'ID não fornecido']);
        return;
    }
    
    $db->beginTransaction();
    
    try {
        // Excluir histórico primeiro
        $stmt = $db->prepare("DELETE FROM historico_status_eventos WHERE evento_id = :id");
        $stmt->execute([':id' => $id]);
        
        // Excluir evento
        $stmt = $db->prepare("DELETE FROM eventos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        
        $db->commit();
        echo json_encode(['success' => true]);
        
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'erro' => 'Erro ao excluir evento: ' . $e->getMessage()]);
    }
}

function getHistorico($db) {
    $evento_id = $_GET['evento_id'] ?? 0;
    
    if (empty($evento_id)) {
        echo json_encode(['success' => false, 'erro' => 'ID do evento não fornecido']);
        return;
    }
    
    try {
        $sql = "SELECT 
                    'criacao' as tipo,
                    e.criado_em as data_alteracao,
                    u.nome as usuario_nome,
                    u.tipo as usuario_tipo,
                    'Criação do evento' as descricao,
                    NULL as status_anterior,
                    e.status as status_novo,
                    NULL as observacao
                FROM eventos e
                LEFT JOIN usuarios u ON e.criado_por = u.id
                WHERE e.id = :evento_id
                
                UNION ALL
                
                SELECT 
                    'alteracao' as tipo,
                    h.data_alteracao,
                    u.nome as usuario_nome,
                    u.tipo as usuario_tipo,
                    'Alteração de status' as descricao,
                    h.status_anterior,
                    h.status_novo,
                    h.observacao
                FROM historico_status_eventos h
                LEFT JOIN usuarios u ON h.usuario_id = u.id
                WHERE h.evento_id = :evento_id
                
                ORDER BY data_alteracao DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':evento_id' => $evento_id]);
        $historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $historico]);
        
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'erro' => 'Erro ao buscar histórico: ' . $e->getMessage()]);
    }
}
?>