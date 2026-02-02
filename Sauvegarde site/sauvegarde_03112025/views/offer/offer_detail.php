
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de l'offre</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail de l'offre</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Nom de l'offre:</th>
                    <th class="label">Prix:</th>
                    <th class="label">Date de l'offre:</th>
                    <th class="label">Contexte de l'offre:</th>
                    <th class="label">Type d'offre:</th>
                    <th class="label">Ligne téléphonique liée:</th>
                    <th class="label">Opérateur:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$offer['offer_name']?></td>
                    <td class="value"><?=$offer['offer_price']?></td>
                    <td class="value"><?=$offer['offer_date']?></td>
                    <td class="value"><?=$offer['offer_context']?></td>
                    <td class="value"><?=$offer['offer_type']?></td>
                    <td class="value"><?=empty($offer['phone_line_number']) ? "Aucune ligne téléphonique associée à l'offre." : $offer['phone_line_number']?></td>
                    <td ><?=$offer['provider_name']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=offer/index">
            Retour à la liste des offres
        </a>
    </p>
</body>
</html>