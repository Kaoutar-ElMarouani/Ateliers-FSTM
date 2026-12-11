<?php
/*
 * Connexion à la base ateliers_db avec PDO.
 * Ce fichier est inclus par toutes les pages qui utilisent la base.
 */

// Toutes les pages sont envoyées en UTF-8.
header("Content-Type: text/html; charset=UTF-8");

// Paramètres de connexion.
$serveur     = "localhost";
$base        = "ateliers_db";
$utilisateur = "ateliers_user";
$motDePasse  = "ateliers_pass";

// Chaîne de connexion (DSN) puis connexion à la base.
$dsn = "mysql:host=$serveur;dbname=$base;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $utilisateur, $motDePasse, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    echo "Service momentanément indisponible.";
    exit;
}
