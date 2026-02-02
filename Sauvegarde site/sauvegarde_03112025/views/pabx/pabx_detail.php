<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du pabx</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du pabx</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Marque du PABX:</th>
                    <th class="label">Modèle du PABX:</th>
                    <th class="label">Numéro de série:</th>
                    <th class="label">Bâtiment associé:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$pabx['pabx_brand']?></td>
                    <td class="value"><?=$pabx['pabx_model']?></td>
                    <td class="value"><?=$pabx['pabx_series_number']?></td>
                    <td class="value"><?=$pabx['building_name']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=pabx/index">
            Retour à la liste des PABX
        </a>
    </p>
</body>
</html>
