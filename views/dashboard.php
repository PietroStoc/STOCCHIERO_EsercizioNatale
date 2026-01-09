<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Operatori - Sportello Digitale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Dashboard Operatori</h1>
        <span><?= html($operatore['username']) ?> (<?= html($operatore['ruolo']) ?>)</span>
        <a href="index.php?page=logout">Logout</a>
    </header>

    <main>
        <?php if (isset($_SESSION['messaggio'])): ?>
            <p><?= html($_SESSION['messaggio']) ?></p>
            <?php 
                unset($_SESSION['messaggio']);
                unset($_SESSION['tipo_messaggio']);
            ?>
        <?php endif; ?>

        <h3>Filtri</h3>
        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="dashboard">
            
            <label for="filtroData">Data:</label>
            <input type="date" 
                   id="filtroData" 
                   name="filtroData" 
                   value="<?= html($filtroData) ?>">
            <br>

            <label for="filtroUfficio">Ufficio:</label>
            <select id="filtroUfficio" name="filtroUfficio">
                <option value="">Tutti</option>
                <?php foreach (UFFICI as $uff): ?>
                    <option value="<?= $uff ?>" <?= $filtroUfficio === $uff ? 'selected' : '' ?>>
                        <?= $uff ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <br>

            <label for="filtroStato">Stato:</label>
            <select id="filtroStato" name="filtroStato">
                <option value="">Tutti</option>
                <option value="<?= STATO_INSERITA ?>" <?= $filtroStato === STATO_INSERITA ? 'selected' : '' ?>>
                    Inserita
                </option>
                <option value="<?= STATO_CONFERMATA ?>" <?= $filtroStato === STATO_CONFERMATA ? 'selected' : '' ?>>
                    Confermata
                </option>
                <option value="<?= STATO_ANNULLATA ?>" <?= $filtroStato === STATO_ANNULLATA ? 'selected' : '' ?>>
                    Annullata
                </option>
            </select>
            <br>

            <button type="submit">Applica Filtri</button>
            <a href="index.php?page=dashboard">Reset</a>
        </form>

        <h3>Statistiche</h3>
        <p>Totale Prenotazioni: <?= count($prenotazioni) ?></p>
        <p>In Attesa: <?= count(array_filter($prenotazioni, fn($p) => $p['stato'] === STATO_INSERITA)) ?></p>
        <p>Confermate: <?= count(array_filter($prenotazioni, fn($p) => $p['stato'] === STATO_CONFERMATA)) ?></p>

        <h3>Elenco Prenotazioni (<?= count($prenotazioniFiltrate) ?>)</h3>

        <?php if (empty($prenotazioniFiltrate)): ?>
            <p>Nessuna prenotazione trovata con i filtri selezionati.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Data</th>
                        <th>Ora</th>
                        <th>Ufficio</th>
                        <th>Cittadino</th>
                        <th>Codice Fiscale</th>
                        <th>Email</th>
                        <th>Stato</th>
                        <th>Azioni</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($prenotazioniFiltrate as $p): ?>
                        <tr>
                            <td><?= html($p['id']) ?></td>
                            <td><?= date('d/m/Y', strtotime($p['data'])) ?></td>
                            <td><?= html($p['ora']) ?></td>
                            <td><?= html($p['ufficio']) ?></td>
                            <td><?= html($p['nome'] . ' ' . $p['cognome']) ?></td>
                            <td><?= html($p['codiceFiscale']) ?></td>
                            <td><?= html($p['email']) ?></td>
                            <td><?= html($p['stato']) ?></td>
                            <td>
                                <?php if ($p['stato'] === STATO_INSERITA): ?>
                                    <form method="POST" action="index.php?page=azione">
                                        <input type="hidden" name="id" value="<?= html($p['id']) ?>">
                                        <input type="hidden" name="azione" value="conferma">
                                        <button type="submit">Conferma</button>
                                    </form>
                                    <form method="POST" action="index.php?page=azione">
                                        <input type="hidden" name="id" value="<?= html($p['id']) ?>">
                                        <input type="hidden" name="azione" value="annulla">
                                        <button type="submit">Annulla</button>
                                    </form>
                                <?php elseif ($p['stato'] === STATO_CONFERMATA): ?>
                                    <form method="POST" action="index.php?page=azione">
                                        <input type="hidden" name="id" value="<?= html($p['id']) ?>">
                                        <input type="hidden" name="azione" value="annulla">
                                        <button type="submit">Annulla</button>
                                    </form>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>