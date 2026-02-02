<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une ligne téléphonique</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier une ligne téléphonique</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="phone_line_number" class="form-label">Numéro de ligne téléphonique :</label>
                <input type="text" class="form-input" id="phone_line_number" name="phone_line_number" value="<?= htmlspecialchars($phone_line_number) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone_line_status" class="form-label">Statut de la ligne téléphonique :</label>
                <select name="phone_line_status" id="phone_line_status" class="form-input" required>
                    <?php foreach ($statues as $status): ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $phone_line_status === $status ? 'selected' : '' ?>>
                            <?= ucfirst($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="phone_line_termination_number" class="form-label">Numéro de résiliation :</label>
                <input type="text" class="form-input" id="phone_line_termination_number" name="phone_line_termination_number" value="<?= htmlspecialchars($phone_line_termination_number) ?>">
            </div>

            <div class="form-group">
                <label for="phone_line_box_return_date" class="form-label">Date de retour de la box :</label>
                <input type="date" class="form-input" id="phone_line_box_return_date" name="phone_line_box_return_date" value="<?= htmlspecialchars($phone_line_box_return_date) ?>">
            </div>

            <div class="form-group">
                <label for="phone_line_agent_id" class="form-label">Ligne téléphonique attribuée à :</label>
                <select name="phone_line_agent_id" id="phone_line_agent_id" class="form-input">
                    <option value="">Aucun agent</option>
                    <?php foreach ($agents as $agent): ?>
                        <option value="<?= htmlspecialchars($agent['agent_id']) ?>" <?= $agent['agent_id'] === $phone_line_agent_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($agent['agent_firstname']) . " " . htmlspecialchars($agent['agent_lastname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="phone_line_building_id" class="form-label">Bâtiment de la ligne :</label>
                <select name="phone_line_building_id" id="phone_line_building_id" class="form-input" required>
                    <option value="">Aucun bâtiment</option>
                    <?php foreach ($buildings as $building): ?>
                        <option value="<?= htmlspecialchars($building['building_id']) ?>" <?= $building['building_id'] === $phone_line_building_id ? 'selected' : '' ?>>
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
        <a href="/index.php?page=phone_line/index">
            Retour à la liste des lignes téléphoniques
        </a>
    </p>
</body>
</html>
