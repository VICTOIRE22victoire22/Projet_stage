<?php

// Afficher les erreurs pour le debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Démarre une session utilisateur
session_start();

require_once 'config/db.php'; // Connexion à la base de données

// Variable pour stocker un message d'erreur
$error = '';

// Récupère les données du formulaire envoyées en POST (login et mot de passe)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    // Vérifie que les champs ne sont pas vides, puis cherche l'utilisateur en base de données
    if ($login === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE user_login = :login LIMIT 1');
        $stmt->execute([':login' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['user_password'])) {
            // Connexion OK : stocker les infos utiles en session
            $_SESSION['user_id']        = $user['user_id'];
            $_SESSION['user_login']     = $user['user_login'];
            $_SESSION['user_firstname'] = $user['user_firstname'];
            $_SESSION['user_role']      = $user['user_role'];

            // Redirection vers la page index.php
            header('Location: index.php');
            exit;
        } else {
            // Affichage d'un message d'erreur si le login ou le mot de passe est incorrect
            $error = "Login ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Connexion</title>
</head>
<body>
    <h1>Connexion</h1>

    <!-- Affiche le message d'erreur s'il existe -->
    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Formulaire pour saisir le login et le mot de passe et se connecter -->
    <form method="post" action="">
        <label for="login">Login</label>
        <input type="text" id="login" name="login" required value="<?= htmlspecialchars($login ?? '') ?>">

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" required>

        <br><br>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
