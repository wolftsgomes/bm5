<?php
// config/session.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class SessionManager {
    
    public static function iniciarSessao($usuario) {
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];
        $_SESSION['usuario_tipo'] = $usuario['tipo'];
        $_SESSION['logged_in'] = true;
        $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'];
        $_SESSION['last_activity'] = time();
    }

    public static function verificarSessao() {
        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: login.php");
            exit();
        }
        
        // Verificar timeout (30 minutos)
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
            self::encerrarSessao();
            header("Location: login.php?erro=expirada");
            exit();
        }
        
        // Verificar IP e User Agent
        if ($_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR'] || 
            $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
            self::encerrarSessao();
            header("Location: login.php?erro=invalida");
            exit();
        }
        
        $_SESSION['last_activity'] = time();
        return true;
    }

    public static function verificarNivel($niveis_permitidos) {
        self::verificarSessao();
        if (!in_array($_SESSION['usuario_tipo'], $niveis_permitidos)) {
            header("Location: index.php?erro=acesso_negado");
            exit();
        }
    }

    public static function encerrarSessao() {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}
?>