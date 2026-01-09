<?php

class Operatore {
    
    public static function verificaLogin($username, $password) {
        if (!file_exists(FILE_OPERATORI)) {
            return false;
        }
        
        $file = fopen(FILE_OPERATORI, 'r');
        fgetcsv($file, 0, ';');
        
        while (($row = fgetcsv($file, 0, ';')) !== false) {
            if (count($row) >= 4) {
                $id = $row[0];
                $user = $row[1];
                $passwordHash = $row[2];
                $ruolo = $row[3];
                
                if ($user === $username && password_verify($password, $passwordHash)) {
                    fclose($file);
                    return [
                        'id' => $id,
                        'username' => $user,
                        'ruolo' => $ruolo
                    ];
                }
            }
        }
        
        fclose($file);
        return false;
    }
    
    public static function isAutenticato() {
        return isset($_SESSION['operatore_id']);
    }
    
    public static function getLoggato() {
        if (self::isAutenticato()) {
            return [
                'id' => $_SESSION['operatore_id'],
                'username' => $_SESSION['operatore_username'],
                'ruolo' => $_SESSION['operatore_ruolo']
            ];
        }
        return null;
    }
    
    public static function login($operatore) {
        $_SESSION['operatore_id'] = $operatore['id'];
        $_SESSION['operatore_username'] = $operatore['username'];
        $_SESSION['operatore_ruolo'] = $operatore['ruolo'];
    }
    
    public static function logout() {
        session_unset();
        session_destroy();
    }
}
?>