<?php 

    // Vérifie que l'utilisateur est bien connecté et qu'une session existe.

    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    // ------- MISE EN PLACE DECONNEXION INNACTIVITE -------

    // Durée d'inactivité maximale en secondes, ici 5 minutes.
    $timeout_duration = 300;

    // Vérifie si la variable de temps existe, sinon cela la créer
    if(isset($_SESSION['LAST_ACTIVITY']) &&
    (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
        // La session est expirée: on la détruit et on redirige
        session_unset();
        session_destroy();
        header("Location: login.php?timeout=1");
        exit;
    }

    $_SESSION['LAST_ACTIVITY'] = time(); // Met à jour le timestamp de la dernière activité.

    if (!isset($_SESSION['user_login'])) {
        $_SESSION['message'] = 'Veuillez vous connecter !';
        header("Location: login.php");
        exit();
    }
?>