<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un utilisateur</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modifier un utilisateur</h1>

    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="user_firstname" class="form-label">Prénom :</label>
                <input type="text" class="form-input" id="user_firstname" name="user_firstname" value="<?= htmlspecialchars($firstname) ?>" required>
            </div>

            <div class="form-group">
                <label for="user_lastname" class="form-label">Nom :</label>
                <input type="text" class="form-input" id="user_lastname" name="user_lastname" value="<?= htmlspecialchars($lastname) ?>" required>
            </div>

            <div class="form-group">
                <label for="user_email" class="form-label">Email :</label>
                <input type="email" class="form-input" id="user_email" name="user_email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="form-group">
                <label for="user_login" class="form-label">Login :</label>
                <input type="text" class="form-input" id="user_login" name="user_login" value="<?= htmlspecialchars($login) ?>" required>
            </div>

            <div class="form-group">
                <label for="user_password" class="form-label">Mot de passe :</label>
                <input type="password" class="form-input" id="user_password" name="user_password">
            </div>

            <div class="form-group">
                <label for="user_role" class="form-label">Rôle de l'utilisateur :</label>
                <select name="user_role" class="form-input" id="user_role" required>
                    <?php foreach ($user_roles as $user_role): ?>
                        <option value="<?= htmlspecialchars($user_role) ?>" <?= $role === $user_role ? 'selected' : '' ?>>
                            <?= htmlspecialchars($user_role) ?>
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
        <a href="/index.php?page=users/index">
            Retour à la liste des utilisateurs
        </a>
    </p>
</body>
</html>
