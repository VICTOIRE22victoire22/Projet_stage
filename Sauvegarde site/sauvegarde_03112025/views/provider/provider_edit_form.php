<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un opérateur</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier un opérateur</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="provider_name" class="form-label">Nom de l'opérateur :</label>
                <input type="text" class="form-input" id="provider_name" name="provider_name" value="<?= htmlspecialchars($name) ?>" required>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
            </div>
        </form>
    </section> 
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=provider/index">
            Retour à la liste des opérateurs
        </a>
    </p>
</body>
</html>

