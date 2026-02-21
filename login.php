<?php
// login.php
require_once 'config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se já estiver logado, redirecionar
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    
    if (empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos!";
    } else {
        try {
            $query = "SELECT * FROM usuarios WHERE email = :email AND ativo = 1";
            $stmt = $db->prepare($query);
            $stmt->execute([':email' => $email]);
            
            if ($usuario = $stmt->fetch()) {
                if (password_verify($senha, $usuario['senha'])) {
                    // Iniciar sessão
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['usuario_nome'] = $usuario['nome'];
                    $_SESSION['usuario_email'] = $usuario['email'];
                    $_SESSION['usuario_tipo'] = $usuario['tipo'];
                    $_SESSION['logged_in'] = true;
                    $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
                    $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
                    $_SESSION['last_activity'] = time();
                    
                    // Atualizar último acesso
                    $update = "UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = :id";
                    $stmt_up = $db->prepare($update);
                    $stmt_up->execute([':id' => $usuario['id']]);
                    
                    header("Location: index.php");
                    exit();
                } else {
                    $erro = "Senha incorreta!";
                }
            } else {
                $erro = "Usuário não encontrado!";
            }
        } catch (PDOException $e) {
            $erro = "Erro no banco de dados. Tente novamente.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BM-5 CCSBM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #e74c3c;
            --secondary-color: #3498db;
            --dark-color: #2c3e50;
            --light-color: #ecf0f1;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--dark-color) 0%, #34495e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(231,76,60,0.1) 0%, transparent 50%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            position: relative;
            z-index: 1;
            border-top: 5px solid var(--primary-color);
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: var(--dark-color);
            font-size: 2.5rem;
            font-weight: 700;
        }
        
        .logo h1 span {
            color: var(--primary-color);
        }

        .logo span {
            color: #666;
            font-size: 1rem;
            display: block;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        .form-group label i {
            color: var(--primary-color);
            margin-right: 5px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(231,76,60,0.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color) 0%, #c0392b 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(231,76,60,0.3);
        }

        .erro {
            background: rgba(192, 57, 43, 0.1);
            color: var(--danger-color);
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid var(--danger-color);
        }

        .info {
            text-align: center;
            margin-top: 20px;
            color: #666;
            font-size: 0.9rem;
        }

        .info i {
            color: var(--secondary-color);
            margin-right: 5px;
        }
        
        .credenciais {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 0.85rem;
            border: 1px solid #ddd;
        }
        
        .credenciais p {
            margin: 5px 0;
        }
        
        .credenciais strong {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>BM-5 <span>CCSBM</span></h1>
            <span>Sistema Integrado de Gestão</span>
        </div>
        
        <?php if ($erro): ?>
            <div class="erro">
                <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($erro); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['erro'])): ?>
            <div class="erro">
                <i class="fas fa-exclamation-circle"></i> 
                <?php 
                if ($_GET['erro'] == 'expirada') echo "Sessão expirada. Faça login novamente.";
                elseif ($_GET['erro'] == 'invalida') echo "Sessão inválida. Faça login novamente.";
                elseif ($_GET['erro'] == 'logout') echo "Logout realizado com sucesso!";
                elseif ($_GET['erro'] == 'acesso_negado') echo "Acesso negado. Você não tem permissão para acessar este módulo.";
                ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" autocomplete="off">
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> E-mail</label>
                <input type="email" name="email" required placeholder="Digite seu e-mail" 
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Senha</label>
                <input type="password" name="senha" required placeholder="Digite sua senha">
            </div>
            
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Entrar no Sistema
            </button>
        </form>
        
        <div class="info">
            <p><i class="fas fa-shield-alt"></i> Sistema seguro com autenticação de usuários</p>
            <p><i class="fas fa-building"></i> Centro de Comunicação Social - Bombeiro Militar</p>
        </div>
        
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="email"]').value = '';
        });
    </script>
</body>
</html>