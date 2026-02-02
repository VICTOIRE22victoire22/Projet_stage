<!-- 
    Vue affichant le détail d’un bâtiment.

    Intégrée dans `index.php` ou appelée depuis le contrôleur associé.
    Les données dynamiques du bâtiment (nom, adresse, catégorie ERP, site)
    sont injectées via le tableau associatif `$building`.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du bâtiment</title>
    <link rel="stylesheet" href="/../css/style.css"/>
</head>
<body>
    <h1 class='title_detail'>Détail du bâtiment</h1>

    <section>
        <table class="table_detail">
            <thead>
                <tr>
                    <th class="label">Nom:</th>
                    <th class="label">Adresse:</th>
                    <th class="label">Catégorie ERP:</th>
                    <th class="label">Site associé au bâtiment:</th>  
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=htmlspecialchars($building['building_name'])?></td>
                    <td class="value"><?=htmlspecialchars($building['building_address'])?></td>
                    <td class="value"><?=htmlspecialchars($building['building_erp_category'])?></td>
                    <td class="value"><?=htmlspecialchars($building['site_name'])?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- lien de retour à la liste des bâtiments  -->
    <p class="return_link">
        <a href="/index.php?page=building/index&search=<?= urlencode($_GET['search'] ?? '') ?>&sort=<?= urlencode($_GET['sort'] ?? '') ?>&order=<?= urlencode($_GET['order']) ?>&page_number=<?= urlencode($_GET['page_number'] ?? 1) ?>&limit=<?= urlencode($_GET['limit'] ?? 10) ?>" class="return_link-detail">
            Retour à la liste des bâtiments
        </a>
    </p>
</body>
</html>