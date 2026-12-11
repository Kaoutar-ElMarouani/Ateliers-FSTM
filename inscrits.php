<?php
/*
 * Liste des inscrits à un atelier.
 */
require_once "includes/config.php";
require_once "classes/Atelier.php";
require_once "includes/fonctions.php";

// Charger l'atelier dont l'identifiant est transmis dans l'adresse.
$atelier = false;
if (isset($_GET["id"])) {
    $atelier = trouverAtelier($pdo, $_GET["id"]);
}

if ($atelier === false) {
    echo "Atelier introuvable. <a href=\"index.php\">Retour à la liste</a>";
    exit;
}

// Récupérer les inscriptions de cet atelier, triées par nom.
$stmt = $pdo->prepare(
    "SELECT id, nom, email FROM inscriptions
     WHERE atelier_id = :atelier_id ORDER BY nom"
);
$stmt->execute(["atelier_id" => $atelier->getId()]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscrits à un atelier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><h1><a href="index.php">Ateliers FSTM</a> &mdash; inscriptions</h1></header>
<main>
    <h2>Inscrits à l'atelier « <?php echo htmlspecialchars($atelier->getTitre()); ?> »</h2>
    <p><?php echo $atelier->getInscrits(); ?> inscrit(s) pour
       <?php echo $atelier->getCapacite(); ?> places.</p>

    <table>
        <tr>
            <th>Nom</th>
            <th>Adresse électronique</th>
            <th>Action</th>
        </tr>
        <?php
        // Une ligne par inscription.
        foreach ($inscriptions as $inscription) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($inscription["nom"]) . "</td>";
            echo "<td>" . htmlspecialchars($inscription["email"]) . "</td>";
            echo '<td><form method="post" action="annuler.php">';
            echo '<input type="hidden" name="inscription_id" value="'
                . $inscription["id"] . '">';
            echo '<button type="submit" class="danger">Annuler</button>';
            echo "</form></td>";
            echo "</tr>";
        }
        ?>
    </table>

    <p><a href="index.php">Retour à la liste des ateliers</a></p>
</main>
</body>
</html>
