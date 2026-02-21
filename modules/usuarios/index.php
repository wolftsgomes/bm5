<?php
// modules/usuarios/index.php
// Módulo de Usuários - PONTO DE ENTRADA CORRIGIDO

// Verificar se está logado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../../login.php");
    exit();
}

// Verificar permissão (apenas master e admin podem acessar)
if (!in_array($_SESSION['usuario_tipo'], ['master', 'admin'])) {
    header("Location: ../../index.php?modulo=dashboard&erro=acesso_negado");
    exit();
}

// DEFINIR CAMINHO ABSOLUTO
define('ROOT_PATH', dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR);

// Verificar se o arquivo pages/usuarios.php existe
$usuarios_page = ROOT_PATH . 'pages/usuarios.php';

if (file_exists($usuarios_page)) {
    // Incluir a página de usuários
    include_once $usuarios_page;
} else {
    // Mensagem de erro amigável se o arquivo não for encontrado
    echo "<!DOCTYPE html>
    <html lang='pt-BR'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Erro - Módulo Usuários</title>
        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
                margin: 0;
                padding: 0;
                display: flex;
                justify-content: center;
                align-items: center;
                min-height: 100vh;
            }
            .error-container {
                background: white;
                border-radius: 10px;
                padding: 40px;
                max-width: 600px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.2);
                text-align: center;
                border-top: 5px solid #e74c3c;
            }
            .error-icon {
                font-size: 5rem;
                color: #e74c3c;
                margin-bottom: 20px;
            }
            h1 {
                color: #2c3e50;
                margin-bottom: 15px;
            }
            p {
                color: #7f8c8d;
                margin-bottom: 25px;
                line-height: 1.6;
            }
            .btn {
                display: inline-block;
                padding: 12px 30px;
                background: #e74c3c;
                color: white;
                text-decoration: none;
                border-radius: 5px;
                font-weight: 600;
                transition: all 0.3s;
                border: none;
                cursor: pointer;
            }
            .btn:hover {
                background: #c0392b;
                transform: translateY(-3px);
                box-shadow: 0 10px 20px rgba(231,76,60,0.3);
            }
            .btn-secondary {
                background: #3498db;
                margin-left: 10px;
            }
            .btn-secondary:hover {
                background: #2980b9;
            }
            .file-path {
                background: #f8f9fa;
                padding: 10px;
                border-radius: 5px;
                font-family: monospace;
                margin: 15px 0;
                border-left: 4px solid #e74c3c;
                text-align: left;
                word-break: break-all;
            }
        </style>
    </head>
    <body>
        <div class='error-container'>
            <div class='error-icon'>
                <i class='fas fa-exclamation-triangle'></i>
            </div>
            <h1>Arquivo não encontrado</h1>
            <p>O arquivo necessário para carregar o módulo de usuários não foi encontrado.</p>
            <div class='file-path'>
                <strong>Caminho procurado:</strong><br>
                <?php echo htmlspecialchars($usuarios_page); ?>
            </div>
            <p>Verifique se o arquivo <strong>pages/usuarios.php</strong> existe na raiz do projeto.</p>
            <div>
                <a href='../../index.php?modulo=dashboard' class='btn'>
                    <i class='fas fa-home'></i> Voltar ao Dashboard
                </a>
                <a href='../../pages/usuarios.php' class='btn btn-secondary' target='_blank'>
                    <i class='fas fa-search'></i> Tentar acessar diretamente
                </a>
            </div>
        </div>
    </body>
    </html>";
}
?>