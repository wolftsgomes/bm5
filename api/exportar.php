<?php
// api/exportar.php
// Definir caminho absoluto
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

require_once ROOT_PATH . 'vendor/autoload.php';
require_once ROOT_PATH . 'config/database.php';
require_once ROOT_PATH . 'config/session.php';

// Iniciar sessão se não estiver iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticação
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Dompdf\Dompdf;
use Dompdf\Options;

$database = new Database();
$db = $database->getConnection();
$usuario_nome = $_SESSION['usuario_nome'] ?? 'Usuário';

$formato = $_GET['formato'] ?? 'excel';

// Construir query baseada nos filtros
$where = [];
$params = [];

if (!empty($_GET['data_inicio'])) {
    $where[] = "data >= :data_inicio";
    $params[':data_inicio'] = $_GET['data_inicio'];
}

if (!empty($_GET['data_fim'])) {
    $where[] = "data <= :data_fim";
    $params[':data_fim'] = $_GET['data_fim'];
}

if (!empty($_GET['tipo_evento'])) {
    $where[] = "tipo = :tipo";
    $params[':tipo'] = $_GET['tipo_evento'];
}

if (!empty($_GET['status'])) {
    $where[] = "status = :status";
    $params[':status'] = $_GET['status'];
}

if (!empty($_GET['municipio'])) {
    $where[] = "municipio LIKE :municipio";
    $params[':municipio'] = "%{$_GET['municipio']}%";
}

$sql = "SELECT e.*, u.nome as criado_por_nome 
        FROM eventos e 
        LEFT JOIN usuarios u ON e.criado_por = u.id";

if (!empty($where)) {
    $sql .= " WHERE " . implode(' AND ', $where);
}

$sql .= " ORDER BY data DESC";

$stmt = $db->prepare($sql);
$stmt->execute($params);
$eventos = $stmt->fetchAll();

if ($formato == 'excel') {
    exportarExcel($eventos, $usuario_nome);
} else {
    exportarPDF($eventos, $usuario_nome);
}

function exportarExcel($eventos, $usuario_nome) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    
    // Título
    $sheet->setCellValue('A1', 'RELATÓRIO DE EVENTOS - BM-5 CCSBM');
    $sheet->mergeCells('A1:L1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    
    // Data do relatório
    $sheet->setCellValue('A2', 'Gerado em: ' . date('d/m/Y H:i:s'));
    $sheet->mergeCells('A2:L2');
    $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    
    // Cabeçalhos
    $headers = ['ID', 'Nome do Evento', 'Tipo', 'Data', 'Hora Início', 'Hora Término', 
                'Local', 'Município', 'Responsável', 'Público', 'Status', 'Autoridades'];
    
    $col = 'A';
    $row = 4;
    
    foreach ($headers as $header) {
        $sheet->setCellValue($col . $row, $header);
        $sheet->getStyle($col . $row)->getFont()->setBold(true);
        $sheet->getStyle($col . $row)->getFill()
              ->setFillType(Fill::FILL_SOLID)
              ->getStartColor()->setRGB('e74c3c');
        $sheet->getStyle($col . $row)->getFont()->getColor()->setRGB('FFFFFF');
        $col++;
    }
    
    // Dados
    $row = 5;
    foreach ($eventos as $evento) {
        $col = 'A';
        $sheet->setCellValue($col++ . $row, $evento['id']);
        $sheet->setCellValue($col++ . $row, $evento['nome']);
        $sheet->setCellValue($col++ . $row, $evento['tipo']);
        $sheet->setCellValue($col++ . $row, date('d/m/Y', strtotime($evento['data'])));
        $sheet->setCellValue($col++ . $row, $evento['hora_inicio']);
        $sheet->setCellValue($col++ . $row, $evento['hora_termino']);
        $sheet->setCellValue($col++ . $row, $evento['local']);
        $sheet->setCellValue($col++ . $row, $evento['municipio']);
        $sheet->setCellValue($col++ . $row, $evento['comandante_responsavel']);
        $sheet->setCellValue($col++ . $row, $evento['publico_estimado']);
        $sheet->setCellValue($col++ . $row, ucfirst($evento['status']));
        $sheet->setCellValue($col++ . $row, $evento['autoridades']);
        $row++;
    }
    
    // Rodapé
    $row += 2;
    $sheet->setCellValue('A' . $row, 'Relatório gerado por: ' . $usuario_nome);
    $sheet->mergeCells('A' . $row . ':L' . $row);
    
    // Ajustar largura das colunas
    foreach (range('A', 'L') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="eventos_' . date('Y-m-d') . '.xlsx"');
    header('Cache-Control: max-age=0');
    
    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit();
}

function exportarPDF($eventos, $usuario_nome) {
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isPhpEnabled', true);
    $options->set('defaultFont', 'Arial');
    
    $dompdf = new Dompdf($options);
    
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; font-size: 12px; }
            h1 { color: #e74c3c; text-align: center; font-size: 20px; margin-bottom: 5px; }
            .subtitle { text-align: center; color: #2c3e50; margin-bottom: 20px; }
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            th { background-color: #e74c3c; color: white; padding: 8px; text-align: left; font-size: 11px; }
            td { border: 1px solid #ddd; padding: 6px; }
            tr:nth-child(even) { background-color: #f9f9f9; }
            .footer { margin-top: 30px; font-size: 10px; color: #7f8c8d; text-align: center; }
        </style>
    </head>
    <body>
        <h1>RELATÓRIO DE EVENTOS</h1>
        <div class="subtitle">BM-5 CCSBM - Gerado em: ' . date('d/m/Y H:i:s') . '</div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Evento</th>
                    <th>Tipo</th>
                    <th>Data</th>
                    <th>Local</th>
                    <th>Município</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>';
    
    foreach ($eventos as $evento) {
        $html .= '
                <tr>
                    <td>' . $evento['id'] . '</td>
                    <td>' . htmlspecialchars($evento['nome']) . '</td>
                    <td>' . htmlspecialchars($evento['tipo']) . '</td>
                    <td>' . date('d/m/Y', strtotime($evento['data'])) . '</td>
                    <td>' . htmlspecialchars($evento['local']) . '</td>
                    <td>' . htmlspecialchars($evento['municipio']) . '</td>
                    <td>' . ucfirst($evento['status']) . '</td>
                </tr>';
    }
    
    $html .= '
            </tbody>
        </table>
        
        <div class="footer">
            <p>Relatório gerado por: ' . htmlspecialchars($usuario_nome) . '</p>
            <p>Total de eventos: ' . count($eventos) . '</p>
        </div>
    </body>
    </html>';
    
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    
    $dompdf->stream("eventos_" . date('Y-m-d') . ".pdf", array("Attachment" => true));
    exit();
}
?>