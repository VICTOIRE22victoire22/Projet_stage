
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail du mobile</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail du mobile</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Marque du téléphone:</th>
                    <th class="label">Modèle du téléphone:</th>
                    <th class="label">Numéro IMEI du téléphone:</th>
                    <th class="label">date d'achat:</th>
                    <th class="label">Date de sortie du parc:</th>
                    <th class="label">Téléphone reconditionné:</th>
                    <th class="label">Statut du téléphone:</th>
                    <th class="label">Ligne téléphonique:</th>
                    <th class="label">Agent associé au téléphone :</th>   
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$mobile['mobile_brand']?></td>
                    <td class="value"><?=$mobile['mobile_model']?></td>
                    <td class="value"><?=$mobile['mobile_imei']?></td>
                    <td class="value"><?=$mobile['mobile_purchase_date']?></td>
                    <td class="value"><?=empty($mobile['mobile_exit_date']) ? 'Téléphone non sortie du parc' : $mobile['mobile_exit_date']?></td>
                    <td class="value"><?=$mobile['mobile_reconditioned'] == 1 ? 'Oui' : 'Non'?></td>
                    <td class="value"><?=$mobile['mobile_status']?></td> 
                    <td class="value"><?=$mobile['phone_line_number']?></td>
                    <td class="value"><?=empty($mobile['agent_fullname']) ? 'Aucun agent associé au téléphone.' : $mobile['agent_fullname']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=mobile/index">
            Retour à la liste des téléphones mobiles
        </a>
    </p>
</body>
</html>