
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Détail de la facture</title>
    <link rel="stylesheet" href="/../css/style.css"/>
    <link rel="stylesheet" href="/../css/detail.css"/>
</head>
<body>
    <h1>Détail de la facture</h1>

    <section>
        <table>
            <thead>
                <tr>
                    <th class="label">Numéro de facture:</th>
                    <th class="label">Date de la facture:</th>
                    <th class="label">Montant de la facture:</th>
                    <th class="label">Statut de la facture:</th>
                    <th class="label">Numéro de compte:</</th>
                    <th class="label">Numéro de sous-compte::</th>
                    <th class="label">Opérateur:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="value"><?=$invoice['invoice_number'] ?></td>
                    <td class="value"><?=$invoice['invoice_date']?></td>
                    <td class="value"><?=$invoice['invoice_amount']?></td>
                    <td class="value"><?=$invoice['invoice_status']?></td>
                    <td class="value"><?=$invoice['invoice_account_number']?></td>
                    <td class="value"><?= empty($invoice['invoice_sub_account_number']) ? 'Aucun sous-compte relié à cette facture' : $invoice['invoice_sub_account_number']?></td>
                    <td class="value"><?=$invoice['provider_name']?></td>
                </tr>
            </tbody>
        </table>
    </section>
    <!-- permet le retour à la liste -->
    <p>
        <a href="/index.php?page=invoice/index">
            Retour à la liste des factures
        </a>
    </p>
</body>
</html>