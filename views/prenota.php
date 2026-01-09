<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenota Appuntamento - Sportello Digitale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Prenota Appuntamento</h1>
        <a href="index.php">← Torna alla home</a>
    </header>

    <main>
        <?php if ($successo): ?>
            <h3>Prenotazione completata!</h3>
            <p>La tua prenotazione è stata registrata con successo.</p>
            <p><strong>Codice Prenotazione: <?= html($idPrenotazione) ?></strong></p>
            <p>Conserva questo codice e il tuo codice fiscale per verificare lo stato della prenotazione.</p>
            <a href="index.php?page=verifica">Verifica prenotazione</a>
            <br>
            <a href="index.php">Torna alla home</a>
        <?php else: ?>
            <?php if (!empty($errori)): ?>
                <h4>Errori:</h4>
                <ul>
                    <?php foreach ($errori as $errore): ?>
                        <li><?= html($errore) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="POST" action="index.php?page=prenota">
                <h3>Quando</h3>
                
                <label for="data">Data appuntamento:</label>
                <input type="date" 
                       id="data" 
                       name="data" 
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>" 
                       value="<?= html($_POST['data'] ?? '') ?>" 
                       required>
                <br>

                <label for="ora">Ora:</label>
                <select id="ora" name="ora" required>
                    <option value="">-- Seleziona orario --</option>
                    <?php foreach (ORARI_DISPONIBILI as $orario): ?>
                        <option value="<?= $orario ?>" 
                                <?= (isset($_POST['ora']) && $_POST['ora'] === $orario) ? 'selected' : '' ?>>
                            <?= $orario ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br>

                <label for="ufficio">Ufficio:</label>
                <select id="ufficio" name="ufficio" required>
                    <option value="">-- Seleziona ufficio --</option>
                    <?php foreach (UFFICI as $uff): ?>
                        <option value="<?= $uff ?>" 
                                <?= (isset($_POST['ufficio']) && $_POST['ufficio'] === $uff) ? 'selected' : '' ?>>
                            <?= $uff ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <br>

                <h3>Dati personali</h3>
                
                <label for="nome">Nome:</label>
                <input type="text" 
                       id="nome" 
                       name="nome" 
                       value="<?= html($_POST['nome'] ?? '') ?>" 
                       required>
                <br>

                <label for="cognome">Cognome:</label>
                <input type="text" 
                       id="cognome" 
                       name="cognome" 
                       value="<?= html($_POST['cognome'] ?? '') ?>" 
                       required>
                <br>

                <label for="codiceFiscale">Codice Fiscale:</label>
                <input type="text" 
                       id="codiceFiscale" 
                       name="codiceFiscale" 
                       maxlength="16" 
                       value="<?= html($_POST['codiceFiscale'] ?? '') ?>" 
                       placeholder="16 caratteri"
                       required>
                <br>

                <label for="email">Email:</label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="<?= html($_POST['email'] ?? '') ?>" 
                       required>
                <br>

                <button type="submit">Conferma Prenotazione</button>
                <a href="index.php">Annulla</a>
            </form>
        <?php endif; ?>
    </main>
</body>
</html>