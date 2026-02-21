<?php
// api/upload.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Definir caminho absoluto
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

require_once ROOT_PATH . 'vendor/autoload.php';
require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'config/session.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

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

// Verificar permissão
if ($_SESSION['usuario_tipo'] == 'usuario') {
    http_response_code(403);
    echo json_encode(['success' => false, 'erro' => 'Acesso negado']);
    exit();
}

// Verificar se foi enviado arquivo
if (empty($_FILES) || !isset($_FILES['arquivo'])) {
    echo json_encode(['success' => false, 'erro' => 'Nenhum arquivo enviado']);
    exit();
}

$arquivo = $_FILES['arquivo'];

// Validar extensão
$extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
if (!in_array($extensao, ['xlsx', 'xls'])) {
    echo json_encode(['success' => false, 'erro' => 'Formato de arquivo inválido. Use .xlsx ou .xls']);
    exit();
}

// Validar tamanho (10MB max)
if ($arquivo['size'] > 10 * 1024 * 1024) {
    echo json_encode(['success' => false, 'erro' => 'Arquivo muito grande. Máximo 10MB']);
    exit();
}

try {
    $database = new Database();
    $db = $database->getConnection();
    $usuario_id = $_SESSION['usuario_id'];
    
    // Carregar planilha
    $spreadsheet = IOFactory::load($arquivo['tmp_name']);
    $worksheet = $spreadsheet->getActiveSheet();
    $rows = $worksheet->toArray();
    
    // Remover cabeçalho (primeira linha)
    array_shift($rows);
    
    $importados = 0;
    $erros = [];
    
    $db->beginTransaction();
    
    foreach ($rows as $index => $row) {
        // Pular linhas completamente vazias
        if (empty($row[0]) && empty($row[1]) && empty($row[2])) {
            continue;
        }
        
        try {
            // Validar campos mínimos
            if (empty($row[0]) || empty($row[1])) {
                throw new Exception('Nome e tipo são obrigatórios');
            }
            
            // Processar data
            $data = null;
            if (!empty($row[2])) {
                if (is_numeric($row[2])) {
                    $data = Date::excelToDateTimeObject($row[2])->format('Y-m-d');
                } else {
                    $formatos = ['d/m/Y', 'Y-m-d', 'd-m-Y'];
                    $dataEncontrada = false;
                    
                    foreach ($formatos as $formato) {
                        $dateTime = DateTime::createFromFormat($formato, $row[2]);
                        if ($dateTime) {
                            $data = $dateTime->format('Y-m-d');
                            $dataEncontrada = true;
                            break;
                        }
                    }
                    
                    if (!$dataEncontrada) {
                        $timestamp = strtotime($row[2]);
                        if ($timestamp) {
                            $data = date('Y-m-d', $timestamp);
                        } else {
                            throw new Exception('Formato de data inválido');
                        }
                    }
                }
            } else {
                $data = date('Y-m-d');
            }
            
            $nome = $row[0] ?? '';
            $tipo = $row[1] ?? 'Outro';
            $hora_inicio = $row[3] ?? '08:00';
            $hora_termino = $row[4] ?? '17:00';
            $local = $row[5] ?? '';
            $municipio = $row[6] ?? '';
            $comandante = $row[7] ?? '';
            $ubm = $row[8] ?? '';
            $publico = $row[9] ?? 'Até 50 pessoas';
            $autoridades = !empty($row[10]) ? ($row[10] == 'Sim' ? 'Sim' : 'Não') : 'Não';
            $apoio = $row[11] ?? '';
            $adicional = $row[12] ?? '';
            
            $sql = "INSERT INTO eventos (
                        nome, tipo, data, hora_inicio, hora_termino, local, municipio,
                        comandante_responsavel, ubm, publico_estimado,
                        autoridades, apoio_necessario, informacoes_adicionais,
                        responsavel_cerimonial_tipo, precisa_apoio, status, criado_por
                    ) VALUES (
                        :nome, :tipo, :data, :hora_inicio, :hora_termino, :local, :municipio,
                        :comandante, :ubm, :publico,
                        :autoridades, :apoio, :adicional,
                        'propria_ubm', 1, 'planejado', :criado_por
                    )";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':tipo' => $tipo,
                ':data' => $data,
                ':hora_inicio' => $hora_inicio,
                ':hora_termino' => $hora_termino,
                ':local' => $local,
                ':municipio' => $municipio,
                ':comandante' => $comandante,
                ':ubm' => $ubm,
                ':publico' => $publico,
                ':autoridades' => $autoridades,
                ':apoio' => $apoio,
                ':adicional' => $adicional,
                ':criado_por' => $usuario_id
            ]);
            
            $importados++;
            
        } catch (Exception $e) {
            $erros[] = "Linha " . ($index + 2) . ": " . $e->getMessage();
        }
    }
    
    $db->commit();
    
    echo json_encode([
        'success' => true,
        'importados' => $importados,
        'erros' => $erros,
        'mensagem' => "$importados eventos importados com sucesso"
    ]);
    
} catch (Exception $e) {
    if (isset($db)) {
        $db->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'erro' => 'Erro ao processar arquivo: ' . $e->getMessage()]);
}
?>