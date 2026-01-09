<?php

class AuthController {
    
    public function login() {
        if (Operatore::isAutenticato()) {
            header('Location: index.php?page=dashboard');
            exit;
        }
        
        $errore = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            
            if (!empty($username) && !empty($password)) {
                $operatore = Operatore::verificaLogin($username, $password);
                
                if ($operatore) {
                    Operatore::login($operatore);
                    header('Location: index.php?page=dashboard');
                    exit;
                } else {
                    $errore = 'Username o password non corretti';
                }
            } else {
                $errore = 'Inserisci username e password';
            }
        }
        
        require_once ROOT_PATH . '/views/login.php';
    }
    
    public function logout() {
        Operatore::logout();
        header('Location: index.php');
        exit;
    }
}
?>