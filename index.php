<?php
/*
 * index.php : page d'accueil (remplace index.html car il faut du PHP).
 * Affiche le tableau $persons, le nombre de lignes et le total des points.
 * NB : remplacer les "slide XX" par les vrais numéros du cours.
 */

// Démarrage de la session pour partager $persons entre les pages (slide XX : sessions)
session_start();

// Déclaration du tableau associatif $persons (slide XX : tableaux associatifs).
// On ne l'initialise qu'une fois : ensuite il est conservé en session et modifié par addPerson/deletePerson.
if (!isset($_SESSION["persons"])) {
    $_SESSION["persons"] = [
        ["nom" => "nom1", "prenom" => "prenom1", "points" => 5],
        ["nom" => "nom2", "prenom" => "prenom2", "points" => 10],
        ["nom" => "nom3", "prenom" => "prenom3", "points" => 15],
    ];
}
$persons = $_SESSION["persons"];

// Calcul du nombre de lignes (slide XX : fonctions) et du total des points (slide XX : boucle foreach)
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += $p["points"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <table>
        <thead>
            <tr>
                <th class="col_number">N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th class="col_number">Points</th>
                <th class="col_chkbox">Select</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($persons as $i => $p): ?>
                <!-- Une ligne "row" par personne (slide XX : boucle foreach) ; le numéro est calculé dynamiquement -->
                <tr class="row">
                    <td class="col_number"><?= $i + 1 ?></td>
                    <td class="col_text"><?= htmlspecialchars($p["nom"]) ?></td>
                    <td class="col_text"><?= htmlspecialchars($p["prenom"]) ?></td>
                    <td class="col_number"><?= htmlspecialchars((string)$p["points"]) ?></td>
                    <td class="col_chkbox"><input type="checkbox"></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Résumé : id p1 = nombre de lignes, id p3 = total des points -->
    <div class="resume">
        <span id="p1"><?= $lignes ?> ligne(s)</span>
        <span id="p3">Total point(s)= <?= $points ?></span>
    </div>

    <!-- Boutons de navigation -->
    <div class="boutons">
        <a class="btn btn-console"   href="dataJson.php">Console Tableau</a>
        <a class="btn btn-supprimer" href="formDelete.php">Supprimer</a>
        <a class="btn btn-ajouter"   href="formAdd.php">Ajouter</a>
    </div>
</div>
</body>
</html>
