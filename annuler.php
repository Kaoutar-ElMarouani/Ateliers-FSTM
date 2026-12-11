<?php
/*
 * Annulation d'une inscription.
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

// Récupérer l'identifiant de l'inscription.
$inscriptionId = $_POST["inscription_id"];

// Retrouver l'atelier concerné par cette inscription.
$stmt = $pdo->prepare("SELECT atelier_id FROM inscriptions WHERE id = :id");
$stmt->execute(["id" => $inscriptionId]);
$inscription = $stmt->fetch(PDO::FETCH_ASSOC);

if ($inscription === false) {
    header("Location: index.php");
    exit;
}

// Supprimer l'inscription.
$stmt = $pdo->prepare("DELETE FROM inscriptions WHERE id = :id");
$stmt->execute(["id" => $inscriptionId]);

// Libérer la place dans l'atelier et enregistrer le nouveau nombre.
$atelier = trouverAtelier($pdo, $inscription["atelier_id"]);
$atelier->desinscrire();

$stmt = $pdo->prepare(
    "UPDATE ateliers SET inscrits = :inscrits WHERE id = :id"
);
$stmt->execute([
    "inscrits" => $atelier->getInscrits(),
    "id"       => $atelier->getId()
]);

// Message et redirection.
$_SESSION["message"] = "Une inscription à l'atelier « " . $atelier->getTitre()
    . " » a été annulée.";
header("Location: index.php");
exit;
