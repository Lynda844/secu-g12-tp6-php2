<?php
/*
 * dataJson.php : affiche en JSON les 3 variables $persons, $lignes et $points
 * (format : {"data":[...], "lignes":3, "points":30}).
 */
session_start();   // slide XX : sessions

// Récupération du tableau depuis la session (ou tableau vide)
$persons = $_SESSION["persons"] ?? [];

// Calcul de $lignes et $points (slide XX : fonctions / boucle)
$lignes = count($persons);
$points = 0;
foreach ($persons as $p) {
    $points += $p["points"];
}

// Encodage JSON avec json_encode (slide XX : JSON)
$json = json_encode(
    ["data" => $persons, "lignes" => $lignes, "points" => $points],
    JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dataJson</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <pre><?= htmlspecialchars($json) ?></pre>
    <div class="boutons">
        <!-- Retour à l'accueil -->
        <a class="btn btn-retour" href="index.php">Retour</a>
    </div>
</div>
</body>
</html>
