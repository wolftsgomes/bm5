<?php
// test_dependencies.php
// Arquivo para testar se as dependências do Composer estão funcionando

// Caminho absoluto
$root_path = __DIR__ . DIRECTORY_SEPARATOR;

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Teste de Dependências - BM-5 CCSBM</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            margin: 0;
            padding: 40px 20px;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            border-top: 5px solid #e74c3c;
        }
        h1 {
            color: #2c3e50;
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        h1 i {
            color: #e74c3c;
        }
        .test-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 5px solid #3498db;
        }
        .test-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .test-title i {
            color: #3498db;
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #27ae60;
            margin: 10px 0;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #e74c3c;
            margin: 10px 0;
        }
        .warning {
            background: #fff3cd;
            color: #856404;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #f39c12;
            margin: 10px 0;
        }
        .info {
            background: #d1ecf1;
            color: #0c5460;
            padding: 12px 15px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
            margin: 10px 0;
        }
        code {
            background: #2c3e50;
            color: #ecf0f1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        .btn {
            background: #e74c3c;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 10px 5px;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,76,60,0.3);
        }
        .btn-secondary {
            background: #3498db;
        }
        .btn-secondary:hover {
            background: #2980b9;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .status-icon {
            font-size: 1.3rem;
        }
        .fa-check-circle { color: #27ae60; }
        .fa-times-circle { color: #e74c3c; }
        .fa-exclamation-triangle { color: #f39c12; }
    </style>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
</head>
<body>
    <div class='container'>
        <h1><i class='fas fa-flask'></i> Teste de Dependências - BM-5 CCSBM</h1>";

// =====================================================
// TESTE 1: VERIFICAR VENDOR/AUTOLOAD.PHP
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-cube'></i> Teste 1: Vendor/Autoload</div>";

$autoload_path = $root_path . 'vendor/autoload.php';
if (file_exists($autoload_path)) {
    echo "<div class='success'><i class='fas fa-check-circle'></i> <strong>✓ vendor/autoload.php encontrado!</strong></div>";
    require_once $autoload_path;
    echo "<div class='info'><i class='fas fa-info-circle'></i> Arquivo carregado com sucesso: <code>" . $autoload_path . "</code></div>";
} else {
    echo "<div class='error'><i class='fas fa-times-circle'></i> <strong>✗ vendor/autoload.php NÃO encontrado!</strong></div>";
    echo "<div class='warning'>Execute o comando: <code>composer install</code> no terminal ou use o <a href='composer_install.php'>composer_install.php</a></div>";
}
echo "</div>";

// =====================================================
// TESTE 2: VERIFICAR PHPOFFICE/PHPSPREADSHEET
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-file-excel'></i> Teste 2: PhpSpreadsheet</div>";

if (class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
    echo "<div class='success'><i class='fas fa-check-circle'></i> <strong>✓ PhpSpreadsheet instalado!</strong></div>";
    echo "<div class='info'>Versão: " . PhpOffice\PhpSpreadsheet\Spreadsheet::VERSION . "</div>";
    
    // Teste rápido de criação
    try {
        $spreadsheet = new PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Teste BM-5 CCSBM');
        echo "<div class='success'><i class='fas fa-check-circle'></i> ✓ Conseguiu criar uma planilha de teste</div>";
    } catch (Exception $e) {
        echo "<div class='error'><i class='fas fa-times-circle'></i> Erro ao criar planilha: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<div class='error'><i class='fas fa-times-circle'></i> <strong>✗ PhpSpreadsheet não encontrado!</strong></div>";
}
echo "</div>";

// =====================================================
// TESTE 3: VERIFICAR DOMPDF
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-file-pdf'></i> Teste 3: Dompdf</div>";

if (class_exists('Dompdf\\Dompdf')) {
    echo "<div class='success'><i class='fas fa-check-circle'></i> <strong>✓ Dompdf instalado!</strong></div>";
    
    // Teste rápido
    try {
        $dompdf = new Dompdf\Dompdf();
        echo "<div class='success'><i class='fas fa-check-circle'></i> ✓ Conseguiu instanciar Dompdf</div>";
    } catch (Exception $e) {
        echo "<div class='error'><i class='fas fa-times-circle'></i> Erro ao instanciar Dompdf: " . $e->getMessage() . "</div>";
    }
} else {
    echo "<div class='error'><i class='fas fa-times-circle'></i> <strong>✗ Dompdf não encontrado!</strong></div>";
}
echo "</div>";

// =====================================================
// TESTE 4: VERIFICAR ARQUIVOS DA API
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-code'></i> Teste 4: Arquivos da API</div>";

$api_files = [
    '/api/eventos.php',
    '/api/status.php',
    '/api/upload.php',
    '/api/exportar.php'
];

echo "<table>";
echo "<tr><th>Arquivo</th><th>Status</th><th>Tamanho</th></tr>";

foreach ($api_files as $file) {
    $full_path = $root_path . $file;
    if (file_exists($full_path)) {
        $size = filesize($full_path);
        $size_formatted = $size > 1024 ? round($size / 1024, 2) . ' KB' : $size . ' bytes';
        echo "<tr>";
        echo "<td><code>" . htmlspecialchars($file) . "</code></td>";
        echo "<td><span class='success'><i class='fas fa-check-circle'></i> OK</span></td>";
        echo "<td>" . $size_formatted . "</td>";
        echo "</tr>";
    } else {
        echo "<tr>";
        echo "<td><code>" . htmlspecialchars($file) . "</code></td>";
        echo "<td><span class='error'><i class='fas fa-times-circle'></i> Faltando</span></td>";
        echo "<td>-</td>";
        echo "</tr>";
    }
}
echo "</table>";
echo "</div>";

// =====================================================
// TESTE 5: CONEXÃO COM BANCO DE DADOS
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-database'></i> Teste 5: Banco de Dados</div>";

try {
    require_once $root_path . 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db) {
        echo "<div class='success'><i class='fas fa-check-circle'></i> <strong>✓ Conectado ao banco de dados!</strong></div>";
        
        // Verificar tabelas
        $tables = ['eventos', 'usuarios', 'configuracoes', 'logs_sistema', 'historico_status_eventos'];
        echo "<table>";
        echo "<tr><th>Tabela</th><th>Status</th><th>Registros</th></tr>";
        
        foreach ($tables as $table) {
            try {
                $stmt = $db->query("SELECT COUNT(*) as total FROM " . $table);
                $count = $stmt->fetch()['total'];
                echo "<tr>";
                echo "<td><code>" . $table . "</code></td>";
                echo "<td><span class='success'><i class='fas fa-check-circle'></i> OK</span></td>";
                echo "<td>" . $count . " registros</td>";
                echo "</tr>";
            } catch (Exception $e) {
                echo "<tr>";
                echo "<td><code>" . $table . "</code></td>";
                echo "<td><span class='error'><i class='fas fa-times-circle'></i> Erro</span></td>";
                echo "<td>-</td>";
                echo "</tr>";
            }
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<div class='error'><i class='fas fa-times-circle'></i> Erro de conexão: " . $e->getMessage() . "</div>";
}
echo "</div>";

// =====================================================
// RESUMO FINAL
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-clipboard-check'></i> Resumo Final</div>";

$all_ok = true;
$messages = [];

// Verificar dependências
if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
    $all_ok = false;
    $messages[] = "❌ PhpSpreadsheet não instalado";
}

if (!class_exists('Dompdf\\Dompdf')) {
    $all_ok = false;
    $messages[] = "❌ Dompdf não instalado";
}

// Verificar API files
foreach ($api_files as $file) {
    if (!file_exists($root_path . $file)) {
        $all_ok = false;
        $messages[] = "❌ Arquivo faltando: " . $file;
    }
}

if ($all_ok) {
    echo "<div class='success' style='font-size: 1.2rem;'>";
    echo "<i class='fas fa-check-circle'></i> <strong>TUDO OK! O sistema está pronto para uso!</strong>";
    echo "</div>";
    
    echo "<div style='margin-top: 20px; display: flex; gap: 10px; justify-content: center;'>";
    echo "<a href='index.php' class='btn'><i class='fas fa-home'></i> Ir para o Sistema</a>";
    echo "<a href='login.php' class='btn btn-secondary'><i class='fas fa-sign-in-alt'></i> Ir para Login</a>";
    echo "</div>";
} else {
    echo "<div class='error' style='font-size: 1.2rem;'>";
    echo "<i class='fas fa-exclamation-triangle'></i> <strong>Atenção! Alguns problemas foram encontrados:</strong>";
    echo "</div>";
    echo "<ul style='margin-top: 15px;'>";
    foreach ($messages as $msg) {
        echo "<li style='margin: 8px 0; color: #e74c3c;'>" . $msg . "</li>";
    }
    echo "</ul>";
    
    echo "<div style='margin-top: 20px;'>";
    echo "<a href='composer_install.php' class='btn'><i class='fas fa-cube'></i> Executar Composer Install</a>";
    echo "</div>";
}

echo "</div>";

// =====================================================
// INFORMAÇÕES DO SISTEMA
// =====================================================
echo "<div class='test-card'>";
echo "<div class='test-title'><i class='fas fa-info-circle'></i> Informações do Sistema</div>";

echo "<table>";
echo "<tr><td><strong>PHP Version:</strong></td><td>" . phpversion() . "</td></tr>";
echo "<tr><td><strong>Server Software:</strong></td><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'N/A') . "</td></tr>";
echo "<tr><td><strong>Document Root:</strong></td><td>" . $_SERVER['DOCUMENT_ROOT'] . "</td></tr>";
echo "<tr><td><strong>Projeto Path:</strong></td><td>" . __DIR__ . "</td></tr>";
echo "<tr><td><strong>vendor/autoload.php:</strong></td><td>" . (file_exists($root_path . 'vendor/autoload.php') ? '✅ Existe' : '❌ Não existe') . "</td></tr>";
echo "<tr><td><strong>composer.json:</strong></td><td>" . (file_exists($root_path . 'composer.json') ? '✅ Existe' : '❌ Não existe') . "</td></tr>";
echo "<tr><td><strong>composer.lock:</strong></td><td>" . (file_exists($root_path . 'composer.lock') ? '✅ Existe' : '❌ Não existe') . "</td></tr>";
echo "</table>";

echo "</div>";
echo "</div></body></html>";
?>