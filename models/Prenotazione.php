<?php

class Prenotazione {
    
    public static function getAll() {
        if (!file_exists(FILE_PRENOTAZIONI)) {
            return [];
        }
        
        $prenotazioni = [];
        $file = fopen(FILE_PRENOTAZIONI, 'r');
        fgetcsv($file, 0, ';');
        
        while (($row = fgetcsv($file, 0, ';')) !== false) {
            if (count($row) >= 10) {
                $prenotazioni[] = [
                    'id' => $row[0],
                    'data' => $row[1],
                    'ora' => $row[2],
                    'ufficio' => $row[3],
                    'nome' => $row[4],
                    'cognome' => $row[5],
                    'codiceFiscale' => $row[6],
                    'email' => $row[7],
                    'stato' => $row[8],
                    'timestampCreazione' => $row[9]
                ];
            }
        }
        
        fclose($file);
        return $prenotazioni;
    }
    
    private static function saveAll($prenotazioni) {
        $file = fopen(FILE_PRENOTAZIONI, 'w');
        fputcsv($file, ['id', 'data', 'ora', 'ufficio', 'nome', 'cognome', 'codiceFiscale', 'email', 'stato', 'timestampCreazione'], ';');
        
        foreach ($prenotazioni as $p) {
            fputcsv($file, [
                $p['id'], $p['data'], $p['ora'], $p['ufficio'],
                $p['nome'], $p['cognome'], $p['codiceFiscale'],
                $p['email'], $p['stato'], $p['timestampCreazione']
            ], ';');
        }
        
        fclose($file);
    }
    
    public static function create($data, $ora, $ufficio, $nome, $cognome, $cf, $email) {
        $prenotazioni = self::getAll();
        
        $maxId = 0;
        foreach ($prenotazioni as $p) {
            if ($p['id'] > $maxId) {
                $maxId = $p['id'];
            }
        }
        $nuovoId = $maxId + 1;
        
        $nuovaPrenotazione = [
            'id' => $nuovoId,
            'data' => $data,
            'ora' => $ora,
            'ufficio' => $ufficio,
            'nome' => $nome,
            'cognome' => $cognome,
            'codiceFiscale' => strtoupper($cf),
            'email' => $email,
            'stato' => STATO_INSERITA,
            'timestampCreazione' => date('Y-m-d H:i:s')
        ];
        
        $prenotazioni[] = $nuovaPrenotazione;
        self::saveAll($prenotazioni);
        
        return $nuovoId;
    }
    
    public static function findByIdAndCF($id, $cf) {
        $prenotazioni = self::getAll();
        
        foreach ($prenotazioni as $p) {
            if ($p['id'] == $id && strtoupper($p['codiceFiscale']) === strtoupper($cf)) {
                return $p;
            }
        }
        
        return null;
    }
    
    public static function existsSlot($data, $ora, $ufficio) {
        $prenotazioni = self::getAll();
        
        foreach ($prenotazioni as $p) {
            if ($p['data'] === $data && 
                $p['ora'] === $ora && 
                $p['ufficio'] === $ufficio &&
                ($p['stato'] === STATO_INSERITA || $p['stato'] === STATO_CONFERMATA)) {
                return true;
            }
        }
        
        return false;
    }
    
    public static function updateStato($id, $nuovoStato) {
        $prenotazioni = self::getAll();
        $aggiornata = false;
        
        for ($i = 0; $i < count($prenotazioni); $i++) {
            if ($prenotazioni[$i]['id'] == $id) {
                $prenotazioni[$i]['stato'] = $nuovoStato;
                $aggiornata = true;
                break;
            }
        }
        
        if ($aggiornata) {
            self::saveAll($prenotazioni);
        }
        
        return $aggiornata;
    }
    
    public static function validaCodiceFiscale($cf) {
        return preg_match('/^[A-Z0-9]{16}$/i', $cf);
    }
    
    public static function validaEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    public static function validaData($data) {
        $dataOggi = date('Y-m-d');
        return $data >= $dataOggi;
    }
}
?>