<!-- 
    Code HTML permettant d'afficher la page de détail d'un agent.
    Les variables PHP insérées dans les balises <td> permettent d'afficher dynamiquement les informations contenues en base de données.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du bâtiment</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du bâtiment</h1>

    <section>
        <table>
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
    <!-- permet le retour à la liste -->
    <p class="return_link">
        <a href="/index.php?page=building/index" class="return_link-detail">
            Retour à la liste des bâtiments
        </a>
    </p>
</body>
</html>