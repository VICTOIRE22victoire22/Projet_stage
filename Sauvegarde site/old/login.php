<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Connexion</title>
</head>
<body>
        
        <?php

// Si la variable de cession est définie, alors on affiche le contenu de la variable session qui est 'message'.
        if (isset($_SESSION['message'])) {
            echo $_SESSION['message'];
            unset($_SESSION['message']);
        }
        // Si le paramètre 'msg' existe dans l'URL et que sa valeur correspond, alors on affiche le message 'Déconnexion réussie!".
        if (isset($_GET['msg']) && (int) $_GET['msg'] === 1) {
            echo "Déconnexion réussie !";
        }
        ?>

    </p>
    <!-- Titre -->
    <h2>Connexion</h2>
    <!-- Création du formulaire -->
    <form method="post" action="process_login.php">
        <label for="email">Identifiant:</label><br>
        <input type="email" id="email" name="email"><br><br>
        <label for="password">Mot de passe:</label><br>
        <input type="password" id="password" name="password"><br><br>
        <input type="submit" value="Se connecter">
    </form>      
</body>
</html>
