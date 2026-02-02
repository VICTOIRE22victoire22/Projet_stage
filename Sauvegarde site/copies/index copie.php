<?php 

    /** Ce fichier reste le point d'entrée principal de l'application. 
    * Il sert de routeur et décide quel controller et quelle méthode appeler 
    * selon la valeur du paramètre '?page' passé dans l'URL.
    */ 

    //Active les erreurs PHP 
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    //-------------- INCLUSION DES ELEMENTS COMMUNS --------------
    require_once 'includes/navbar.html.php';                          // Barre de navigation.
    require_once 'authentification.php';                             // Gestion de la session + authentification
    // require_once 'includes/pagination.php';                          // Pagination           Odile                                                     

    //-------------- CONNEXION A LA BASE DE DONNEES --------------
    require_once __DIR__ . '/config/db.php';
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="css/style.css"/>
</head>

<body>

<div class='accueil-container'>
    <h1>GESTION DU PARC TELEPHONIQUE</h1>

    <?php
        //-------------- ROUTEUR PRINCIPAL --------------

        // Récupération du paramètre '?page' dans l'URL
        $page = $_GET['page'] ?? null;

        // Si aucun paramètre '?page' n'est défini, on affiche la page d'accueil par défaut.
        if($page === null){
            echo "<p>Bonjour " . htmlspecialchars($_SESSION['user_firstname']) . " et bienvenue sur l'application de gestion du parc téléphonique. </p>";
        } else {

            //-------------- ROUTAGE VERS LES CONTROLEURS SELON LA PAGE DEMANDÉE --------------
           
            // Découpe du paramètre ?page=controller/method
            list($controller_name, $method) = explode('/', $page) + [null, null];

            if($controller_name === null || $method === null) {
                http_response_code(400);
                echo "Paramètre 'page' invalide.";
                exit;
            }

            // Construction du nom de la classe contrôleur
            $controller_class = ucfirst($controller_name) . 'Controller';
            $controller_file = __DIR__ . '/controller/' . strtolower($controller_class) . '.php';

            // Vérification de l'existance du fichier
            if(!file_exists($controller_file)) {
                http_response_code(404);
                echo "Contrôleur '$controller_class' introuvable.";
                exit;
            }

            // Inclusion du controller
            require_once $controller_file;

            // Vérifie que la classe existe
            if(!class_exists($controller_class)) {
                http_response_code(500);
                echo "Classe '$controller_class' non définie.";
                exit;
            }

            // Instanciation du controller 
            $controller = new $controller_class($pdo);

            // Vérifie que la méthode existe
            if(!method_exists($controller, $method)) {
                http_response_code(404);
                echo "Méthode '$method' introuvable dans $controller_class. <br>";
                echo "Méthodes disponibles : " . implode(', ', get_class_methods($controller));
                exit;
            }

            // Récupération d'un eventuel ID 
            $id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : null;

            // Appel dynamique de la méthode
            if($id !== null) {
                $controller->$method($id);
            } else {
                $controller->$method();
            }
    }
?>
</div>
</body>
</html>