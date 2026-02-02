<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un téléphone mobile</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier un téléphone mobile</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="mobile_brand" class="form-label">Marque du téléphone mobile :</label>
                <input type="text" class="form-input" id="mobile_brand" name="mobile_brand" value="<?= htmlspecialchars($mobile_brand) ?>" required>
            </div>

            <div class="form-group">
                <label for="mobile_model" class="form-label">Modèle du téléphone mobile :</label>
                <input type="text" class="form-input" id="mobile_model" name="mobile_model" value="<?= htmlspecialchars($mobile_model) ?>" required>
            </div>

            <div class="form-group">
                <label for="mobile_imei" class="form-label">IMEI du téléphone mobile :</label>
                <input type="text" class="form-input" id="mobile_imei" name="mobile_imei" value="<?= htmlspecialchars($mobile_imei) ?>" required>
            </div>

            <div class="form-group">
                <label for="mobile_purchase_date" class="form-label">Date d'achat :</label>
                <input type="date" class="form-input" id="mobile_purchase_date" name="mobile_purchase_date" value="<?= htmlspecialchars($mobile_purchase_date) ?>" required>
            </div>

            <div class="form-group">
                <label for="mobile_exit_date" class="form-label">Date de sortie du parc :</label>
                <input type="date" class="form-input" id="mobile_exit_date" name="mobile_exit_date" value="<?= htmlspecialchars($mobile_exit_date) ?>">
            </div>

            <div class="form-group">
                <label class="form-label">Téléphone mobile reconditionné :</label>
                <label>
                    <input type="radio" class="form-input" name="mobile_reconditioned" value="1" <?= $mobile_reconditioned == 1 ? 'checked' : '' ?> required> Oui
                </label>
                <label>
                    <input type="radio" class="form-input" name="mobile_reconditioned" value="0" <?= $mobile_reconditioned == 0 ? 'checked' : '' ?> required> Non
                </label>
            </div>

            <div class="form-group">
                <label for="mobile_status" class="form-label">Statut du téléphone mobile :</label>
                <select name="mobile_status" id="mobile_status" class="form-input" required>
                    <?php foreach ($statuses as $status): ?>
                        <option value="<?= htmlspecialchars($status) ?>" <?= $mobile_status === $status ? 'selected' : '' ?>>
                            <?= ucfirst($status) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="mobile_phone_line_id" class="form-label">Ligne téléphonique liée :</label>
                <select name="mobile_phone_line_id" id="mobile_phone_line_id" class="form-input">
                    <option value="" disabled selected hidden>Sélectionner une ligne téléphonique</option>
                    <?php foreach ($phone_lines as $phone_line): ?>
                        <option value="<?= htmlspecialchars($phone_line['phone_line_id']) ?>" <?= $phone_line['phone_line_id'] == $mobile_phone_line_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($phone_line['phone_line_number']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="mobile_agent_id" class="form-label">Téléphone mobile attribué à :</label>
                <select name="mobile_agent_id" id="mobile_agent_id" class="form-input">
                    <option value="" disabled selected hidden>Sélectionner un agent</option>
                    <option value="">Aucun agent</option>
                    <?php foreach ($agents as $agent): ?>
                        <option value="<?= htmlspecialchars($agent['agent_id']) ?>" <?= $agent['agent_id'] == $mobile_agent_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($agent['agent_firstname']) . " " . htmlspecialchars($agent['agent_lastname']) ?>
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
        <a href="/index.php?page=mobile/index">
            Retour à la liste des téléphones mobiles
        </a>
    </p>
</body>
</html>
