<?php

class PrenotazioneController {
    
    public function prenota() {
        $errori = [];
        $successo = false;
        $idPrenotazione = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = trim($_POST['data'] ?? '');
            $ora = trim($_POST['ora'] ?? '');
            $ufficio = trim($_POST['ufficio'] ?? '');
            $nome = trim($_POST['nome'] ?? '');
            $cognome = trim($_POST['cognome'] ?? '');
            $cf = trim($_POST['codiceFiscale'] ?? '');
            $email = trim($_POST['email'] ?? '');
            
            if (empty($data)) {
                $errori[] = "La data è obbligatoria";
            } elseif (!Prenotazione::validaData($data)) {
                $errori[] = "La data non può essere nel passato";
            }
            
            if (empty($ora)) {
                $errori[] = "L'ora è obbligatoria";
            }
            
            if (empty($ufficio) || !in_array($ufficio, UFFICI)) {
                $errori[] = "Seleziona un ufficio valido";
            }
            
            if (empty($nome)) {
                $errori[] = "Il nome è obbligatorio";
            }
            
            if (empty($cognome)) {
                $errori[] = "Il cognome è obbligatorio";
            }
            
            if (empty($cf)) {
                $errori[] = "Il codice fiscale è obbligatorio";
            } elseif (!Prenotazione::validaCodiceFiscale($cf)) {
                $errori[] = "Il codice fiscale deve essere di 16 caratteri";
            }
            
            if (empty($email)) {
                $errori[] = "L'email è obbligatoria";
            } elseif (!Prenotazione::validaEmail($email)) {
                $errori[] = "L'email non è valida";
            }
            
            if (empty($errori) && Prenotazione::existsSlot($data, $ora, $ufficio)) {
                $errori[] = "Questo slot è già stato prenotato. Scegli un altro orario.";
            }
            
            if (empty($errori)) {
                $idPrenotazione = Prenotazione::create($data, $ora, $ufficio, $nome, $cognome, $cf, $email);
                $successo = true;
            }
        }
        
        require_once ROOT_PATH . '/views/prenota.php';
    }
    
    public function verifica() {
        $prenotazione = null;
        $nonTrovata = false;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = trim($_POST['id'] ?? '');
            $cf = trim($_POST['codiceFiscale'] ?? '');
            
            if (!empty($id) && !empty($cf)) {
                $prenotazione = Prenotazione::findByIdAndCF($id, $cf);
                if ($prenotazione === null) {
                    $nonTrovata = true;
                }
            }
        }
        
        require_once ROOT_PATH . '/views/verifica.php';
    }
}
?>