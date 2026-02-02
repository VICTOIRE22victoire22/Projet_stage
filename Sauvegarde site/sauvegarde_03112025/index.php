<?php 

    /** Ce fichier reste le point d'entrée principal de l'application. 
    * Il sert de routeur et décide quel controller et quelle méthode appeler 
    * selon la valeur du paramètre '?page' passé dans l'URL.
    */ 

    //Active les erreurs PHP 
    // ini_set('display_errors', 1);
    // ini_set('display_startup_errors', 1);
    // error_reporting(E_ALL);

    //-------------- INCLUSION DES ELEMENTS COMMUNS --------------
    require_once 'authentification.php';                             // Gestion de la session + authentification
    require_once 'includes/navbar.html.php';                          // Barre de navigation.
    // require_once 'includes/pagination.php';                      // Pagination           Odile                                                     

    //-------------- CONNEXION A LA BASE DE DONNEES --------------
    require_once __DIR__ . '/config/db.php';
    
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="/css/style.css"/>
    <link rel="stylesheet" href="/css/index.pages.css"/>

</head>

<body>

<div class='accueil-container'>
 
    <!-- <h1 id="main-title">GESTION DU PARC TELEPHONIQUE</h1> -->

    <?php

        //-------------- ROUTEUR PRINCIPAL --------------

		// Message d'accueil et image par défaut si aucune page n'est spécifiée
    	if(!isset($_GET['page']) || $_GET['page'] === null){
        	echo "<p>Bonjour " . htmlspecialchars($_SESSION['user_firstname']) . " et bienvenue sur l'application de gestion du parc téléphonique.</p>";
			echo "<img src='/includes/wolverine-comic-book-still-image-4049206977.jpg' style='width:90rem; height:40rem; display:block; box-sizing: border-box; margin:auto;' />";
    	}

        // Récupération du paramètre '?page' dans l'URL
        $page = $_GET['page'] ?? null;

        // Si aucun paramètre '?page' n'est défini, on affiche la page d'accueil par défaut.
        if($page === null){
        } else {

        // -----------------------------------------------------------------  // Odile Début
        // PARAMÈTRES COMMUNS (centralisés ici)
        // -----------------------------------------------------------------

        $search = $_GET['search'] ?? '';
        $sort = $_GET['sort'] ?? 'id';             // colonne de tri par défaut
        $order = $_GET['order'] ?? 'asc';
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $page_number = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;

        if ($limit <= 0) $limit = 10;
        if ($page_number <= 0) $page_number = 1;                              // Odile Fin


        //-------------- ROUTAGE VERS LES CONTROLEURS SELON LA PAGE DEMANDÉE --------------
           
        // Découpe du paramètre ?page=controller/method
        list($controller_name, $method) = explode('/', $page) + [null, null];

        if($controller_name === null || $method === null) {
            http_response_code(400);
            echo "Paramètre 'page' invalide.";
            exit;
        }

        // Construction du nom de la classe contrôleur
        $controller_class = str_replace(' ', '', ucwords(str_replace('_', ' ', $controller_name))) . 'Controller';
        $controller_file = __DIR__ . '/controller/' . $controller_class . '.php';
        // $controller_file = __DIR__ . '/controller/' . strtolower(str_replace('_', '', $controller_class)) . '.php';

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
        $type = $_GET['type'] ?? null;  // Utilise au pages equipment index (passe le type d'equipement dynamiquement)

        try {
                
            if($id !== null && $type !== null) {
                // Cas 1 : certaines méthodes demandent $type et $id
                $controller->$method($type, $id);

            } elseif ($type !== null) {

                // Cas 2 : certaines méthodes ne demandent que $type
                $controller->$method($type);

            } elseif ($id !== null) {

                // Cas 3 : certaines méthodes ne demandent que $id
                $controller->$method($id);

            } else {

                // Cas 4 : la méthode ne demande rien
                $controller->$method();
            }
        } catch (ArgumentCountError $e) {
            http_repsonse_code(500);
            echo "<p>Erreur: nombre d'arguments incorrect pour la méthode <b>{$method}</b> du contrôleur <b>{$controller_class}</b>.</p>";
            echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
        }
    }
?>
</div>
</body>
</html>