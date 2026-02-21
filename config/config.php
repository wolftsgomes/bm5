<?php
// config/config.php
session_start();

// URL base do sistema (sem barra no final)
define('BASE_URL', 'https://limegreen-gazelle-936949.hostingersite.com');
define('BASE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);

// Configurações de timezone
date_default_timezone_set('America/Cuiaba');

// Configurações de erro (desative em produção)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Função para gerar URLs absolutas
function base_url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}
?>