<?php
// composer_install.php
// Script para executar composer install via navegador
// ATENÇÃO: Remova este arquivo após a instalação!

// Configurações de segurança - apenas para ambiente local/desenvolvimento
$allowed_ips = ['127.0.0.1', '::1', 'localhost'];
$client_ip = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($client_ip, $allowed_ips) && $_SERVER['SERVER_NAME'] !== 'localhost') {
    die('Acesso negado. Este script só pode ser executado em ambiente local.');
}

// Verificar se o Composer está disponível no sistema
$composer_paths = [
    'composer',
    'composer.phar',
    'C:\\ProgramData\\ComposerSetup\\bin\\composer.phar',
    'C:\\xampp\\php\\composer.phar',
    __DIR__ . '/composer.phar'
];

$composer_executable = null;
foreach ($composer_paths as $path) {
    $output = [];
    $return_var = null;
    
    if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Windows
        exec("where $path 2>nul", $output, $return_var);
    } else {
        // Linux/Mac
        exec("which $path 2>/dev/null", $output, $return_var);
    }
    
    if ($return_var === 0 && !empty($output)) {
        $composer_executable = $path;
        break;
    }
}

// Se não encontrou, tentar baixar o composer.phar
if (!$composer_executable) {
    $composer_phar = __DIR__ . '/composer.phar';
    if (!file_exists($composer_phar)) {
        echo "<div style='background: #fff3cd; color: #856404; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>";
        echo "<strong>⚠️ Composer não encontrado no sistema.</strong> Baixando composer.phar...<br>";
        flush();
        
        // Baixar composer.phar
        $composer_url = 'https://getcomposer.org/composer.phar';
        $composer_content = @file_get_contents($composer_url);
        
        if ($composer_content) {
            file_put_contents($composer_phar, $composer_content);
            echo "✅ composer.phar baixado com sucesso!<br>";
            $composer_executable = 'php ' . $composer_phar;
        } else {
            echo "❌ Erro ao baixar composer.phar. Verifique sua conexão com a internet.<br>";
            echo "</div>";
            exit;
        }
        echo "</div>";
    } else {
        $composer_executable = 'php ' . $composer_phar;
    }
}

