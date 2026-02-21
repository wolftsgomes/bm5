<?php
// api/status.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Definir caminho absoluto
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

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

$dados = json_decode(file_get_contents('php://input'), true);

if (!$dados) {
    echo json_encode(['success' => false, 'erro' => 'Dados inválidos']);
    exit();
}

$evento_id = $dados['evento_id'] ?? 0;
$novo_status = $dados['status'] ?? '';
$observacao = $dados['observacao'] ?? '';
$senha = $dados['senha'] ?? '';

if (empty($evento_id) || empty($novo_status) || empty($senha)) {
    echo json_encode(['success' => false, 'erro' => 'Campos obrigatórios não preenchidos']);
    exit();
}

try {
    // Verificar se o evento existe
    $stmt = $db->prepare("SELECT id, status, nome FROM eventos WHERE id = :id");
    $stmt->execute([':id' => $evento_id]);
    $evento = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$evento) {
        echo json_encode(['success' => false, 'erro' => 'Evento não encontrado']);
        exit();
    }
    
    // Verificar senha do usuário
    $stmt = $db->prepare("SELECT senha FROM usuarios WHERE id = :id");
    $stmt->execute([':id' => $usuario_id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$usuario) {
        echo json_encode(['success' => false, 'erro' => 'Usuário não encontrado']);
        exit();
    }
    
    if (!password_verify($senha, $usuario['senha'])) {
        echo json_encode(['success' => false, 'erro' => 'Senha incorreta']);
        exit();
    }
    
    $status_anterior = $evento['status'];
    
    if ($status_anterior === $novo_status) {
        echo json_encode(['success' => false, 'erro' => 'O evento já está com este status']);
        exit();
    }
    
    $db->beginTransaction();
    
    // Atualizar status do evento
    $stmt = $db->prepare("UPDATE eventos SET status = :status, atualizado_por = :atualizado_por WHERE id = :id");
    $stmt->execute([
        ':status' => $novo_status,
        ':atualizado_por' => $usuario_id,
        ':id' => $evento_id
    ]);
    
    // Registrar no histórico
    $sql_hist = "INSERT INTO historico_status_eventos (
                    evento_id, status_anterior, status_novo, observacao, 
                    usuario_id, ip_address, user_agent
                ) VALUES (
                    :evento_id, :status_anterior, :status_novo, :observacao,
                    :usuario_id, :ip, :user_agent
                )";
    
    $stmt_hist = $db->prepare($sql_hist);
    $stmt_hist->execute([
        ':evento_id' => $evento_id,
        ':status_anterior' => $status_anterior,
        ':status_novo' => $novo_status,
        ':observacao' => $observacao,
        ':usuario_id' => $usuario_id,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? ''
    ]);
    
    $db->commit();
    
    echo json_encode([
        'success' => true,
        'message' => 'Status alterado com sucesso',
        'evento' => $evento['nome'],
        'status_anterior' => $status_anterior,
        'status_novo' => $novo_status
    ]);
    
} catch (Exception $e) {
    if (isset($db)) {
        $db->rollBack();
    }
    echo json_encode(['success' => false, 'erro' => 'Erro ao alterar status: ' . $e->getMessage()]);
}
?>