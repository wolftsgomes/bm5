<?php
// api/teste.php
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'mensagem' => 'API funcionando',
    'caminho' => __FILE__
]);