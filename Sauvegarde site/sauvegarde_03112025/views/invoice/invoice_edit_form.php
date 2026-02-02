<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une facture</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier une facture</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="invoice_number" class="form-label">Numéro de facture :</label>
                <input type="text" class="form-input" id="invoice_number" name="invoice_number" value="<?= htmlspecialchars($number) ?>" required>
            </div>

            <div class="form-group">
                <label for="invoice_date" class="form-label">Date de la facture :</label>
                <input type="date" class="form-input" id="invoice_date" name="invoice_date" value="<?= htmlspecialchars($date) ?>" required>
            </div>

            <div class="form-group">
                <label for="invoice_amount" class="form-label">Montant de la facture :</label>
                <input type="number" class="form-input" min="0" step="0.01" id="invoice_amount" name="invoice_amount" value="<?= htmlspecialchars($amount) ?>" required>
            </div>

            <div class="form-group">
                <label for="invoice_account_number" class="form-label">Numéro de compte :</label>
                <input type="text" class="form-input" id="invoice_account_number" name="invoice_account_number" value="<?= htmlspecialchars($account_number) ?>" required>
            </div>

            <div class="form-group">
                <label for="invoice_sub_account_number" class="form-label">Numéro de sous-compte :</label>
                <input type="text" class="form-input" id="invoice_sub_account_number" name="invoice_sub_account_number" value="<?= htmlspecialchars($sub_account_number) ?>">
            </div>

            <div class="form-group">
                <label for="invoice_status" class="form-label">Statut de la facture :</label>
                <select name="invoice_status" id="invoice_status" class="form-input" required>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= htmlspecialchars($s) ?>" <?= $status === $s ? 'selected' : '' ?>>
                            <?= htmlspecialchars(ucfirst($s)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="invoice_provider_id" class="form-label">Opérateur :</label>
                <select name="invoice_provider_id" id="invoice_provider_id" class="form-input" required>
                    <?php foreach ($providers as $provider): ?>
                        <option value="<?= htmlspecialchars($provider['provider_id']) ?>" <?= $provider['provider_id'] == $provider_id ? 'selected' : '' ?>>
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
        <a href="/index.php?page=invoice/index">
            Retour à la liste des factures
        </a>
    </p>
</body>
</html>
