<?php
// api/usuarios.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

// Definir caminho absoluto
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'config/session.php';

// Verificar autenticação e permissão
SessionManager::verificarSessao();
if (!in_array($_SESSION['usuario_tipo'], ['master', 'admin'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'erro' => 'Acesso negado']);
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
            listarUsuarios($db);
            break;
        case 'salvar':
            salvarUsuario($db, $usuario_id, $tipo_usuario);
            break;
        case 'get':
            getUsuario($db);
            break;
        case 'excluir':
            excluirUsuario($db, $usuario_id, $tipo_usuario);
            break;
        case 'alterar_senha':
            alterarSenha($db, $usuario_id);
            break;
        default:
            echo json_encode(['success' => false, 'erro' => 'Ação inválida']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'erro' => $e->getMessage()]);
}

function listarUsuarios($db) {
    $sql = "SELECT u.id, u.nome, u.email, u.tipo, u.cargo, u.ativo, u.criado_em, u.ultimo_acesso,
            GROUP_CONCAT(um.modulo_nome SEPARATOR ',') as modulos
            FROM usuarios u 
            LEFT JOIN usuarios_modulos um ON u.id = um.usuario_id
            GROUP BY u.id
            ORDER BY u.id DESC";
    
    $stmt = $db->query($sql);
    $usuarios = $stmt->fetchAll();
    
    // Processar módulos para cada usuário
    foreach ($usuarios as &$usuario) {
        $usuario['modulos'] = $usuario['modulos'] ? explode(',', $usuario['modulos']) : [];
    }
    
    echo json_encode(['success' => true, 'data' => $usuarios]);
}

function getUsuario($db) {
    $id = $_GET['id'] ?? 0;
    
    $sql = "SELECT u.id, u.nome, u.email, u.tipo, u.cargo, u.ativo,
            GROUP_CONCAT(um.modulo_nome SEPARATOR ',') as modulos
            FROM usuarios u 
            LEFT JOIN usuarios_modulos um ON u.id = um.usuario_id
            WHERE u.id = :id
            GROUP BY u.id";
    
    $stmt = $db->prepare($sql);
    $stmt->execute([':id' => $id]);
    $usuario = $stmt->fetch();
    
    if ($usuario) {
        $usuario['modulos'] = $usuario['modulos'] ? explode(',', $usuario['modulos']) : [];
        echo json_encode(['success' => true, 'data' => $usuario]);
    } else {
        echo json_encode(['success' => false, 'erro' => 'Usuário não encontrado']);
    }
}

function salvarUsuario($db, $usuario_id, $tipo_usuario) {
    $dados = json_decode(file_get_contents('php://input'), true);
    
    // Validar campos obrigatórios
    if (empty($dados['nome']) || empty($dados['email']) || empty($dados['tipo'])) {
        echo json_encode(['success' => false, 'erro' => 'Campos obrigatórios não preenchidos']);
        return;
    }
    
    // Validar email
    if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'erro' => 'E-mail inválido']);
        return;
    }
    
    // Verificar se email já existe
    $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = :email AND id != :id");
    $stmt->execute([
        ':email' => $dados['email'],
        ':id' => $dados['id'] ?? 0
    ]);
    
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'erro' => 'E-mail já cadastrado']);
        return;
    }
    
    // Mestres só podem ser criados por master
    if ($dados['tipo'] == 'master' && $tipo_usuario != 'master') {
        echo json_encode(['success' => false, 'erro' => 'Apenas administrador master pode criar usuários master']);
        return;
    }
    
    // Iniciar transação
    $db->beginTransaction();
    
    try {
        if (empty($dados['id'])) {
            // Inserir novo usuário
            if (empty($dados['senha'])) {
                echo json_encode(['success' => false, 'erro' => 'Senha é obrigatória para novo usuário']);
                return;
            }
            
            $sql = "INSERT INTO usuarios (nome, email, senha, tipo, cargo, ativo) 
                    VALUES (:nome, :email, :senha, :tipo, :cargo, :ativo)";
            
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute([
                ':nome' => $dados['nome'],
                ':email' => $dados['email'],
                ':senha' => password_hash($dados['senha'], PASSWORD_DEFAULT),
                ':tipo' => $dados['tipo'],
                ':cargo' => $dados['cargo'] ?? '',
                ':ativo' => $dados['ativo'] ?? 1
            ]);
            
            if (!$resultado) {
                throw new Exception('Erro ao criar usuário');
            }
            
            $novo_id = $db->lastInsertId();
            
            // Inserir módulos do usuário
            if (!empty($dados['modulos']) && is_array($dados['modulos'])) {
                $sql_modulos = "INSERT INTO usuarios_modulos (usuario_id, modulo_nome) VALUES (:usuario_id, :modulo)";
                $stmt_modulos = $db->prepare($sql_modulos);
                
                foreach ($dados['modulos'] as $modulo) {
                    $stmt_modulos->execute([
                        ':usuario_id' => $novo_id,
                        ':modulo' => $modulo
                    ]);
                }
            }
            
            // Registrar log
            registrarLog($db, $usuario_id, 'criar_usuario', "Criou usuário: {$dados['email']}");
            
            $db->commit();
            echo json_encode(['success' => true, 'id' => $novo_id]);
            
        } else {
            // Atualizar usuário existente
            $sql = "UPDATE usuarios SET 
                    nome = :nome,
                    email = :email,
                    tipo = :tipo,
                    cargo = :cargo,
                    ativo = :ativo";
            
            $params = [
                ':id' => $dados['id'],
                ':nome' => $dados['nome'],
                ':email' => $dados['email'],
                ':tipo' => $dados['tipo'],
                ':cargo' => $dados['cargo'] ?? '',
                ':ativo' => $dados['ativo'] ?? 1
            ];
            
            // Se uma nova senha foi fornecida
            if (!empty($dados['senha'])) {
                $sql .= ", senha = :senha";
                $params[':senha'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
            }
            
            $sql .= " WHERE id = :id";
            
            $stmt = $db->prepare($sql);
            $resultado = $stmt->execute($params);
            
            if (!$resultado) {
                throw new Exception('Erro ao atualizar usuário');
            }
            
            // Remover módulos antigos
            $stmt_del = $db->prepare("DELETE FROM usuarios_modulos WHERE usuario_id = :usuario_id");
            $stmt_del->execute([':usuario_id' => $dados['id']]);
            
            // Inserir novos módulos
            if (!empty($dados['modulos']) && is_array($dados['modulos'])) {
                $sql_modulos = "INSERT INTO usuarios_modulos (usuario_id, modulo_nome) VALUES (:usuario_id, :modulo)";
                $stmt_modulos = $db->prepare($sql_modulos);
                
                foreach ($dados['modulos'] as $modulo) {
                    $stmt_modulos->execute([
                        ':usuario_id' => $dados['id'],
                        ':modulo' => $modulo
                    ]);
                }
            }
            
            // Registrar log
            registrarLog($db, $usuario_id, 'editar_usuario', "Editou usuário ID: {$dados['id']}");
            
            $db->commit();
            echo json_encode(['success' => true]);
        }
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'erro' => $e->getMessage()]);
    }
}

