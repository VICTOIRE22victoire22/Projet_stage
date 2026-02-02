<?php

class IndexSort
{
    // Définition des propriétés publiques de la classe
    public string $sort;                // Nom de la colonne utilisée pour le tri
    public string $order;              // Ordre de tri: 'asc' ou 'desc (ascendant/descendant)
    public string $search;            // Terme de recherche
    public int $limit;               // Nombre de résultats par page
    public int $currentPage;        // Numéro de la page actuelle
    public int $offset;            // Décalage SQL calculé à partir de la page courante (OFFSET)
    public string $baseUrl;       // URL de base utilisée pour la pagination et les liens
    public int $totalResults = 0;    // Nombre total d'enregistrements (initialisé à 0)

    // ------------- CONSTRUCTEUR INITIALISANT L'OBJET -------------

    // Le constructeur initialise l'objet à partir des paramètres GET ou valeurs par défaut
    public function __construct(array $queryParams = [], string $baseUrl = '')
    {
        // Si 'sort' est défini dans l'URL, on l'utilise, sinon on trie par 'id' par défaut
        $this->sort = $queryParams['sort'] ?? 'id';

        // Récupération de l'ordre de tri ('asc' ou 'desc') et on converti en minuscule pour éviter les erreurs
        $this->order = strtolower($queryParams['order'] ?? 'asc');

        // Récupération de la chaîne de recherche, ici on supprime les éventuels espaces inutiles
        $this->search = trim($queryParams['search'] ?? '');

        // Détermination du nombre de résultat par page (minimum 1, par défaut 10)
        $this->limit = isset($queryParams['limit']) ? max((int)$queryParams['limit'],1) : 10;

        // Détermination de la page actuelle (minimum 1, par défaut 1)
        $this->currentPage = isset($queryParams['page_number']) ? max((int)$queryParams['page_number'], 1) : 1;

        // Calcule du décalage pour la requête SQL (OFFSET)
        $this->offset = ($this->currentPage - 1) * $this->limit;

        // Si l'URL de base n'est pas fournie, on la déduit automatiquement à partir du paramètre 'page'
        $this->baseUrl = $baseUrl ?: $this->detectBaseUrl($queryParams['page'] ?? '');
    }

    // ------------- METHODE PRIVEE DE DETECTION DE L'URL -------------

    // Cette méthode détecte automatiquement l'URL de base selon la page courant
    private function detectBaseUrl(string $pageParam): string
    {
        // Dictionnaire des routes connues pour chaque page index faisant références à une table.
        $routes = [
            'agent' => 'index.php?page=agent/index',
            'building' => 'index.php?page=building/index',
            'emergency' => 'index.php?page=emergency/index',
            'equipment' => 'index.php?page=equipment/index',
            'invoice' => 'index.php?page=invoice/index',
            'mobile' => 'index.php?page=mobile/index',
            'offer' => 'index.php?page=offer/index',
            'pabx' => 'index.php?page=pabx/index',
            'phone' =>'index.php?page=phone/index',
            'phone_line' => 'index.php?page=phone_line/index',
            'provider' => 'index.php?page=provider/index',
            'site' => 'index.php?page=site/index',
            'users' => 'index.php?page=users/index'
        ];

        // Récupération du paramètre "page" de l'URL
        $pageParam = $queryParams['page'] ?? '';

        // Si on est sur les équipements, on doit inclure le type (box, routeur, transmetteur)
        // stripos() recherche la position de la première occurence dans une chaîne, sans tenir compte de la casse
        if (stripos($pageParam, 'equipment') !== false) {
            $type = $_GET['type'] ?? '';
            return 'index.php?page=equipment/index' . ($type ? '&type=' . urlencode($type) : '');
        }

        // On parcourt les routes et cherches une correspondance partielle dans $pageParam
        foreach ($routes as $key => $url) {
            if (stripos($pageParam, $key) !== false) {
                return $url;    // Retourne l'URL correspondante si trouvée
            }
        }

        // Par défaut, retourne la page des agents si aucune correspondance
        return 'index.php';
    }

    // ------------- METHODE GENERANT LES LIENS DE TRI -------------
    // Génère un lien de tri pour une colonne donnée
    public function sortUrl(string $colonne): string
    {
        // Si le tri est déjà effectuée sur cette colonne et que l'ordre est 'asc', on inverse vers 'desc'
        $newOrder = ($this->sort === $colonne && $this->order === 'asc') ? 'desc' : 'asc';

        // Fusionne les paramètres GET actuels avec les nouveaux paramètres de tri
        // array_merge permet de fusionner plusieurs tableau en un seul. 
        // Ici on fait fusion le tableau associatif contenu dans $_GET avec un tableau associatif contenant les correspondances pour les colonnes et
        // le nouvel ordre de tri.
        $params = array_merge($_GET, [
            'sort' => $colonne,
            'order' => $newOrder,
        ]);

        // Construction et renvoie de l'URL encodée (ex: ?page=...&sort=nom&order=desc)
        return '?' . http_build_query($params);
    }

    // ------------- METHODE RETOURNANT LA FLECHE (▲ ou ▼)  -------------
    // Retourne les flêches en fonction de l'état du tri ou affiche une flèche vide par défaut
    public function arrowFor(string $colonne): string
    {
        // Si la colonne actuelle est celle triée
        if ($this->sort === $colonne) {

            // On affiche flèche vers le haut pour 'asc' et vers le bas pour 'desc'
            return $this->order === 'asc' ? '▲' : '▼';
        }

        // Sinon, flèche neutre par défaut :
        return '△';
    }

    // ------------- METHODE GENERANT LES LIENS DE RETOUR EN CONSERVANT LE TRI, RECHERCHE, PAGINATION -------------
    public function getReturnUrl(): string
    {
        // Récupération des paramètres GET actuels
        $params = $_GET;

        // On retire l'id de la facture ou autre paramètre spécifique à la page de détail
        unset($params['id']);

        // On évite de mettre un double "?" dans l'URL
        $separator = (strpos($this->baseUrl, '?') === false) ? '?' : '&';

        // Construction de l'URL finale
        $query = http_build_query($params);

        // Si aucun paramètre n'est défini, on retourne juste la base
        return $query ? $this->baseUrl . $separator . $query : $this->baseUrl;
    }

    // ------------- METHODE CALCULANT LE NOMBRE TOTAL DE PAGE  -------------
    public function totalPages(): int
    {
        // Division du total par la limite, arrondie à l'entier supérieur
        return (int)ceil($this->totalResults / $this->limit);
    }

    // ------------- METHODE GENERANT UN URL SPECIFIQUE DE PAGINATION  -------------
    // Cette méthode génère une URL pour accèder à une page spécifique dans la pagination
    public function pageUrl(int $pageNumber): string 
    {
        // Fusionnes les paramètres GET actuels avec le numéro de page et la limite
        $params = array_merge($_GET, [
            'page_number' => $pageNumber,
            'limit' => $this->limit
        ]);

        // On reoturne l'URL généré (ex: ?page=building/index&page_number=3&limit=20)
        return '?' . http_build_query($params);
    }
}