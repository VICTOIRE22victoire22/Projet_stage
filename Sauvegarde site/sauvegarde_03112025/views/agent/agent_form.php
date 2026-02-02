<!-- 
    Code HTML permettant d'afficher le formulaire d'ajout d'un agent.
    Ici aucun code PHP n'est nécessaire car aucun affichage de données n'est effectué.
-->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'un nouvel agent</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    <h1 class="form-title">
        Ajout d’un nouvel agent
        <span class="animated-icon">
            <svg viewBox="0 0 64 64" width="60" height="60" style="display: block;">
                <!-- Ombre -->
                <ellipse cx="32" cy="60" rx="8" ry="4" fill="#555">
                    <animate attributeName="rx" values="7;9;7" dur="1.2s" repeatCount="indefinite" />
                </ellipse>
                <!-- Tête -->
                <circle cx="32" cy="24" r="12" fill="#00aaff" stroke="#fff" stroke-width="2">
                    <animateTransform attributeName="transform" type="rotate" values="-5 32 24;5 32 24;-5 32 24" dur="1.5s" repeatCount="indefinite" />
                </circle>
                <!-- Chapeau / badge animé -->
                <rect x="24" y="12" width="16" height="4" fill="#ff9900">
                    <animateTransform attributeName="transform" type="translate" values="0,0;0,-2;0,0" dur="1.5s" repeatCount="indefinite"/>
                </rect>
                <!-- Corps -->
                <path d="M32 36 C25 36, 20 52, 32 52 C44 52, 39 36, 32 36 Z" fill="#00aaff" stroke="#fff" stroke-width="2">
                    <animateTransform attributeName="transform" type="translate" values="0,0;0,-2;0,0" dur="1.2s" repeatCount="indefinite" />
                </path>
                <!-- Yeux -->
                <circle cx="28" cy="22" r="1.5" fill="#fff"/>
                <circle cx="36" cy="22" r="1.5" fill="#fff"/>
                <!-- Sourire -->
                <path d="M28 28 Q32 32 36 28" stroke="#fff" stroke-width="2" fill="transparent">
                    <animate attributeName="d" values="M28 28 Q32 32 36 28; M28 28 Q32 30 36 28; M28 28 Q32 32 36 28" dur="1.2s" repeatCount="indefinite" />
                </path>
            </svg>
        </span>
    </h1>
 
    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="agent_firstname" class="form-label">Prénom :</label>
                <input type="text" class="form-input" id="agent_firstname" name="agent_firstname" required>
            </div>

            <div class="form-group">
                <label for="agent_lastname" class="form-label">Nom :</label>
                <input type="text" class="form-input" id="agent_lastname" name="agent_lastname" required>
            </div>

            <div class="form-group">
                <label for="agent_service" class="form-label">Service :</label>
                <input type="text" class="form-input" id="agent_service" name="agent_service" required>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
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