// Criar composer.json se não existir
$composer_json_path = __DIR__ . '/composer.json';
if (!file_exists($composer_json_path)) {
    $composer_json = [
        'require' => [
            'phpoffice/phpspreadsheet' => '^5.4',
            'dompdf/dompdf' => '^3.1'
        ]
    ];
    
    file_put_contents($composer_json_path, json_encode($composer_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    echo "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;'>";
    echo "✅ composer.json criado com sucesso!<br>";
    echo "</div>";
}

// Processar ações
$action = $_GET['action'] ?? 'install';
$output = [];
$return_var = null;

if ($action === 'install') {
    echo "<h2>📦 Executando composer install...</h2>";
    echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #e74c3c; max-height: 400px; overflow-y: auto;'>";
    
    // Executar composer install
    $command = $composer_executable . ' install --no-interaction --prefer-dist 2>&1';
    exec($command, $output, $return_var);
    
    echo implode("\n", array_map('htmlspecialchars', $output));
    echo "</pre>";
    
} elseif ($action === 'update') {
    echo "<h2>📦 Executando composer update...</h2>";
    echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #3498db; max-height: 400px; overflow-y: auto;'>";
    
    $command = $composer_executable . ' update --no-interaction 2>&1';
    exec($command, $output, $return_var);
    
    echo implode("\n", array_map('htmlspecialchars', $output));
    echo "</pre>";
    
} elseif ($action === 'dump-autoload') {
    echo "<h2>📦 Executando composer dump-autoload...</h2>";
    echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #f39c12; max-height: 400px; overflow-y: auto;'>";
    
    $command = $composer_executable . ' dump-autoload --optimize 2>&1';
    exec($command, $output, $return_var);
    
    echo implode("\n", array_map('htmlspecialchars', $output));
    echo "</pre>";
    
} elseif ($action === 'require') {
    $package = $_GET['package'] ?? '';
    if ($package) {
        echo "<h2>📦 Executando composer require $package...</h2>";
        echo "<pre style='background: #f8f9fa; padding: 15px; border-radius: 5px; border-left: 4px solid #27ae60; max-height: 400px; overflow-y: auto;'>";
        
        $command = $composer_executable . " require $package --no-interaction 2>&1";
        exec($command, $output, $return_var);
        
        echo implode("\n", array_map('htmlspecialchars', $output));
        echo "</pre>";
    }
}

// Verificar resultado
if ($return_var === 0) {
    $mensagem = "✅ Comando executado com sucesso!";
    $cor = '#d4edda';
    $text_cor = '#155724';
} else {
    $mensagem = "❌ Erro ao executar o comando. Verifique o log acima.";
    $cor = '#f8d7da';
    $text_cor = '#721c24';
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Composer Manager - BM-5 CCSBM</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #ecf0f1;
            padding: 30px;
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        
        .header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            text-align: center;
            border-bottom: 4px solid #e74c3c;
        }
        
        .header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .header h1 i {
            color: #e74c3c;
            margin-right: 10px;
        }
        
        .content {
            background: white;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #e74c3c;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .info-box h3 {
            color: #2c3e50;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .info-box h3 i {
            color: #e74c3c;
        }
        
        .info-box p {
            color: #7f8c8d;
            margin: 5px 0;
        }
        
        .actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 25px 0;
        }
        
        .btn {
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            color: white;
        }
        
        .btn-install {
            background: #e74c3c;
        }
        
        .btn-install:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(231,76,60,0.3);
        }
        
        .btn-update {
            background: #3498db;
        }
        
        .btn-update:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52,152,219,0.3);
        }
        
        .btn-dump {
            background: #f39c12;
        }
        
        .btn-dump:hover {
            background: #e67e22;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243,156,18,0.3);
        }
        
        .btn-require {
            background: #27ae60;
        }
        
        .btn-require:hover {
            background: #229954;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39,174,96,0.3);
        }
        
        .status-box {
            background: <?php echo $cor; ?>;
            color: <?php echo $text_cor; ?>;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .status-box i {
            font-size: 1.3rem;
        }
        
        .package-input {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .package-input input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        
        .package-input input:focus {
            outline: none;
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231,76,60,0.1);
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .footer .warning {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
        }
        
        .file-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 15px;
        }
        
        .file-list ul {
            list-style: none;
            padding: 0;
        }
        
        .file-list li {
            padding: 8px 0;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .file-list li i {
            color: #e74c3c;
        }
        
        .file-list li.exists {
            color: #27ae60;
        }
        
        .file-list li.missing {
            color: #e74c3c;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-cube"></i> Composer Manager</h1>
            <p>BM-5 CCSBM - Gerenciamento de Dependências</p>
        </div>
        
        <div class="content">
            <div class="info-box">
                <h3><i class="fas fa-info-circle"></i> Informações do Sistema</h3>
                <p><strong>Diretório:</strong> <?php echo __DIR__; ?></p>
                <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
                <p><strong>Composer:</strong> <?php echo $composer_executable ? 'Encontrado' : 'Não encontrado'; ?></p>
                <p><strong>composer.json:</strong> <?php echo file_exists(__DIR__ . '/composer.json') ? '✓ Existe' : '✗ Não existe'; ?></p>
                <p><strong>vendor/autoload.php:</strong> <?php echo file_exists(__DIR__ . '/vendor/autoload.php') ? '✓ Existe' : '✗ Não existe'; ?></p>
            </div>
            
            <?php if (isset($mensagem)): ?>
            <div class="status-box">
                <i class="fas <?php echo $return_var === 0 ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                <span><?php echo $mensagem; ?></span>
            </div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="?action=install" class="btn btn-install">
                    <i class="fas fa-download"></i> Composer Install
                </a>
                <a href="?action=update" class="btn btn-update">
                    <i class="fas fa-sync-alt"></i> Composer Update
                </a>
                <a href="?action=dump-autoload" class="btn btn-dump">
                    <i class="fas fa-broom"></i> Dump Autoload
                </a>
            </div>
            
            <div class="package-input">
                <input type="text" id="package-name" placeholder="Ex: monolog/monolog" value="phpoffice/phpspreadsheet">
                <button onclick="requirePackage()" class="btn btn-require">
                    <i class="fas fa-plus"></i> Require Package
                </button>
            </div>
            
            <div class="file-list">
                <h3 style="color: #2c3e50; margin-bottom: 10px;">
                    <i class="fas fa-file-code" style="color: #e74c3c;"></i> Arquivos de Dependência
                </h3>
                <ul>
                    <?php
                    $files = [
                        'composer.json' => file_exists(__DIR__ . '/composer.json'),
                        'composer.lock' => file_exists(__DIR__ . '/composer.lock'),
                        'vendor/autoload.php' => file_exists(__DIR__ . '/vendor/autoload.php'),
                        'vendor/bin/' => is_dir(__DIR__ . '/vendor/bin')
                    ];
                    
                    foreach ($files as $file => $exists):
                    ?>
                    <li class="<?php echo $exists ? 'exists' : 'missing'; ?>">
                        <i class="fas <?php echo $exists ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                        <?php echo $file; ?> - <?php echo $exists ? 'Instalado' : 'Não instalado'; ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="footer">
                <p><i class="fas fa-shield-alt"></i> Este script só pode ser executado em ambiente local (localhost)</p>
                <div class="warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>ATENÇÃO:</strong> Remova este arquivo (composer_install.php) após a instalação das dependências!
                </div>
                <p style="margin-top: 15px;">
                    <a href="index.php" style="color: #e74c3c; text-decoration: none;">
                        <i class="fas fa-arrow-left"></i> Voltar para o sistema
                    </a>
                </p>
            </div>
        </div>
    </div>
    
    <script>
    function requirePackage() {
        const package = document.getElementById('package-name').value.trim();
        if (package) {
            window.location.href = '?action=require&package=' + encodeURIComponent(package);
        } else {
            alert('Digite o nome do pacote');
        }
    }
    </script>
</body>
</html>