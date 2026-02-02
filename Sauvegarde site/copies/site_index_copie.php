<?php

// Inclut le fichier de la barre de navigation
require_once __DIR__ . '/../../config/db.php'; // Connexion à la base de données

// Gestion de la suppression d'un élément
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_site']) && isset($_POST['site_id'])) {
    $site_id = (int) $_POST['site_id'];

    // Met en null la clé étrangère building_site_id en base de donnée. 
    // Evite de supprimer le bâtiment si le site qui lui est associé est supprimé
    $nullify_sql = "UPDATE building SET building_site_id = NULL WHERE building_site_id = :id";
    $nullify_sql = $pdo->prepare($nullify_sql);
    $nullify_sql->execute([':id' => $site_id]);


    $delete_sql = "DELETE FROM site WHERE site_id = :id";

    $delete_sql = $pdo->prepare($delete_sql);
    $delete_sql->execute([
        ':id' => $site_id
    ]);

    header("Location: /index.php?page=site/site_index");
    exit;
}

// Gestion du tri : définir colonnes triables                            // Odile
$sortableColumns = ['site_name'];

// Récupération des paramètres GET
$sort = isset($_GET['sort']) && in_array($_GET['sort'], $sortableColumns) ? $_GET['sort'] : 'site_name';
$order = isset($_GET['order']) && in_array(strtolower($_GET['order']), ['asc', 'desc']) ? strtoupper($_GET['order']) : 'ASC';   //Fin

// Préparation de la requête SQL

// $sql = "SELECT site_id, site_name FROM site"; 
// $stmt = $pdo->query($sql); 
// $sites = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparation de la requête SQL avec tri dynamique sécurisé            // Odile
$sql = "SELECT site_id, site_name FROM site ORDER BY $sort $order"; 
$stmt = $pdo->query($sql); 
$sites = $stmt->fetchAll(PDO::FETCH_ASSOC);                             // Fin

// Tableau associatif définissant le nom des colonnes du tableau pour l'affichage des données
$colonnes = [
    'site_name' => 'Nom du site'
]

?>


<h2 class="title"><svg class="icon" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24"><!-- Icon from Material Symbols by Google - https://github.com/google/material-design-icons/blob/master/LICENSE --><path fill="#030303" d="M17.5 19h1v-2.5H21v-1h-2.5V13h-1v2.5H15v1h2.5zm.5 2q-2.075 0-3.537-1.463T13 16t1.463-3.537T18 11t3.538 1.463T23 16t-1.463 3.538T18 21M4 19V7l8-6l8 6v2.3q-.5-.15-1-.225T18 9q-2.925 0-4.962 2.038T11 16q0 .8.163 1.55t.512 1.45z"/></svg>SITES</h2>

<?php
echo '<a href="/form/site_form.php" class="btn-plus">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 56 56">
            <path fill="#c9caca" d="M10.785 20.723c0-6.657 3.516-10.102 10.195-10.102h21.047v-.586c0-4.828-2.46-7.265-7.36-7.265H9.638c-4.899 0-7.36 2.437-7.36 7.265v24.656c0 4.852 2.461 7.266 7.36 7.266h1.148Zm10.57 32.508h25.032c4.875 0 7.336-2.415 7.336-7.243V21.074c0-4.828-2.461-7.265-7.336-7.265H21.356c-4.922 0-7.36 2.437-7.36 7.265v24.914c0 4.828 2.438 7.243 7.36 7.243m12.563-9.165c-1.078 0-1.945-.867-1.945-2.039v-6.515h-6.586c-1.078 0-2.063-.938-2.063-2.016c0-1.031.985-1.992 2.063-1.992h6.586v-6.492c0-1.149.867-2.016 1.945-2.016s1.922.867 1.922 2.016v6.492h6.375c1.195 0 2.18.914 2.18 1.992c0 1.102-.985 2.016-2.18 2.016H35.84v6.515c0 1.172-.844 2.04-1.922 2.04"/>
        </svg>
           &nbsp Ajouter un site
      </a>';
?>

<?php if (count($sites) > 0): ?>
    <table>
        <thead>
            <tr>
                <!-- Boucle affichant le nom des colonnes -->
                <?php foreach ($colonnes as $colonne => $label): ?>
                    <th><?= htmlspecialchars($label) ?></th>
                <?php endforeach; ?>
                    <th colspan="3">Actions</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach ($sites as $site): ?>
            <tr>
                <?php foreach (array_keys($colonnes) as $colonne): ?>
                    <!-- <td><?= $site[$colonne] ?></td> -->

                <?php endforeach; ?>
                <td>
                    <a href="/views/site/site_detail.php?id=<?=$site['site_id'] ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="#030303" d="m19.3 8.9l3.2 3.2l-1.4 1.4l-3.2-3.2q-.525.3-1.125.5T15.5 11q-1.875 0-3.187-1.312T11 6.5t1.313-3.187T15.5 2t3.188 1.313T20 6.5q0 .675-.2 1.275T19.3 8.9m-3.8.1q1.05 0 1.775-.725T18 6.5t-.725-1.775T15.5 4t-1.775.725T13 6.5t.725 1.775T15.5 9M4 22q-.825 0-1.412-.587T2 20V6q0-.825.588-1.412T4 4h5.5q-.275.625-.375 1.288t-.1 1.312q0 2.725 1.925 4.55t4.575 1.825q.475 0 .95-.063t.975-.212L20 15.25V20q0 .825-.587 1.413T18 22z"/>
                        </svg>
                    </a>
                </td>
                <td>
                    <a href="/form/site_edit_form.php?id=<?=$site['site_id'] ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="#030303" d="M9 15v-4.25l9.175-9.175q.3-.3.675-.45t.75-.15q.4 0 .763.15t.662.45L22.425 3q.275.3.425.663T23 4.4t-.137.738t-.438.662L13.25 15zm10.6-9.2l1.425-1.4l-1.4-1.4L18.2 4.4zM5 21q-.825 0-1.412-.587T3 19V5q0-.825.588-1.412T5 3h8.925L7 9.925V17h7.05L21 10.05V19q0 .825-.587 1.413T19 21z"/>
                        </svg>
                    </a>
                </td>

                <td>
                    <form method="POST" action="">
                        <input type="hidden" name="site_id" value="<?= htmlspecialchars($site['site_id']) ?>">
                        <button type="submit" name="delete_site" class="btn-delete" style="border:none; background:none; cursor:pointer;"
                                onclick="return confirm('Voulez-vous vraiment supprimer ce site ?');">
                            <!-- icône corbeille -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="#030303" d="M4 8h16v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1zm3-3V3a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v2h5v2H2V5zm2-1v1h6V4zm0 8v6h2v-6zm4 0v6h2v-6z"/>
                            </svg>
                        </button>
                    </form>
                </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Aucun site trouvé en base de données.</p>
<?php endif; ?>









