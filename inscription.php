<?php
/*
 * Formulaire d'inscription à un atelier.
 */
require_once "includes/config.php";
require_once "classes/Atelier.php";
require_once "includes/fonctions.php";

// Récupérer l'identifiant transmis dans l'adresse
// et charger l'atelier correspondant.
$atelier = false;
if (isset($_GET["id"])) {
    $atelier = trouverAtelier($pdo, $_GET["id"]);
}

if ($atelier === false) {
    echo "Atelier introuvable. <a href=\"index.php\">Retour à la liste</a>";
    exit;
}

// Message d'erreur éventuel transmis par traiter-inscription.php.
$erreur = "";
if (isset($_GET["erreur"])) {
    $erreur = $_GET["erreur"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription à un atelier</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header><h1><a href="index.php">Ateliers FSTM</a> &mdash; inscriptions</h1></header>
<main>
    <h2>Inscription à l'atelier « <?php echo htmlspecialchars($atelier->getTitre()); ?> »</h2>
    <p>Animateur : <?php echo htmlspecialchars($atelier->getAnimateur()); ?>.
       Places restantes : <?php echo $atelier->getPlacesRestantes(); ?>.</p>

    <?php if ($erreur == "champs") { ?>
        <p class="message erreur">Tous les champs sont obligatoires.</p>
    <?php } elseif ($erreur == "complet") { ?>
        <p class="message erreur">Cet atelier est complet : l'inscription a été refusée.</p>
    <?php } ?>

    <form class="inscription" method="post" action="traiter-inscription.php">
        <input type="hidden" name="atelier_id" value="<?php echo $atelier->getId(); ?>">

        <label for="nom">Nom complet</label>
        <input type="text" id="nom" name="nom">

        <label for="email">Adresse électronique</label>
        <input type="email" id="email" name="email">

        <button type="submit">Valider l'inscription</button>
    </form>

    <p><a href="index.php">Retour à la liste des ateliers</a></p>
</main>
</body>
</html>
