<?php
require_once __DIR__ . '/../vendor/autoload.php';       // Charge Composer
use Dotenv\Dotenv;

// charge les variables d'environnement depuis le .env
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');    // Chemin vers la racine
$dotenv->load();

// Récupération des informations de connexion
$host = $_ENV['DB_HOST'];
$db = $_ENV['DB_NAME'];
$user = $_ENV['DB_USER'];
$pass = $_ENV['DB_PASSWORD'];

// Try catch gérant la connexion à la bdd et les erreurs éventuelles 
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // si tout vas bien, renvoie "true"
    return true;
} catch (PDOException $e) {
    // en cas d'erreur, renvoie "false"
    return false;
}