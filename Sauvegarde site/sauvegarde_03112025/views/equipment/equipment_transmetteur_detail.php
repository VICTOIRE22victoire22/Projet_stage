
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du transmetteur</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du transmetteur</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Numéro de série:</th>
                    <th class="label">Modèle de l'équipement:</th>
                    <th class="label">Type d'équipement:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$equipment['equipment_series_number']?></td>
                    <td class="value"><?=$equipment['equipment_model']?></td>
                    <td class="value"><?=$equipment['equipment_type']?></td>
                </tr>
            </tbody>
        </table>    
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=equipment/index">
            Retour à la liste des équipements
        </a>
    </p>
</body>
</html>
