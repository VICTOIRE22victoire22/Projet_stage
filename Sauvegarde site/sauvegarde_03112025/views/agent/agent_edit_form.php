<!-- 
    Code HTML permettant d'afficher le formulaire d'édition d'un agent.
    Ici le PHP permet d'afficher dans les inputs les données déjà existantes en base de données.
-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modification d'un agent</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">Modification d'un agent</h1>
    <section class="form-container">
        <form method="POST" action="">
            <div class="form-group">
                <label for="agent_firstname" class="form-label">Prénom :</label>
                <input type="text" class="form-input" id="agent_firstname" name="agent_firstname" 
                       value="<?= htmlspecialchars($firstname) ?>" required>
            </div>

            <div class="form-group">
                <label for="agent_lastname" class="form-label">Nom :</label>
                <input type="text" class="form-input" id="agent_lastname" name="agent_lastname" 
                    value="<?= htmlspecialchars($lastname) ?>" required>
            </div>

            <div class="form-group">
                <label for="agent_service" class="form-label">Service :</label>
                <input type="text" class="form-input" id="agent_service" name="agent_service" 
                    value="<?= htmlspecialchars($service) ?>" required>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Enregistrer les modifications">
            </div>
        </form>
        <!-- permet le retour à la liste -->
        <p class="return_link">
            <a href="/index.php?page=agent/index" class='return_link-form'>
                Retour à la liste des agents
            </a>
        </p>
    </section>
</body>
</html>



