<?php
/*
 * Liste des ateliers.
 */
session_start();
require_once "includes/config.php";
require_once "classes/Atelier.php";

// Récupérer tous les ateliers, triés par titre.
$resultat = $pdo->query("SELECT * FROM ateliers ORDER BY titre");
$lignes = $resultat->fetchAll(PDO::FETCH_ASSOC);

// Construire le tableau $ateliers d'objets Atelier.
$ateliers = [];
foreach ($lignes as $ligne) {
    $ateliers[] = new Atelier(
        $ligne["id"],
        $ligne["titre"],
        $ligne["animateur"],
        $ligne["capacite"],
        $ligne["inscrits"]
    );
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ateliers FSTM</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><h1><a href="index.php">Ateliers FSTM</a> &mdash; inscriptions</h1></header>
<main>
    <h2>Ateliers proposés</h2>

    <?php
    // Afficher puis supprimer le message enregistré en session.
    if (isset($_SESSION["message"])) {
        echo '<p class="message succes">' . htmlspecialchars($_SESSION["message"]) . '</p>';
        unset($_SESSION["message"]);
    }
    ?>

    <table>
        <tr>
            <th>Atelier</th>
            <th>Animateur</th>
            <th>Capacité</th>
            <th>Places restantes</th>
            <th>Inscription</th>
            <th>Participants</th>
        </tr>
        <?php
        // Une ligne par atelier.
        foreach ($ateliers as $atelier) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($atelier->getTitre()) . "</td>";
            echo "<td>" . htmlspecialchars($atelier->getAnimateur()) . "</td>";
            echo "<td>" . $atelier->getCapacite() . "</td>";
            echo "<td>" . $atelier->getPlacesRestantes() . "</td>";
            if ($atelier->estComplet()) {
                echo '<td><span class="badge complet">Complet</span></td>';
            } else {
                echo '<td><a href="inscription.php?id=' . $atelier->getId()
                    . '">S\'inscrire</a></td>';
            }
            echo '<td><a href="inscrits.php?id=' . $atelier->getId()
                . '">Voir les inscrits</a></td>';
            echo "</tr>";
        }
        ?>
    </table>
</main>
</body>
</html>
