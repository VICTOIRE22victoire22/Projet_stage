<?php

// Inclure le fichier db.php situé dans le dossier config/
require_once 'config/db.php';
// Démarre une session PHP
session_start();
// Initialise un tableau vide pour stocker les erreurs de validation
$errors = [];

// Le formulaire a été soumis en POST et le bouton "register" a été cliqué
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    // On récupère le nom d'utilisateur, en retirant les espaces au début/fin
    $username = trim($_POST['username'] ?? '');
    // On récupère les deux champs mot de passe et confirmation, ou une chaîne vide si absents (pour éviter une erreur)
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Si les champs ($username, $password et $confirmPassword) sont vides, on affiche un message d'erreur
    if (empty($username) || empty($password) || empty($confirmPassword)) {
        $errors[] = "Tous les champs sont requis.";
    }
    // Si la confirmation du mot de passe ne correspond pas au mot de passe, on affiche un message d'erreur
    if ($password !== $confirmPassword) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }
    // Si le mot de passe ne contient pas au moins 6 caractères, on affiche un message d'erreur
    if (strlen($password) < 6) {
        $errors[] = "Le mot de passe doit faire au moins 6 caractères.";
    }

    // Si il n'y a pas de message d'erreur, on essaie de se connecter à la base de données
    if (empty($errors)) {
        try {
            $pdo = getPDO();

            // Vérifie si l'utilisateur existe déjà. Si le nom d'utilisateur est déjà pris, on affiche un message d'erreur
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username");
            $stmt->execute(['username' => $username]);
            if ($stmt->fetch()) {
                $errors[] = "Nom d'utilisateur déjà utilisé.";
            } else {
                // Hache le mot de passe pour le stocker en sécurité
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

               // Insère un nouvel utilisateur avec son nom et son mot de passe sécurisé dans la base de données
                $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");
                $stmt->execute([
                    'username' => $username,
                    'password' => $hashedPassword,
                ]);

                // Redirige vers la page login.php
                header("Location: login.php");
                exit;
            }
        // Si une erreur liée à la base de données survient, on la capture et on ajoute un message d’erreur clair dans $errors.
        } catch (PDOException $e) {
            $errors[] = "Erreur BDD : " . $e->getMessage();
        }
    }
}

// Affichage
?>
<!-- Titre -->
<h2>Inscription</h2>

<!-- Les messages d'erreur sont affichés en rouge -->
<?php if (!empty($errors)): ?>
    <div style="color:red;">
        <ul>
            <!-- Pour chaque erreur, il apparaît un message d'erreur -->
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<!-- Insère le contenu du fichier register_form.php -->
<?php include 'templates/register_form.php'; ?>
