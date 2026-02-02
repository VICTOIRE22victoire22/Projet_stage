<!-- 
    Code HTML permettant d'afficher la page de détail d'une urgence.
    Les variables PHP insérées dans les balises <td> permettent d'afficher dynamiquement les informations contenues en base de données.
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de l'urgence</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail de l'urgence</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Ligne téléphonique associée:</th>
                    <th class="label">Bâtiment associé:</th>
                    <th class="label">Equipement associé:</th>
                    <th class="label">Type d'urgence:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$emergency['phone_line_number']?></td>
                    <td class="value"><?=$emergency['building_name']?></td>
                    <td class="value"><?=$emergency['equipment_model']?></td>
                    <td class="value"><?=$emergency['emergency_type']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p class="return_link">
        <a href="/index.php?page=emergency/index" class="return_link-detail">
            Retour à la liste des urgences
        </a>
    </p>
</body>
</html>