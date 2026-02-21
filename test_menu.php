<?php
// test_menu.php
require_once 'config/database.php';
require_once 'config/session.php';

// Forçar login para teste (comente depois)
if (!isset($_SESSION['logged_in'])) {
    $_SESSION['logged_in'] = true;
    $_SESSION['usuario_id'] = 1;
    $_SESSION['usuario_nome'] = 'Teste';
    $_SESSION['usuario_tipo'] = 'master';
}

echo "<h1>🔍 Diagnóstico do Menu Usuários</h1>";

// 1. Verificar se a tabela modulos_sistema existe
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SHOW TABLES LIKE 'modulos_sistema'";
    $stmt = $db->query($query);
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✅ Tabela 'modulos_sistema' existe</p>";
    } else {
        echo "<p style='color: red;'>❌ Tabela 'modulos_sistema' NÃO existe</p>";
        echo "<p>Execute o SQL:</p>";
        echo "<pre>";
        echo "CREATE TABLE modulos_sistema (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(50) NOT NULL UNIQUE,
            titulo VARCHAR(100) NOT NULL,
            icone VARCHAR(50),
            descricao TEXT,
            ordem INT DEFAULT 0,
            nivel_acesso VARCHAR(100) DEFAULT 'todos',
            status ENUM('ativo','inativo','desenvolvimento') DEFAULT 'ativo'
        );";
        echo "</pre>";
    }
    
    // 2. Verificar dados na tabela
    if (isset($db)) {
        $query = "SELECT * FROM modulos_sistema WHERE nome = 'usuarios'";
        $stmt = $db->query($query);
        if ($stmt->rowCount() > 0) {
            echo "<p style='color: green;'>✅ Módulo 'usuarios' encontrado na tabela</p>";
        } else {
            echo "<p style='color: orange;'>⚠️ Módulo 'usuarios' NÃO encontrado na tabela</p>";
        }
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Erro: " . $e->getMessage() . "</p>";
}

// 3. Verificar o arquivo sidebar.php
echo "<h2>📁 Verificando sidebar.php</h2>";
$sidebar_file = __DIR__ . '/includes/sidebar.php';
if (file_exists($sidebar_file)) {
    echo "<p style='color: green;'>✅ includes/sidebar.php existe</p>";
    
    // Ler o arquivo e procurar pela seção de usuários
    $content = file_get_contents($sidebar_file);
    if (strpos($content, 'pagina=usuarios') !== false) {
        echo "<p style='color: green;'>✅ Link para usuários encontrado no sidebar</p>";
    } else {
        echo "<p style='color: red;'>❌ Link para usuários NÃO encontrado no sidebar</p>";
    }
} else {
    echo "<p style='color: red;'>❌ includes/sidebar.php NÃO existe</p>";
}

// 4. Verificar se o usuário atual tem permissão
echo "<h2>👤 Informações do Usuário</h2>";
echo "<p>Tipo de usuário na sessão: <strong>" . ($_SESSION['usuario_tipo'] ?? 'não definido') . "</strong></p>";

if ($_SESSION['usuario_tipo'] == 'master' || $_SESSION['usuario_tipo'] == 'admin') {
    echo "<p style='color: green;'>✅ Usuário tem permissão para ver o menu Usuários</p>";
} else {
    echo "<p style='color: orange;'>⚠️ Usuário NÃO tem permissão para ver o menu Usuários (precisa ser master ou admin)</p>";
}

// 5. Verificar o arquivo pages/usuarios.php
echo "<h2>📁 Verificando pages/usuarios.php</h2>";
$usuarios_page = __DIR__ . '/pages/usuarios.php';
if (file_exists($usuarios_page)) {
    echo "<p style='color: green;'>✅ pages/usuarios.php existe</p>";
} else {
    echo "<p style='color: red;'>❌ pages/usuarios.php NÃO existe</p>";
}

// 6. Sugestões
echo "<h2>💡 SOLUÇÃO RÁPIDA</h2>";
echo "<p>Se o menu não aparece, edite o arquivo <strong>includes/sidebar.php</strong> e adicione MANUALMENTE:</p>";
echo "<pre style='background: #f4f4f4; padding: 15px; border-radius: 5px;'>";
echo '&lt;?php if (in_array($usuario_tipo, [\'master\', \'admin\'])): ?&gt;
&lt;li class="nav-item"&gt;
    &lt;a href="index.php?modulo=usuarios" class="nav-link &lt;?php echo $modulo_atual == \'usuarios\' ? \'active\' : \'\'; ?&gt;"&gt;
        &lt;i class="fas fa-users"&gt;&lt;/i&gt;
        &lt;span&gt;Usuários&lt;/span&gt;
    &lt;/a&gt;
&lt;/li&gt;
&lt;?php endif; ?&gt;';
echo "</pre>";

echo "<p><a href='index.php' style='background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Voltar ao Sistema</a></p>";
?>