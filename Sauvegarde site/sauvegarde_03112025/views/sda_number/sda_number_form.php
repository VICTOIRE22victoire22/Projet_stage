<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'un nouveau numéro SDA</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1>Ajout d'un nouveau numéro SDA</h1>

    <section class="form-container">
        <form method="POST" action="">
            <div class='form-label'>
                <label for="sda_number">Numéro SDA :</label><br>
            </div>
            <input type="text" class="form-input" id="sda_number" name="sda_number" required><br><br>

            <div class='form-label'>
                <label for="sda_phone_line_id">Ligne téléphonique associée :</label><br>
            </div>
            <select name="sda_phone_line_id" class="form-select" id="sda_phone_line_id">
                <?php foreach ($phone_lines as $phone_line): ?>
                    <option value="<?= htmlspecialchars($phone_line['phone_line_id']) ?>"
                        <?= $phone_line['phone_line_id'] == $selected_phone_line_id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($phone_line['phone_line_number']) ?>
                    </option>
                <?php endforeach; ?>
            </select><br><br>
            <input type="submit" class="form-submit-btn" value="Envoyer">
        </form>
    </section>

    <!-- permet le retour à la page de détail si on souhaite annuler l'action -->
    <p>
        <a href="/index.php?page=phone_line/detail&id=<?= htmlspecialchars($selected_phone_line_id) ?>">
            Retour à la page de détail
        </a>
    </p>
</body>
</html>
