<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un téléphone</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier un téléphone</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="phone_brand" class="form-label">Marque du téléphone :</label>
                <input type="text" class="form-input" id="phone_brand" name="phone_brand" value="<?= htmlspecialchars($phone_brand) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone_model" class="form-label">Modèle du téléphone :</label>
                <input type="text" class="form-input" id="phone_model" name="phone_model" value="<?= htmlspecialchars($phone_model) ?>" required>
            </div>

            <div class="form-group">
                <label for="phone_status" class="form-label">Statut du téléphone :</label>
                <select name="phone_status" id="phone_status" class="form-input" required>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $phone_status === $status ? 'selected' : '' ?>>
                            <?= ucfirst($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="phone_line_id" class="form-label">Ligne téléphonique liée :</label>
                <select name="phone_line_id" id="phone_line_id" class="form-input">
                    <option value="">Aucune ligne téléphonique</option>
                    <?php foreach ($phone_lines as $phone_line): ?>
                        <option value="<?= htmlspecialchars($phone_line['phone_line_id']) ?>" <?= $phone_line['phone_line_id'] === $phone_line_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($phone_line['phone_line_number']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="phone_agent_id" class="form-label">Téléphone attribué à :</label>
                <select name="phone_agent_id" id="phone_agent_id" class="form-input">
                    <option value="">Aucun agent</option>
                    <?php foreach ($agents as $agent): ?>
                        <option value="<?= htmlspecialchars($agent['agent_id']) ?>" <?= $agent['agent_id'] === $phone_agent_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($agent['agent_firstname']) . " " . htmlspecialchars($agent['agent_lastname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="phone_building_id" class="form-label">Téléphone situé :</label>
                <select name="phone_building_id" id="phone_building_id" class="form-input">
                    <option value="">Aucun bâtiment</option>
                    <?php foreach ($buildings as $building): ?>
                        <option value="<?= htmlspecialchars($building['building_id']) ?>" <?= $building['building_id'] === $phone_building_id ? 'selected' : '' ?>>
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
        <a href="/index.php?page=phone/index">
            Retour à la liste des téléphones fixes
        </a>
    </p>
</body>
</html>
