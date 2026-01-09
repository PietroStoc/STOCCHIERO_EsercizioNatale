<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Operatori - Sportello Digitale</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Area Operatori</h1>
        <a href="index.php">← Torna alla home</a>
    </header>

    <main>
        <h3>Accesso Riservato</h3>
        <p>Inserisci le tue credenziali per accedere all'area operatori.</p>

        <?php if (!empty($errore)): ?>
            <p><?= html($errore) ?></p>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">
            <label for="username">Username:</label>
            <input type="text" 
                   id="username" 
                   name="username" 
                   value="<?= html($_POST['username'] ?? '') ?>" 
                   required 
                   autofocus>
            <br>

            <label for="password">Password:</label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   required>
            <br>

            <button type="submit">Accedi</button>
        </form>

        <p>Credenziali di prova: Username: <strong>test</strong> | Password: <strong>test1</strong></p>
    </main>
</body>
</html>