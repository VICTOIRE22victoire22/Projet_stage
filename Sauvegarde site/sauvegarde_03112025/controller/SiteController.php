<?php

    // Controller pour la table Site. Sert d'intermédiaire entre la couche vue (html) et la couche "modèle" (SiteRepository)
    // Contient la logique métier et contrôle le flux des données.

    require_once __DIR__ . '/../model/site.php';            // Import du fichier gérant les requêtes SQL.
    require_once __DIR__ . '/../traitement_form.php';       // Import du fichier nettoyant les données saisies dans les champs de formulaire.

    class SiteController
    {
        private SiteRepository $siteRepo;       // Déclaration d'une propriété privée contenant l'instance du repository (accès aux données).

        // Constructeur permettant la connexion à la BDD.
        public function __construct(PDO $pdo) {

            // Instanciation du repository avec la connexion PDO passée en argument.
            $this->siteRepo = new SiteRepository($pdo);
        }

        //-------------- FONCTION AFFICHANT LA LISTE DE TOUS LES SITES (page site_index.php). --------------
        public function index() {

            // Récupération des paramètres de tri, de recherche, pagination depuis l'URL.

            $search = $_GET['search'] ?? '';                  // Terme de recherche
            $sort = $_GET['sort'] ?? 'site_name';      // Colonne de tri par défaut
            $order = $_GET['order'] ?? 'asc';               // Ordre de tri par défaut
            $results_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
            $current_page = isset($_GET['page_number']) ? (int)$_GET['page_number'] : 1;
            $offset = ($current_page - 1) * $results_per_page;

            // -------------- GESTION DE LA SUPPRESSION --------------

            // Si la requête HTTP est un POST et si l'on a cliqué sur "supprimer":
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_site'], $_POST['site_id'])) {

                $this->siteRepo->deleteSite((int)$_POST['site_id']);

                // Redirection vers la page index pour éviter le rechargement du formulaire
                header("Location: /index.php?page=site/index");
                exit;       // stop l'exécution du script.
            }

            // -------------- RECUPERATION DU TOTAL ET DES AGENTS AVEC FILTRE, TRI ET PAGINATION --------------
            $total_results = $this->siteRepo->countAll($search);
            $sites = $this->siteRepo->getAll($sort, $order, $search, $results_per_page, $offset);

            // Définition des colonnes à afficher dans le tableau de la vue. 
            $colonnes = [
                'site_name' => 'Nom du site'
            ];

            // -------------- PREPARATION DES INFOS AVEC FLECHES DE TRI --------------
            $triInfos = [];

            foreach ($colonnes as $colonne => $label) {
                $newOrder = 'asc';
                $arrow = '';

                if ($sort === $colonne) {
                    if ($order === 'asc') {
                        $arrow = ' ▲'; // flèche vers le haut = tri asc
                        $newOrder = 'desc';
                    } else {
                        $arrow = ' ▼'; // flèche vers le bas = tri desc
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

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/site/site_index.php';
        }

        // -------------- FONCTION AFFICHANT LE DETAIL D'UN SITE (page site_detail.php). --------------
        public function detail(int $id) {

            // Récupération des informations du site depuis la BDD.
            $site = $this->siteRepo->getById($id);

            // Si aucun site n'est trouvé, on renvoie une erreur 404.
            if (!$site) {
                http_response_code(404);
                echo "<p>Site introuvable.</p>";
                exit;
            }

            var_dump($id);

            // Récupération des bâtiments associé au site
            $buildings = $this->siteRepo->getBuildingsBySiteId($id);

            // Chargement de la vue correpsondante (affichage de la page HTML)
            require __DIR__ . '/../views/site/site_detail.php';
        }

        // -------------- FONCTION PERMETTANT L'AJOUT D'UN SITE (page site_form.php). --------------
        public function add() {

            // Si le formulaire a été soumis
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les données du formulaire.
                $data = [
                    'site_name' => valide_donnees($_POST['site_name'] ?? "")
                ];

                // Vérifie la validité des données.
                if ($this->validateSite($data)) {

                    // Ajoute le site 
                    $this->siteRepo->addSite($data);

                    // Redirection vers la liste des sites après ajout
                    header("Location: /index.php?page=site/index");
                    exit;
                } else {
                    // Si les données sont incorrectes, on affiche message d'erreur
                    echo "<p>Les données sont erronées ou incomplètes";
                }
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/site/site_form.php';
        }

        // -------------- FONCTION PERMETTANT LA MODFICATION D'UN SITE (page site_edit_form.php). --------------
        public function edit(int $id) {

            // Récupère le site correpsondant à l'ID fourni.
            $site = $this->siteRepo->getById($id);

            // Si aucun site n'est trouvé on arrête le script
            if (!$site) {
                die('Site introuvable.');
            }

            // Si le formulaire est soumis 
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                // Nettoie et récupère les nouvelles valeurs saisies.
                $data = [
                    'site_name' => valide_donnees($_POST['site_name'])
                ];

                // Vérifie la validité des données avant mise à jour
                if($this->validateSite($data)) {

                    // Mise à jour
                    $this->siteRepo->updateSite($id, $data);

                    // Redirection après mise à jour
                    header("Location: /index.php?page=site/index");
                    exit;
                } else {

                    // Message d'erreur si les données sont incorrectes.
                    echo "Les données sont erronées ou incomplètes.";
                }

                // On réaffiche les valeurs contenues en BDD.
                $name = $data['site_name'];

            } else {
                // Si la page vient d'être chargée, on préremplit avec les données de la base.
                $name = $site['site_name'];
            }

            // Chargement de la vue correspondante (affichage de la page HTML)
            require __DIR__ . '/../views/site/site_edit_form.php';
        }

        // -------------- FONCTION PRIVEE DE VALIDATION DES DONNEES. --------------
        // Vérifie que les champs ne sont pas vides et ne contiennent pas de caractères interdits
        private function validateSite(array $data): bool {

            return !empty($data['site_name']);
        }
    }
?>