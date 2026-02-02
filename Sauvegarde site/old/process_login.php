<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

//Démarrer une cession PHP
session_start();
require_once 'config/db.php';

// Récupération et nettoyage des données du formulaire
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'];

var_dump($email);
var_dump($password);

// Vérifie si $username existe dans $users et si $password existe dans $users, 
// Stocke le nom d’utilisateur dans la session pour garder l’utilisateur connecté,
// Redirige l’utilisateur vers la page index.php

if (!$email || !$password) {
    $_SESSION['message'] = "Veuillez remplir tous les champs correctement.";
    header('Location: login.php');
    exit();
}

// Prépare et exécute la requête pour récupérer l'utilisateur par email
$query = "SELECT * FROM USER WHERE email = :email";
$stmt = $pdo->prepare($query);
$stmt->execute(['email' => $email]);

var_dump($user);

if ($user && password_verify($password, $user['$password'])) {
    // Mot de passe correct
    $_SESSION['email'] = $user['email'];
    header('Location: index.php');
    exit();
} else {
    $_SESSION['message'] = "Nom d'utilisateur ou mot de passe incorrect(s)";
    header('Location: login.php');
    exit();

}