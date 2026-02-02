<?php

    // Controller pour la table Provider. Sert d'intermédiaire entre la couche vue (html) et le couche "modèle" (ProviderRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/provider.php';        // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';      // Import du fichier nettoyant les données saisies dans les champs de formulaire.
    
    class ProviderController
    {
        private ProviderRepository $providerRepo;       // Déclaration d'une propriété privée contenant l'instanciation du repository (accès aux données).
        
        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciaton du repository avec la connexion PDO passée en argument.
            $this->providerRepo = new ProviderRepository($pdo);
        }

        // -------------- FONCTION AFFICHANT LA LISTE DE TOUS LES OPERATEURS (page provider_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri, de recherche, pagination depuis l'URL.

            $search = $_GET['search'] ?? '';                  // Terme de recherche
            $sort = $_GET['sort'] ?? 'provider_name';        // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';               // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            // -------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur 'supprimer':
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_provider'], $_POST['provider_id'])) {

                $this->providerRepo->deleteProvider((int)$_POST['provider_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire.
                header("Location: /index.php?page=provider/index");
                exit;       // Stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES OPERATEURS AVEC FILTRE, TRI ET PAGINATION --------------
            $total_results = $this->providerRepo->countAll($search);
            $providers = $this->providerRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue.
             $colonnes = [
                'provider_name' => "Nom de l'opérateur"
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if($order === 'asc') {
                        $arrow = ' ▲';          // flèche vers le haut = tri asc
                        $newOrder = 'desc'; 
                    } else {
                        $arrow = ' ▼';         // flèche vers le bas = tri desc
                        $newOrder = 'asc';
                    }
                }

                // Construction de l'URL avec paramètres de tri mis à jour
                $params = $_GET;
                $params['sort'] = $colonne;
                $params['order'] = $newOrder;
            //     $url = '?' . http_build_query($params);

            //     $triInfos[$colonne] = [
            //         'arrow' => $arrow,
            //         'url' => $url
            //     ];
            // }

                // AJOUT ODILE DEBUT //

                $triInfos[$colonne] = [
                'arrow' => $arrow,
                'url' => '?' . http_build_query($params)
                ];
            }
                // AJOUT ODILE FIN //

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/provider/provider_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN OPERATEUR (page provider_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations de l'opérateur depuis la BDD.
            $provider = $this->providerRepo->getById($id);

            // Si aucun opérateur n'est trouvé, on renvoie une erreur 404.
            if (!$provider) {
                http_response_code(404);
                echo "<p>Provider introuvable.</p>";
                exit;
            }

            // Récupération des offres et factures liées à l'opérateur
            $offers = $this->providerRepo->getAllOffers($id);
            $invoices = $this->providerRepo->getAllInvoices($id);

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/provider/provider_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN OPERATEUR (page provider_form.php). --------------
        public function add() {

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire.
                $data = [
                    'provider_name' => valide_donnees($_POST['provider_name'])
                ];

                // // Vérifie la validité des données
                // if ($this->validateProvider($data)) {

                //     // Ajout l'opérateur en base de données.
                //     $this->providerRepo->addProvider($data);

                //     // Redirection vers la liste des opérateurs après ajout
                //     header("Location: /index.php?page=provider/index");
                //     exit;

                // AJOUT ODILE DEBUT //

                if($this->validateProvider($data)) {
                    // Ajout en base
                     $this->providerRepo->addProvider($data);

                    // Préserver les paramètres de la liste
                    $params = [
                        'page' => 'provider/index',
                        'limit' => $_GET['limit'] ?? 10,
                        'search' => $_GET['search'] ?? '',
                        'sort' => $_GET['sort'] ?? 'provider_name',
                        'order' => $_GET['order'] ?? 'asc',
                        'page_number' => $_GET['page_number'] ?? 1,
                    ];

                header("Location: /index.php?" . http_build_query($params));
                exit;

                // AJOUT ODILE FIN //

                } else {
                    // Si les données sont incorrectes, on affiche un message d'erreur
                    echo "Les données sont erronées ou incomplètes.";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/provider/provider_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN OPERATEUR (page provider_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère l'opérateur correspondant à l'ID fourni.
            $provider = $this->providerRepo->getById($id);

            // Si aucun opérateur n'est trouvé, on arrête le script
            if (!$provider) {
                die("Opérateur introuvable.");
            }

            // Si le formulaire est soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'provider_name' => valide_donnees($_POST['provider_name'])
                ];

                // Vérifie la validité des données avant mise à jour
                if($this->validateProvider($data)) {

                    // Mise à jour
                    $this->providerRepo->updateProvider($id, $data);

                    // Redirection vers la liste après modification
                    header("Location: /index.php?page=provider/index");
                    exit;
                } else {

                    // Affichage d'un message d'erreur si les données sont erronées.
                    echo "Les données sont erronées ou incomplètes.";
                }

                // On réaffiche les valeurs contenues en BDD.
                $name = $data['provider_name'];
            } else {
                // Si la page vient d'être chargée, on préremplit avec les données de la BDD.
                $name = $provider['provider_name'];
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/provider/provider_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES --------------
        private function validateProvider(array $data): bool {

            return !empty($data['provider_name'])                                        // Le nom ne doit pas être vite.
                   && preg_match("/^[A-Za-zÀ-ÿ '-]+$/", $data['provider_name']);       // Le champs nom ne doit contenir uniquement que des lettres, espaces, apostrophes ou tirets
        }
    }

