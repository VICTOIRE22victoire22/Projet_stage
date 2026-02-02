<!-- 
    Code HTML permettant d'afficher le formulaire d'édition d'un bâtiment.
    Ici le PHP permet d'afficher dans les inputs les données déjà existantes en base de données.
-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un bâtiment</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modification un bâtiment</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="building_name" class="form-label">Nom du bâtiment :</label>
                <input type="text" class="form-input" id="building_name" name="building_name" value="<?= htmlspecialchars($name) ?>" required>
            </div>

            <div class="form-group">
                <label for="building_address" class="form-label">Adresse :</label>
                <input type="text" class="form-input" id="building_address" name="building_address" value="<?= htmlspecialchars($address) ?>" required>
            </div>

            <div class="form-group">
                <label for="building_erp_category" class="form-label">Catégorie ERP :</label>
                <input type="number" class="form-input" id="building_erp_category" name="building_erp_category" value="<?= htmlspecialchars($erp_category) ?>" required>
            </div>

            <div class="form-group">
                <label for="building_site_id" class="form-label">Site lié au bâtiment :</label>
                <select name="building_site_id" id="building_site_id" class="form-input" required>
                    <?php foreach ($sites as $site): ?>
                        <option value="<?= htmlspecialchars($site['site_id']) ?>" <?= $site['site_id'] === $site_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($site['site_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
            </div>
        </form>
        <!-- permet le retour à la liste -->
        <p class="return_link">
            <a href="/index.php?page=agent/index" class='return_link-form'>
                Retour à la liste des bâtiments
            </a>
        </p>
    </section>
</body>
</html>