function excluirUsuario($db, $usuario_id, $tipo_usuario) {
    if ($tipo_usuario != 'master') {
        echo json_encode(['success' => false, 'erro' => 'Apenas administrador master pode excluir usuários']);
        return;
    }
    
    $dados = json_decode(file_get_contents('php://input'), true);
    $id = $dados['id'] ?? 0;
    
    // Não permitir excluir o próprio usuário
    if ($id == $usuario_id) {
        echo json_encode(['success' => false, 'erro' => 'Não é possível excluir seu próprio usuário']);
        return;
    }
    
    // Verificar se é o último master
    $stmt = $db->prepare("SELECT COUNT(*) as total FROM usuarios WHERE tipo = 'master'");
    $stmt->execute();
    $total_masters = $stmt->fetch()['total'];
    
    $stmt = $db->prepare("SELECT tipo FROM usuarios WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $usuario = $stmt->fetch();
    
    if ($usuario && $usuario['tipo'] == 'master' && $total_masters <= 1) {
        echo json_encode(['success' => false, 'erro' => 'Não é possível excluir o último administrador master']);
        return;
    }
    
    $db->beginTransaction();
    
    try {
        // Remover módulos do usuário
        $stmt = $db->prepare("DELETE FROM usuarios_modulos WHERE usuario_id = :id");
        $stmt->execute([':id' => $id]);
        
        // Excluir usuário
        $stmt = $db->prepare("DELETE FROM usuarios WHERE id = :id");
        $resultado = $stmt->execute([':id' => $id]);
        
        if ($resultado) {
            // Registrar log
            registrarLog($db, $usuario_id, 'excluir_usuario', "Excluiu usuário ID: $id");
            
            $db->commit();
            echo json_encode(['success' => true]);
        } else {
            throw new Exception('Erro ao excluir usuário');
        }
    } catch (Exception $e) {
        $db->rollBack();
        echo json_encode(['success' => false, 'erro' => $e->getMessage()]);
    }
}

function alterarSenha($db, $usuario_id) {
    $dados = json_decode(file_get_contents('php://input'), true);
    
    $senha_atual = $dados['senha_atual'] ?? '';
    $nova_senha = $dados['nova_senha'] ?? '';
    
    if (empty($senha_atual) || empty($nova_senha)) {
        echo json_encode(['success' => false, 'erro' => 'Preencha todos os campos']);
        return;
    }
    
    if (strlen($nova_senha) < 6) {
        echo json_encode(['success' => false, 'erro' => 'A nova senha deve ter pelo menos 6 caracteres']);
        return;
    }
    
    // Verificar senha atual
    $stmt = $db->prepare("SELECT senha FROM usuarios WHERE id = :id");
    $stmt->execute([':id' => $usuario_id]);
    $usuario = $stmt->fetch();
    
    if (!password_verify($senha_atual, $usuario['senha'])) {
        echo json_encode(['success' => false, 'erro' => 'Senha atual incorreta']);
        return;
    }
    
    // Atualizar senha
    $stmt = $db->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
    $resultado = $stmt->execute([
        ':senha' => password_hash($nova_senha, PASSWORD_DEFAULT),
        ':id' => $usuario_id
    ]);
    
    if ($resultado) {
        // Registrar log
        registrarLog($db, $usuario_id, 'alterar_senha', 'Alterou própria senha');
        
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'erro' => 'Erro ao alterar senha']);
    }
}

function registrarLog($db, $usuario_id, $acao, $descricao) {
    try {
        $sql = "INSERT INTO logs_sistema (usuario_id, acao, descricao, ip_address) 
                VALUES (:usuario_id, :acao, :descricao, :ip)";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':usuario_id' => $usuario_id,
            ':acao' => $acao,
            ':descricao' => $descricao,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
        ]);
    } catch (Exception $e) {
        // Ignora erro de log
    }
}
?>