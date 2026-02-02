<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout / Modification d'un PABX</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Ajout / Modification d'un PABX</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="pabx_brand" class="form-label">Marque du pabx :</label>
                <input type="text" class="form-input" id="pabx_brand" name="pabx_brand" value="<?= htmlspecialchars($pabx_brand) ?>" required>
            </div>

            <div class="form-group">
                <label for="pabx_model" class="form-label">Modèle du pabx :</label>
                <input type="text" class="form-input" id="pabx_model" name="pabx_model" value="<?= htmlspecialchars($pabx_model) ?>" required>
            </div>

            <div class="form-group">
                <label for="pabx_series_number" class="form-label">Numéro de série du pabx :</label>
                <input type="text" class="form-input" id="pabx_series_number" name="pabx_series_number" value="<?= htmlspecialchars($pabx_series_number) ?>" required>
            </div>

            <div class="form-group">
                <label for="pabx_building_id" class="form-label">Bâtiment du pabx :</label>
                <select name="pabx_building_id" id="pabx_building_id" class="form-input" required>
                    <option value="" disabled hidden>Sélectionner un bâtiment</option>
                    <?php foreach ($buildings as $building): ?>
                        <option value="<?= htmlspecialchars($building['building_id']) ?>" <?= $building['building_id'] === $pabx_building_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($building['building_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
            </div>
        </form>
    </section>
     <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=pabx/index">
            Retour à la liste des PABX
        </a>
    </p>
</body>
</html>
