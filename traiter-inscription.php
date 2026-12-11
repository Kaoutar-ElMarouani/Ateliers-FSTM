<?php
/*
 * Traitement du formulaire d'inscription.
 */
session_start();
require_once "includes/config.php";
require_once "classes/Atelier.php";
require_once "includes/fonctions.php";

// Cette page n'accepte que les formulaires envoyés en POST.
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

// Récupérer les données du formulaire.
$atelierId = $_POST["atelier_id"];
$nom       = $_POST["nom"];
$email     = $_POST["email"];

// Aucun champ ne doit être vide.
if (empty($atelierId) || empty($nom) || empty($email)) {
    header("Location: inscription.php?id=" . $atelierId . "&erreur=champs");
    exit;
}

// Charger l'atelier ; revenir à la liste s'il n'existe pas.
$atelier = trouverAtelier($pdo, $atelierId);
if ($atelier === false) {
    header("Location: index.php");
    exit;
}

// La règle de capacité est appliquée par l'objet Atelier.
if (!$atelier->inscrire()) {
    header("Location: inscription.php?id=" . $atelierId . "&erreur=complet");
    exit;
}

// Enregistrer l'inscription.
$stmt = $pdo->prepare(
    "INSERT INTO inscriptions (atelier_id, nom, email)
     VALUES (:atelier_id, :nom, :email)"
);
$stmt->execute([
    "atelier_id" => $atelier->getId(),
    "nom"        => $nom,
    "email"      => $email
]);

// Enregistrer le nouveau nombre d'inscrits de l'atelier.
$stmt = $pdo->prepare(
    "UPDATE ateliers SET inscrits = :inscrits WHERE id = :id"
);
$stmt->execute([
    "inscrits" => $atelier->getInscrits(),
    "id"       => $atelier->getId()
]);

// Message de confirmation et redirection.
$_SESSION["message"] = "L'inscription de " . $nom . " à l'atelier « "
    . $atelier->getTitre() . " » a été enregistrée.";
header("Location: index.php");
exit;
