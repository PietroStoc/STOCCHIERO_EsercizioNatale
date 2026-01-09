<?php

class Log {
    
    public static function registra($idOperatore, $azione, $idPrenotazione) {
        $file = fopen(FILE_LOG, 'a');
        fputcsv($file, [
            date('Y-m-d H:i:s'),
            $idOperatore,
            $azione,
            $idPrenotazione
        ], ';');
        fclose($file);
    }
}
?>