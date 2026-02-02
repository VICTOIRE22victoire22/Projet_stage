<?php

    // Controller pour la table Phone. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (PhoneRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/phone.php';         // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';     // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.

    class PhoneController
    {
        private PhoneRepository $phoneRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).
        
        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec connexion PDO passée en argument
            $this->phoneRepo = new PhoneRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES TELEPHONES (page phone_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri et de recherches depuis l'URL ou définition de valeurs par défaut.
            $search = $_GET['search'] ?? '';                // Terme de recherche
            $sort = $_GET['sort'] ?? 'phone_brand';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';             // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_phone'], $_POST['phone_id'])) {

                $this->phoneRepo->deletePhone((int)$_POST['phone_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=phone/index");
                exit;       // Stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES BATIMENTS AVEC FILTRE, TRI ET PAGINATION --------------

            // Récupère la liste des mobiles avec le tri, la recherche et l'ordre.
            $total_results = $this->phoneRepo->countAll($search);
            $phones = $this->phoneRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher
            $colonnes = [
                    'phone_brand' => 'Marque',
                    'phone_model' => 'Modèle',
                    'phone_status' => 'Statut',
                    'phone_line_number' => 'Ligne téléphonique',
                    'agent_fullname' => 'Agent',
                    'building_name' => 'Bâtiment'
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
                $url = '?' . http_build_query($params);

                $triInfos[$colonne] = [
                    'arrow' => $arrow,
                    'url' => $url
                ];
            }

            // chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/phone/phone_index.php';
        }
        
        // -------------- FONCTION AFFICHANT LE DETAIL D'UN TELEPHONE (page phone_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations d'un phone depuis la BDD.
            $phone = $this->phoneRepo->getById($id);

            // Si aucun mobile n'est trouvé, on renvoie une erreur 404.
            if (!$phone) {
                http_response_code(404);
                echo "<p>Téléphone introuvable.</p>";
                exit;
            }

            // Chargement de la vue correspondante (affichage html)
            require __DIR__ . '/../views/phone/phone_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN TELEPHONE (page phone_form.php). --------------
        public function add() {

            $phone_lines = $this->phoneRepo->getAllPhoneLines();
            $agents = $this->phoneRepo->getAllAgents();
            $buildings = $this->phoneRepo->getAllBuildings();

            // Si le formulaire a été soumis
            if($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire
                $data = [
                    'phone_brand' => valide_donnees($_POST['phone_brand'] ?? ""),
                    'phone_model' => valide_donnees($_POST['phone_model'] ?? ""),
                    'phone_status' => $_POST['phone_status'] ?? "",
                    'phone_line_id' => isset($_POST['phone_line_id']) && $_POST['phone_line_id'] !== '' ? (int) $_POST['phone_line_id'] : null,
                    'phone_agent_id' => isset($_POST['phone_agent_id']) && $_POST['phone_agent_id'] !== '' ? (int) $_POST['phone_agent_id'] : null,
                    'phone_building_id' => isset($_POST['phone_building_id']) && $_POST['phone_building_id'] !== '' ? (int) $_POST['phone_building_id'] : null
                ];

                // Vérifie la validité des données
                if ($this->validatePhone($data)) {

                    // Ajoute en base de données
                    $this->phoneRepo->addPhone($data);

                    // Redirection vers la liste des téléphones après ajout
                    header("Location: /index.php?page=phone/index");
                    exit;
                } else {
                    // Si les données sont erronnées on affiche un message d'erreur
                    echo "Les données sont erronnées ou incomplètes."; 
                }
            }

            // Chargement de la vue correpsondante (affichage de la page HTML)
            require __DIR__ . '/../views/phone/phone_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN TELEPHONE (page phone_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère le téléphone correpsondant à l'id fourni
            $phone = $this->phoneRepo->getById($id);
            $phone_lines = $this->phoneRepo->getAllPhoneLines();
            $agents = $this->phoneRepo->getAllAgents();
            $buildings = $this->phoneRepo->getAllBuildings();

            // Si aucun téléphone n'est trouvé, on arrête le script
            if (!$phone) {
                die('Téléphone introuvable.');
            }

            // Si le formulaire est soumis 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'phone_brand' => valide_donnees($_POST['phone_brand'] ?? ""),
                    'phone_model' => valide_donnees($_POST['phone_model'] ?? ""),
                    'phone_status' => $_POST['phone_status'] ?? "",
                    'phone_line_id' => isset($_POST['phone_line_id']) && $_POST['phone_line_id'] !== '' ? (int) $_POST['phone_line_id'] : null,
                    'phone_agent_id' => isset($_POST['phone_agent_id']) && $_POST['phone_agent_id'] !== '' ? (int) $_POST['phone_agent_id'] : null,
                    'phone_building_id' => isset($_POST['phone_building_id']) && $_POST['phone_building_id'] !== '' ? (int) $_POST['phone_building_id'] : null
                ];

                // Vérifie que les données sont valides avant mise à jour 
                if ($this->validatePhone($data)) {

                    // Mise à jour 
                    $this->phoneRepo->updatePhone($id, $data);

                    // Redirection après mise à jour
                    header("Location: /index.php?page=phone/index");
                    exit;
                } else {

                    // Message d'erreur si le données sont incorrectes.
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }

                // On affiche les valeurs contenues en BDD.
                $phone_brand = $data['phone_brand'];
                $phone_model = $data['phone_model'];
                $phone_status = $data['phone_status'];
                $phone_line_id = $data['phone_line_id'];
                $phone_agent_id = $data['phone_agent_id'];
                $phone_building_id = $data['phone_building_id'];
            } else {
                // si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $phone_brand = $phone['phone_brand'];
                $phone_model = $phone['phone_model'];
                $phone_status = $phone['phone_status'];
                $phone_line_id = $phone['phone_line_id'];
                $phone_agent_id = $phone['phone_agent_id'];
                $phone_building_id = $phone['phone_building_id'];
            }

            $statuses = ['en service', 'cassé', 'en stock'];

            // Chargement de la vue correspodante (affichage de la page HTML)
            require __DIR__ . '/../views/phone/phone_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides.
        private function validatePhone(array $data): bool {

            return !empty($data['phone_brand'])
                   && !empty($data['phone_model']);
        }
    }
?>
