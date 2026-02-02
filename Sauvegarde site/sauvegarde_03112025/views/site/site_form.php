<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout d'un nouveau site</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/form.css"/>
</head>
<body>
    
    <!-- <h1 class="form-title">Ajout d'un nouveau site</h1> -->
    <h1 class="form-title">
    Ajout d’un nouveau site
    <span class="animated-icon">
        <!-- Icône de localisation animée -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="60" height="60">
          <!-- Ombre au sol -->
          <circle cx="32" cy="60" r="4" fill="#555">
            <animate attributeName="r" values="3;5;3" dur="1.2s" repeatCount="indefinite" />
          </circle>

          <!-- Marqueur principal -->
          <path fill="#00aaff" stroke="#fff" stroke-width="2"
                d="M32 4C22 4 14 12 14 22c0 11.5 16 32 18 34 2-2 18-22.5 18-34C50 12 42 4 32 4z">
            <animateTransform attributeName="transform" type="translate" values="0,0;0,-3;0,0"
                              dur="1.2s" repeatCount="indefinite"/>
          </path>

          <!-- Cercle intérieur -->
          <circle cx="32" cy="22" r="6" fill="#fff">
            <animate attributeName="r" values="6;8;6" dur="1.2s" repeatCount="indefinite" />
          </circle>
        </svg>
    </span>
</h1>


    <section class="form-container">
        <form method="POST" action="">

            <div class="form-group">
                <label for="site_name" class="form-label">Nom du site :</label>
                <input type="text" class="form-input" id="site_name" name="site_name" required>
            </div>

            <div class="form-actions">
                <input type="submit" class="form-submit-btn" value="Envoyer">
            </div>
        </form>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=site/index">
            Retour à la liste des sites
        </a>
    </p>
</body>
</html>

