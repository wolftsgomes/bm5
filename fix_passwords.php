<?php
// fix_passwords_simple.php
// Versão simplificada para corrigir senhas

require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        die("Erro ao conectar ao banco de dados!");
    }
    
    echo "Conectado ao banco de dados.\n";
    
    // Array com emails para corrigir
    $emails = [
        'master@sistema.com',
        'admin@sistema.com', 
        'usuario@sistema.com',
        'poliana@cbm.mt.gov.br',
        'wolftsgomes@gmail.com',
        'clelsonmachado@hotmail.com'
    ];
    
    $senha_hash = password_hash('12345678', PASSWORD_DEFAULT);
    
    $db->beginTransaction();
    
    $contador = 0;
    foreach ($emails as $email) {
        $stmt = $db->prepare("UPDATE usuarios SET senha = :senha WHERE email = :email");
        $result = $stmt->execute([
            ':senha' => $senha_hash,
            ':email' => $email
        ]);
        
        if ($result && $stmt->rowCount() > 0) {
            echo "✓ Senha atualizada para: $email\n";
            $contador++;
        }
    }
    
    $db->commit();
    
    echo "\n✅ Total de usuários atualizados: $contador\n";
    echo "Todas as senhas foram definidas como: 12345678\n";
    
} catch (Exception $e) {
    if (isset($db)) {
        $db->rollBack();
    }
    echo "❌ Erro: " . $e->getMessage() . "\n";
}
?>