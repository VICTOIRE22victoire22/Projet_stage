<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une offre</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier une offre</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="offer_name" class="form-label">Nom de l'offre :</label>
                <input type="text" class="form-input" id="offer_name" name="offer_name" value="<?= htmlspecialchars($offer_name) ?>" required>
            </div>

            <div class="form-group">
                <label for="offer_price" class="form-label">Montant de l'offre :</label>
                <input type="number" class="form-input" min="0" step="0.01" id="offer_price" name="offer_price" value="<?= htmlspecialchars($offer_price) ?>" required>
            </div>

            <div class="form-group">
                <label for="offer_date" class="form-label">Date de l'offre :</label>
                <input type="date" class="form-input" id="offer_date" name="offer_date" value="<?= htmlspecialchars($offer_date) ?>" required>
            </div>

            <div class="form-group">
                <label for="offer_context" class="form-label">Contexte de l'offre :</label>
                <select name="offer_context" id="offer_context" class="form-input" required>
                    <option value="" disabled selected hidden>Sélectionner un contexte de marché</option>
                    <?php foreach ($offer_contexts as $context): ?>
                        <option value="<?= htmlspecialchars($context) ?>" <?= $offer_context === $context ? 'selected' : '' ?>>
                            <?= ucfirst($context) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="offer_type" class="form-label">Type d'offre :</label>
                <select name="offer_type" id="offer_type" class="form-input" required>
                    <option value="" disabled selected hidden>Sélectionner un type d'offre</option>
                    <?php foreach ($offer_types as $type): ?>
                        <option value="<?= htmlspecialchars($type) ?>" <?= $offer_type === $type ? 'selected' : '' ?>>
                            <?= ucfirst($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="offer_phone_line_id" class="form-label">Ligne téléphonique :</label>
                <select name="offer_phone_line_id" id="offer_phone_line_id" class="form-input" required>
                    <option value="" disabled hidden>Sélectionner une ligne téléphonique</option>
                    <?php foreach ($phone_lines as $phone_line): ?>
                        <option value="<?= htmlspecialchars($phone_line['phone_line_id']) ?>" <?= $phone_line['phone_line_id'] === $offer_phone_line_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($phone_line['phone_line_number']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="offer_provider_id" class="form-label">Opérateur :</label>
                <select name="offer_provider_id" id="offer_provider_id" class="form-input" required>
                    <option value="" disabled hidden>Sélectionner un opérateur</option>
                    <?php foreach ($providers as $provider): ?>
                        <option value="<?= htmlspecialchars($provider['provider_id']) ?>" <?= $provider['provider_id'] === $offer_provider_id ? 'selected' : '' ?>>
                            <?= htmlspecialchars($provider['provider_name']) ?>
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
        <a href="/index.php?page=offer/index">
            Retour à la liste des offres
        </a>
    </p>
</body>
</html>
