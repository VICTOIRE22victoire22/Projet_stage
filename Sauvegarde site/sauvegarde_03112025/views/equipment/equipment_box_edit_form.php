<!-- 
    Code HTML permettant d'afficher le formulaire d'édition d'un équipement de type box.
    Ici le PHP permet d'afficher dans les inputs les données déjà existantes en base de données,
    et d'afficher les différentes options du select.
-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une box</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier une box</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="equipment_series_number" class="form-label">Numéro de série de l'équipement :</label>
                <input type="text" class="form-input" id="equipment_series_number" name="equipment_series_number" value="<?= htmlspecialchars($equipment_series_number) ?>" required>
            </div>

            <div class="form-group">
                <label for="equipment_model" class="form-label">Modèle de l'équipement :</label>
                <input type="text" class="form-input" id="equipment_model" name="equipment_model" value="<?= htmlspecialchars($equipment_model) ?>" required>
            </div>

            <div class="form-group">
                <label for="equipment_type" class="form-label">Type d'équipement :</label>
                <select name="equipment_type" id="equipment_type" class="form-input" required>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= htmlspecialchars($type) ?>" <?= $equipment_type === $type ? 'selected' : "" ?>>
                            <?= ucfirst($type) ?>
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
        <a href="/index.php?page=equipment/index">
            Retour à la liste des équipements box
        </a>
    </p>
</body>
</html>
