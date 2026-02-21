<?php
echo "<h1>🔍 Verificação de Caminhos - BM-5 CCSBM</h1>";

$paths = [
    'Raiz do Projeto' => __DIR__,
    'config/database.php' => __DIR__ . '/config/database.php',
    'modules/eventos/index.php' => __DIR__ . '/modules/eventos/index.php',
    'modules/eventos/pages/eventos.php' => __DIR__ . '/modules/eventos/pages/eventos.php',
    'modules/eventos/pages/calendario.php' => __DIR__ . '/modules/eventos/pages/calendario.php',
    'modules/eventos/pages/relatorios.php' => __DIR__ . '/modules/eventos/pages/relatorios.php',
    'modules/eventos/pages/dashboard.php' => __DIR__ . '/modules/eventos/pages/dashboard.php',
    'modules/apresentacao/index.php' => __DIR__ . '/modules/apresentacao/index.php',
    'api/eventos.php' => __DIR__ . '/api/eventos.php',
];

echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr><th>Arquivo</th><th>Caminho</th><th>Status</th></tr>";

foreach ($paths as $nome => $caminho) {
    $existe = file_exists($caminho) ? '✅ SIM' : '❌ NÃO';
    $cor = file_exists($caminho) ? '#d4edda' : '#f8d7da';
    echo "<tr style='background-color: $cor'>";
    echo "<td><strong>$nome</strong></td>";
    echo "<td><code>$caminho</code></td>";
    echo "<td>$existe</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>✅ Próximos passos:</h2>";
echo "<ol>";
echo "<li>Se todos os arquivos estiverem ✅ SIM, o sistema deve funcionar</li>";
echo "<li>Se algum arquivo estiver ❌ NÃO, crie a pasta/arquivo faltante</li>";
echo "<li>Após corrigir, teste novamente: <a href='index.php'>Ir para o sistema</a></li>";
echo "</ol>";
?>