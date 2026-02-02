<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un site</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier un site</h1>

    <section class="form-container">
        <form method="POST" action="">
            <div class="form-group">
                <label for="site_name" class="form-label">Nom du site :</label>
                <input type="text" class="form-input" id="site_name" name="site_name" value="<?= htmlspecialchars($name) ?>" required>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
            </div>
        </form>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=site/index">
            Retour à la liste des sites
        </a>
    </p>
</body>
</html>
