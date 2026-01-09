<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica Prenotazione - Sportello Digitale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Verifica Prenotazione</h1>
        <a href="index.php">← Torna alla home</a>
    </header>

    <main>
        <?php if ($nonTrovata): ?>
            <h4>Prenotazione non trovata</h4>
            <p>Non è stata trovata nessuna prenotazione con i dati inseriti.</p>
            <p>Verifica di aver inserito correttamente il codice prenotazione e il codice fiscale.</p>
        <?php endif; ?>

        <?php if ($prenotazione): ?>
            <h3>Dettagli Prenotazione</h3>
            
            <p>Stato: <strong><?= html($prenotazione['stato']) ?></strong></p>
            
            <p>Codice Prenotazione: <?= html($prenotazione['id']) ?></p>
            <p>Data: <?= date('d/m/Y', strtotime($prenotazione['data'])) ?></p>
            <p>Ora: <?= html($prenotazione['ora']) ?></p>
            <p>Ufficio: <?= html($prenotazione['ufficio']) ?></p>
            <p>Nome: <?= html($prenotazione['nome']) ?></p>
            <p>Cognome: <?= html($prenotazione['cognome']) ?></p>
            <p>Email: <?= html($prenotazione['email']) ?></p>
            <p>Data creazione: <?= date('d/m/Y H:i', strtotime($prenotazione['timestampCreazione'])) ?></p>

            <?php if ($prenotazione['stato'] === STATO_CONFERMATA): ?>
                <p>La tua prenotazione è stata confermata. Ti aspettiamo in data <?= date('d/m/Y', strtotime($prenotazione['data'])) ?> alle ore <?= html($prenotazione['ora']) ?>.</p>
            <?php elseif ($prenotazione['stato'] === STATO_INSERITA): ?>
                <p>La tua prenotazione è in attesa di conferma da parte degli operatori.</p>
            <?php elseif ($prenotazione['stato'] === STATO_ANNULLATA): ?>
                <p>Questa prenotazione è stata annullata.</p>
            <?php endif; ?>

            <a href="index.php?page=verifica">Verifica un'altra prenotazione</a>
            <br>
            <a href="index.php">Torna alla home</a>
        <?php else: ?>
            <p>Inserisci il codice della tua prenotazione e il tuo codice fiscale per verificare lo stato.</p>
            
            <form method="POST" action="index.php?page=verifica">
                <label for="id">Codice Prenotazione:</label>
                <input type="text" 
                       id="id" 
                       name="id" 
                       value="<?= html($_POST['id'] ?? '') ?>" 
                       required>
                <br>

                <label for="codiceFiscale">Codice Fiscale:</label>
                <input type="text" 
                       id="codiceFiscale" 
                       name="codiceFiscale" 
                       maxlength="16" 
                       value="<?= html($_POST['codiceFiscale'] ?? '') ?>" 
                       required>
                <br>

                <button type="submit">Verifica</button>
                <a href="index.php">Annulla</a>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>