<?php
/*
 * Fonctions d'accès aux données.
 * Ce fichier suppose que la classe Atelier a déjà été incluse.
 */

/*
 * Recherche l'atelier dont l'identifiant est $id.
 * Renvoie un objet Atelier, ou false si aucun atelier ne correspond.
 */
function trouverAtelier($pdo, $id)
{
    $stmt = $pdo->prepare("SELECT * FROM ateliers WHERE id = :id");
    $stmt->execute(["id" => $id]);
    $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ligne === false) {
        return false;
    }

    return new Atelier(
        $ligne["id"],
        $ligne["titre"],
        $ligne["animateur"],
        $ligne["capacite"],
        $ligne["inscrits"]
    );
}
