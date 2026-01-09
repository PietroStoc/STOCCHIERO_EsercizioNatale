<?php

session_start();

define('ROOT_PATH', __DIR__ . '/..');
define('DATA_PATH', ROOT_PATH . '/data');

define('FILE_OPERATORI', DATA_PATH . '/operatori.csv');
define('FILE_PRENOTAZIONI', DATA_PATH . '/prenotazioni.csv');
define('FILE_LOG', DATA_PATH . '/log_operazioni.csv');

define('UFFICI', ['Anagrafe', 'Tributi', 'URP']);

define('STATO_INSERITA', 'INSERITA');
define('STATO_CONFERMATA', 'CONFERMATA');
define('STATO_ANNULLATA', 'ANNULLATA');

define('ORARI_DISPONIBILI', [
    '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
    '12:00', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30', '17:00'
]);

function autoloadModels($className) {
    $modelFile = ROOT_PATH . '/models/' . $className . '.php';
    if (file_exists($modelFile)) {
        require_once $modelFile;
    }
}

spl_autoload_register('autoloadModels');

function inizializzaFile() {
    if (!is_dir(DATA_PATH)) {
        mkdir(DATA_PATH, 0755, true);
    }
    
    if (!file_exists(FILE_OPERATORI)) {
        $header = "id;username;password_hash;ruolo\n";
        file_put_contents(FILE_OPERATORI, $header);
    }
    
    if (!file_exists(FILE_PRENOTAZIONI)) {
        $header = "id;data;ora;ufficio;nome;cognome;codiceFiscale;email;stato;timestampCreazione\n";
        file_put_contents(FILE_PRENOTAZIONI, $header);
    }
    
    if (!file_exists(FILE_LOG)) {
        $header = "timestamp;idOperatore;azione;idPrenotazione\n";
        file_put_contents(FILE_LOG, $header);
    }
}

inizializzaFile();

function html($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>