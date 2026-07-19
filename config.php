<?php
// db.php

$host = 'localhost';
$db   = 'rp_honor';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // On envoie l'erreur en JSON et on arrête le script
    header('Content-Type: application/json');
    die(json_encode(['error' => 'Erreur de connexion BDD']));
}
