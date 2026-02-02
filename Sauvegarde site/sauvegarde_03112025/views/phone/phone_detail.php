
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du téléphone fixe</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du téléphone fixe</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Marque du téléphone fixe:</th>
                    <th class="label">Modèle du téléphone fixe:</th>
                    <th class="label">Statut du téléphone fixe:</th>
                    <th class="label">Ligne téléphonique:</th>
                    <th class="label">Agent associé au téléphone fixe :</th>
                    <th class="label">Bâtiment associé au téléphone fixe :</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$phone['phone_brand']?></td>
                    <td class="value"><?=$phone['phone_model']?></td>
                    <td class="value"><?=$phone['phone_status']?></td>
                    <td class="value">
                        <?=empty($phone['phone_line_number']) ? 'Aucune ligne téléphonique associée au téléphone fixe.' : $phone['phone_line_number']?>
                </td>
                    <td class="value">
                        <?=empty($phone['agent_fullname']) ? 'Aucun agent associé au téléphone fixe.' : $phone['agent_fullname']?>
                </td>
                    <td class="value">
                        <?=empty($phone['building_name']) ? 'Aucun bâtiment associé au téléphone fixe.' : $phone['building_name']?>
                </td>
                </tr>
            </tbody>
        </table>
    </section>
     <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=phone/index">
            Retour à la liste des téléphones fixes
        </a>
    </p>
</body>
</html>