<?php
    // Controller pour la table PABX. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (PabxRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/pabx.php';              // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';        // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

    class PabxController {
        private PabxRepository $pabxRepo;   // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->pabxRepo = new PabxRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES PABX (page  pabx_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri et de recherche depuis l'URL ou définition de valeur par défaut.
            $search = $_GET['search'] ?? '';
            $sort = $_GET['sort'] ?? 'pabx_brand';
            $order = $_GET['order'] ?? 'asc';
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer' :
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_pabx'], $_POST['pabx_id'])) {

                $this->pabxRepo->deletePabx((int)$_POST['pabx_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=pabx/index");
                exit;       // Stop le script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES PABX AVEC FILTRE, TRI ET PAGINATION --------------

            // Récupère la liste des pabx avec le tri, la recherche et l'ordre
            $total_results = $this->pabxRepo->countAll($search);
            $pabxs = $this->pabxRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
            $colonnes = [
                'pabx_brand' => 'Marque',
                'pabx_model' => 'Modèle',
                'pabx_series_number' => 'Numéro de série',
                'building_name' => 'Bâtiment'
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if($order === 'asc') {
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
    

                $triInfos[$colonne] = [
                'arrow' => $arrow,
                'url' => '?' . http_build_query($params)
                ];
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require_once __DIR__ . '/../views/pabx/pabx_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN PABX (page pabx_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations d'un pabx depuis la BDD
            $pabx = $this->pabxRepo->getById($id);

            // Si aucun pabx n'est trouvé, on renvoie une erreur 404.
            if(!$pabx) {
                http_response_code(404);
                echo "<p>PABX introuvable.</p>";
                exit;
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/pabx/pabx_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN PABX (page pabx_form.php). --------------
        public function add() {

            $buildings = $this->pabxRepo->getAllBuildings();

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Vérifie et récupère les données du formulaire.
                $data = [
                    'pabx_brand' => valide_donnees($_POST['pabx_brand'] ?? ''),
                    'pabx_model' => valide_donnees($_POST['pabx_model'] ?? ''),
                    'pabx_series_number' => valide_donnees($_POST['pabx_series_number'] ?? ''),
                    'pabx_building_id' => isset($_POST['pabx_building_id']) && $_POST['pabx_building_id'] !== '' ? (int) $_POST['pabx_building_id'] : null 
                ];

                if ($this->validatePabx($data)) {

                    // Ajout en base 
                    $this->pabxRepo->addPabx($data);

                    // Préserver les paramètres de la liste
                    $params = [
                        'page' => 'pabx/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'pabx_brand',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ];

                    header("Location: /index.php?" . http_build_query($params));
                    exit;
                } else {
                    // Si les données sont incorrectes, on affiche un message d'erreur
                    echo "<p>Les données sont erronnées ou incomplètes.</p>";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/pabx/pabx_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN PABX (page pabx_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère le pabx correspondant à l'ID fourni
            $pabx = $this->pabxRepo->getById($id);

            $buildings = $this->pabxRepo->getAllBuildings();

            // Si aucun pabx n'est trouvé, on arrête le script
            if(!$pabx) {
                echo "<p>PABX introuvable.</p>";
                exit;
            }

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Vérifie et récupère les nouvelles valeurs saisies.
                $data = [
                    'pabx_brand' => valide_donnees($_POST['pabx_brand'] ?? ''),
                    'pabx_model' => valide_donnees($_POST['pabx_model'] ?? ''),
                    'pabx_series_number' => valide_donnees($_POST['pabx_series_number'] ?? ''),
                    'pabx_building_id' => isset($_POST['pabx_building_id']) && $_POST['pabx_building_id'] !== '' ? (int) $_POST['pabx_building_id'] : null 
                ];

                // Vérifie que les données sont valides avant mise à jour
                if ($this->validatePabx($data)) {

                    // Mise à jour
                    $this->pabxRepo->updatePabx($id, $data);

                    // Préservation des paramètres de la liste
                    $params = [
                        'page' => 'pabx/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'pabx_brand',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ];

                    header("Location: /index.php?" . http_build_query($params));
                    exit;
                } else {
                    echo "<p>Les données sont erronnées ou incomplètes.</p>";
                }

                // On réaffiche les valeurs contenues en BDD.
                $pabx_brand = $data['pabx_brand'];
                $pabx_model = $data['pabx_model'];
                $pabx_series_number = $data['pabx_series_number'];
                $pabx_building_id = $data['pabx_building_id'];

            } else {

                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $pabx_brand = $pabx['pabx_brand'];
                $pabx_model = $pabx['pabx_model'];
                $pabx_series_number = $pabx['pabx_series_number'];
                $pabx_building_id = $pabx['pabx_building_id'];
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/pabx/pabx_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        private function validatePabx(array $data): bool {

            return !empty($data['pabx_brand'])
                && !empty($data['pabx_model'])
                && !empty($data['pabx_series_number']);
        } 
    }