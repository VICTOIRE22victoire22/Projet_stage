<?php

    // Controller pour la table Building. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (BuildingRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/building.php';       //Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';     //Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

    class BuildingController 
    {
        private BuildingRepository $buildingRepo;       // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->buildingRepo = new BuildingRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES BATIMENTS (page building_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri et de recherche depuis l'URL ou définition de valeur par défaut.
            $search = $_GET['search'] ?? '';                // Terme de recherche
            $sort = $_GET['sort'] ?? 'building_name';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';             // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_building'], $_POST['building_id'])) {

                $this->buildingRepo->deleteBuilding((int)$_POST['building_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=building/index");
                exit;       // Stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES BATIMENTS AVEC FILTRE, TRI ET PAGINATION --------------

            // Récupère la liste des bâtiments avec le tri, la recherche et l'ordre.
            $total_results = $this->buildingRepo->countAll($search);
            $buildings = $this->buildingRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
            $colonnes = [
                'building_name' => 'Nom du bâtiment',
                'building_address' => 'Adresse',
                'building_erp_category' => 'Catégorie ERP',
                'site_name' => 'Site associé'
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if ($order === 'asc') {
                        $arrow = ' ▲';      // flèche vers le haut = tri asc
                        $newOrder = 'desc';
                    } else {
                        $arrow = ' ▼';      // flèche vers le bas = tri desc
                        $newOrder = 'asc';
                    }
                }

                // Construction de l'URL avec paramètres de tri mis à jour
                $params = $_GET;
                $params['sort'] = $colonne;
                $params['order'] = $newOrder;
                // $url = '?' . http_build_query($params);

                // $triInfos[$colonne] = [
                //     'arrow' => $arrow,
                //     'url' => $url
                // ];

                // AJOUT ODILE DEBUT //

                $triInfos[$colonne] = [
                'arrow' => $arrow,
                'url' => '?' . http_build_query($params)
                ];
            }
                // AJOUT ODILE FIN //

            // Chargement de la vue correpsondante (affichage de la page HTML)
            require __DIR__ . '/../views/building/building_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN BATIMENT (page building_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations d'un bâtiment depuis la BDD.
            $building = $this->buildingRepo->getById($id);

            // Si aucun bâtiment n'est trouvé, on renvoie une erreur 404.
            if (!$building) {
                http_response_code(404);
                echo "<p>Bâtiment introuvable.</p>";
                exit;
            }  

            // Chargement de la vue correpsondante (affichage de la page HTML)
            require __DIR__ . '/../views/building/building_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN BATIMENT (page building_form.php). --------------
        public function add() {

            $sites = $this->buildingRepo->getAllSites();

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire.
                $data = [
                    'building_name' => valide_donnees($_POST['building_name'] ?? ""),
                    'building_address' => valide_donnees($_POST['building_address'] ?? ""),
                    'building_erp_category' => valide_donnees($_POST['building_erp_category'] ?? ""),
                    'building_site_id' => isset($_POST['building_site_id']) && $_POST['building_site_id'] !== '' ? (int) $_POST['building_site_id'] : null
                ];

                // // Vérifie la validité des données
                // if($this->validateBuilding($data)) {
                //     // Ajoute le bâtiment en base de données
                //     $this->buildingRepo->addBuilding($data);

                //     // Redirection vers la liste des bâtiments après ajout.
                //     header("Location: /index.php?page=building/index");
                //     exit;

// AJOUT ODILE DEBUT //

if($this->validateBuilding($data)) {
    // Ajout en base
    $this->buildingRepo->addBuilding($data);

    // Préserver les paramètres de la liste
    $params = [
        'page' => 'building/index',
        'limit' => $_GET['limit'] ?? 10,
        'search' => $_GET['search'] ?? '',
        'sort' => $_GET['sort'] ?? 'building_name',
        'order' => $_GET['order'] ?? 'asc',
        'page_number' => $_GET['page_number'] ?? 1,
    ];

    header("Location: /index.php?" . http_build_query($params));
    exit;

                } else {
                    // Si les données sont incorrectes, on prépare un message d'erreur à afficher dans la vue.
                    echo "Les données sont erronées ou incomplètes.";
                }  
            } 

            // Chargement de la vue correpondante (affichage de la page HTML)
            require __DIR__ . '/../views/building/building_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN BATIMENT (page building_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère le bâtiment correspondant à l'ID fourni.
            $building = $this->buildingRepo->getById($id);
            $sites = $this->buildingRepo->getAllSites();

            // si aucun bâtiment n'est trouvé, on arrête le script
            if (!$building) {
                die("Bâtiment introuvable.");
            }

            // Si le formulaire est soumis 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'building_name' => valide_donnees($_POST['building_name'] ?? ""),
                    'building_address' => valide_donnees($_POST['building_address'] ?? ""),
                    'building_erp_category' => valide_donnees($_POST['building_erp_category'] ?? ""),
                    'building_site_id' => isset($_POST['building_site_id']) && $_POST['building_site_id'] !== '' ? (int) $_POST['building_site_id'] : null
                ];

                // Vérifie que les données sont valides avant mise à jour 
                if ($this->validateBuilding($data)) {

                    // Mise à jour 
                    $this->buildingRepo->updateBuilding($id, $data);

// AJOUT ODILE DEBUT //

                    // Préserver les paramètres de la liste

                $params = [
                    'page' => 'agent/index',
                    'limit' => $_GET['limit'] ?? 10,
                    'search' => $_GET['search'] ?? '',
                    'sort' => $_GET['sort'] ?? 'agent_firstname',
                    'order' => $_GET['order'] ?? 'asc',
                    'page_number' => $_GET['page_number'] ?? 1,
                ]; 
                
                 header("Location: /index.php?" . http_build_query($params));
                exit;
            } else {
                echo "<p>Les données sont erronées ou incomplètes.</p>";
            }

// AJOUT ODILE FIN //  

                //     // Redirection vers la liste après modification
                //     header("Location: /index.php?page=building/index");
                //     exit;
                // } else {

                //     // Message d'erreur si les données sont incorrectes.
                //     echo "Les données sont erronées ou incomplètes.";
                // }

                // On réaffiche les valeurs contenues en BDD.
                $name = $data['building_name'];
                $address = $data['building_address'];
                $erp_category = $data['building_erp_category'];
                $site_id = $data['building_site_id'];

            } else {
                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $name = $building['building_name'];
                $address = $building['building_address'];
                $erp_category = $building['building_erp_category'];
                $site_id = $building['building_site_id'];
            }

            // Chargement de la vue correspondante (affichage de la page HTML).
            require __DIR__ . '/../views/building/building_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides.
        private function validateBuilding(array $data): bool {

            return !empty($data['building_name'])                   // Le nom du bâtiment ne doit pas être vide
                   && !empty($data['building_address'])             // L'adresse du bâtiment ne doit pas être vide
                   && !empty($data['building_erp_category']);       // La catégorie ERP du bâtiment ne doit pas être vide
        }    
    }
?>