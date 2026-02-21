<?php
echo "<h2>Verificação do Composer</h2>";

$vendor_path = __DIR__ . '/vendor/autoload.php';

if (file_exists($vendor_path)) {
    echo "✅ vendor/autoload.php encontrado!<br>";
    require_once $vendor_path;
    echo "✅ Autoload carregado com sucesso!<br>";
    
    if (class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
        echo "✅ PhpSpreadsheet instalado!<br>";
    } else {
        echo "❌ PhpSpreadsheet não encontrado<br>";
    }
    
    if (class_exists('Dompdf\\Dompdf')) {
        echo "✅ Dompdf instalado!<br>";
    } else {
        echo "❌ Dompdf não encontrado<br>";
    }
} else {
    echo "❌ vendor/autoload.php NÃO encontrado!<br>";
    echo "<p>Execute no terminal:</p>";
    echo "<pre>cd C:\\xampp\\htdocs\\bm5<br>composer install</pre>";
}
?>