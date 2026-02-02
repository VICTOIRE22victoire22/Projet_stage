<?php

    // Controller pour la table Phone. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (PhoneLineRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/phone_line.php';      // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';      // Import du fichier nettoyant les données saisies dans les dans les champs de formulaire.
    
    class PhoneLineController
    {
        private PhoneLineRepository $phoneLineRepo;     // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettan la connexion à la BDD
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec conenxion PDO passée en argument
            $this->phoneLineRepo = new PhoneLineRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES LIGNES TELEPHONIQUES (page phone_line_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri et de recherches depuis l'URL ou définition de valeurs par défaut.
            $search = $_GET['search'] ?? '';                // Terme de recherche
            $sort = $_GET['sort'] ?? 'phone_line_number';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';             // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            //-------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_phone_line'], $_POST['phone_line_id'])) {

                $this->phoneLineRepo->deletePhoneLine((int)$_POST['phone_line_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=phone_line/index");
                exit;       // Stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES BATIMENTS AVEC FILTRE, TRI ET PAGINATION --------------

            // Récupère la liste des mobiles avec le tri, la recherche et l'ordre.
            $total_results = $this->phoneLineRepo->countAll($search);
            $phone_lines = $this->phoneLineRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher
            $colonnes = [
                    'phone_line_number' => 'Numéro de ligne',
                    'phone_line_status' => 'Statut',
                    'phone_line_termination_number' => 'Numéro de résiliation',
                    'phone_line_box_return_date' => 'Date de retour de la box',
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
            require __DIR__ . '/../views/phone_line/phone_line_index.php';
        }

        //-------------- FONCTION AFFICHANT LE DETAIL D'UN TELEPHONE (page phone_line_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations de la ligne téléphonique depuis la BDD.
            $phone_line = $this->phoneLineRepo->getById($id);

            // Si aucune ligne téléphonique n'est trouvée, on renvoie une erreur 404.
            if(!$phone_line) {
                http_response_code(404);
                echo "<p>Ligne téléphonique introuvable.</p>";
                exit;
            }

            // Permet l'affichage des numéros sda 
            $sda_numbers = $phone_line['sda_numbers'] ?? [];
            
            // Chargement de la vue correspondante (affichage HTML)
            require __DIR__ . '/../views/phone_line/phone_line_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN MOBILE (page phone_line_form.php). --------------
        public function add() {

            $agents = $this->phoneLineRepo->getAllAgents();
            $buildings = $this->phoneLineRepo->getAllBuildings();

            // Si le formulaire a été soumis 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire
                $data = [
                    'phone_line_number' => valide_donnees($_POST['phone_line_number'] ?? ""),
                    'phone_line_status' => $_POST['phone_line_status'],
                    'phone_line_termination_number' => !empty($_POST['phone_line_termination_number']) ? valide_donnees($_POST['phone_line_termination_number']) : null,
                    'phone_line_box_return_date' => !empty($_POST['phone_line_box_return_date']) ? $_POST['phone_line_box_return_date'] : null,
                    'phone_line_agent_id' => isset($_POST['phone_line_agent_id']) && $_POST['phone_line_agent_id'] !== '' ? (int) $_POST['phone_line_agent_id'] : null,
                    'phone_line_building_id' => isset($_POST['phone_line_building_id']) && $_POST['phone_line_building_id'] !== '' ? (int) $_POST['phone_line_building_id'] : null
                ];

                // Vérifie la validité des données 
                if ($this->validatePhoneLine($data)) {

                    // Ajoute en base de données
                    $this->phoneLineRepo->addPhoneLine($data);

                    // Redirection vers la liste des lignes téléphonique après ajout
                    header("Location: /index.php?page=phone_line/index");
                    exit;
                } else {
                    // Si les données sont erronnées on affiche un message d'erreur
                    echo "Les données sont erronnées ou incomplètes.";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/phone_line/phone_line_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UNE LIGNE TELEPHONIQUE (page phone_line_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère la ligne téléphonique correspondant à l'ID fourni
            $phone_line = $this->phoneLineRepo->getById($id);
            $agents = $this->phoneLineRepo->getAllAgents();
            $buildings = $this->phoneLineRepo->getAllBuildings();

            // Si aucun téléphone n'est trouvé, on arrête le script
            if (!$phone_line) {
                die('Ligne téléphonique introuvable.');
            }

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'phone_line_number' => valide_donnees($_POST['phone_line_number'] ?? ""),
                    'phone_line_status' => $_POST['phone_line_status'],
                    'phone_line_termination_number' => !empty($_POST['phone_line_termination_number']) ? valide_donnees($_POST['phone_line_termination_number']) : null,
                    'phone_line_box_return_date' => !empty($_POST['phone_line_box_return_date']) ? $_POST['phone_line_box_return_date'] : null,
                    'phone_line_agent_id' => isset($_POST['phone_line_agent_id']) && $_POST['phone_line_agent_id'] !== '' ? (int) $_POST['phone_line_agent_id'] : null,
                    'phone_line_building_id' => isset($_POST['phone_line_building_id']) && $_POST['phone_line_building_id'] !== '' ? (int) $_POST['phone_line_building_id'] : null
                ];

                // Vérifie que les données sont valides avant mise à jour
                if ($this->validatePhoneLine($data)) {

                    // Mise à jour
                    $this->phoneLineRepo->updatePhoneLine($id, $data);

                    // Redirection après mise à jour
                    header("Location: /index.php?page=phone_line/index");
                    exit;
                } else {

                    // Message d'erreur si les données sont incorrectes.
                    echo "<p>Les données sont erronées ou incomplètes.</p>";
                }

                // On affiche les valeurs contenues en BDD.
                $phone_line_number = $data['phone_line_number'];
                $phone_line_status = $data['phone_line_status'];
                $phone_line_termination_number = $data['phone_line_termination_number'];
                $phone_line_box_return_date = $data['phone_line_box_return_date']; 
                $phone_line_agent_id = $data['phone_line_agent_id'];
                $phone_line_building_id = $data['phone_line_building_id'];   
            } else {
                // si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $phone_line_number = $phone_line['phone_line_number'];
                $phone_line_status = $phone_line['phone_line_status'];
                $phone_line_termination_number = $phone_line['phone_line_termination_number'];
                $phone_line_box_return_date = $phone_line['phone_line_box_return_date']; 
                $phone_line_agent_id = $phone_line['phone_line_agent_id'];
                $phone_line_building_id = $phone_line['phone_line_building_id'];
            }

            // Tableau définissant les types possible pour les offres: 
            $statues = ['en service', 'résiliée'];

            // Chargement de la vue correpsondante (affichage de la page HTML)
            require __DIR__ . '/../views/phone_line/phone_line_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides.
        private function validatePhoneLine(array $data): bool {

            return !empty($data['phone_line_number']) 
                && !empty($data['phone_line_status']);
        }
    }
?>