<?php

class DashboardController {
    
    private function richiedeAuth() {
        if (!Operatore::isAutenticato()) {
            header('Location: index.php?page=login');
            exit;
        }
    }
    
    public function index() {
        $this->richiedeAuth();
        
        $operatore = Operatore::getLoggato();
        $prenotazioni = Prenotazione::getAll();
        
        $filtroData = $_GET['filtroData'] ?? '';
        $filtroUfficio = $_GET['filtroUfficio'] ?? '';
        $filtroStato = $_GET['filtroStato'] ?? '';
        
        $prenotazioniFiltrate = array_filter($prenotazioni, function($p) use ($filtroData, $filtroUfficio, $filtroStato) {
            if (!empty($filtroData) && $p['data'] !== $filtroData) {
                return false;
            }
            if (!empty($filtroUfficio) && $p['ufficio'] !== $filtroUfficio) {
                return false;
            }
            if (!empty($filtroStato) && $p['stato'] !== $filtroStato) {
                return false;
            }
            return true;
        });
        
        usort($prenotazioniFiltrate, function($a, $b) {
            $dataCompare = strcmp($a['data'], $b['data']);
            if ($dataCompare !== 0) {
                return $dataCompare;
            }
            return strcmp($a['ora'], $b['ora']);
        });
        
        require_once ROOT_PATH . '/views/dashboard.php';
    }
    
    public function azione() {
        $this->richiedeAuth();
        
        $operatore = Operatore::getLoggato();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = trim($_POST['id'] ?? '');
            $azione = trim($_POST['azione'] ?? '');
            
            if (!empty($id) && in_array($azione, ['conferma', 'annulla'])) {
                $nuovoStato = ($azione === 'conferma') ? STATO_CONFERMATA : STATO_ANNULLATA;
                
                $aggiornata = Prenotazione::updateStato($id, $nuovoStato);
                
                if ($aggiornata) {
                    Log::registra($operatore['id'], $azione, $id);
                    $_SESSION['messaggio'] = "Prenotazione #$id " . ($azione === 'conferma' ? 'confermata' : 'annullata') . " con successo.";
                    $_SESSION['tipo_messaggio'] = 'success';
                } else {
                    $_SESSION['messaggio'] = "Errore durante l'aggiornamento della prenotazione.";
                    $_SESSION['tipo_messaggio'] = 'error';
                }
            }
        }
        
        header('Location: index.php?page=dashboard');
        exit;
    }
}
?>