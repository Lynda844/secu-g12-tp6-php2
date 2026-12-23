<?php
/* formAdd.php : formulaire d'ajout. Envoie nom, prenom, points en POST vers addPerson.php (slide XX : formulaires) */
session_start();
// Récupération d'un éventuel message d'erreur posé par addPerson.php (slide XX : sessions)
$erreur = $_SESSION["erreur"] ?? "";
unset($_SESSION["erreur"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Ajouter une personne</h1>
    <?php if ($erreur !== ""): ?>
        <p class="message"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="formulaire" action="addPerson.php" method="POST">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>

        <label for="points">Points :</label>
        <input type="number" step="any" id="points" name="points" required>

        <div class="boutons">
            <button class="btn btn-ajouter" type="submit">Ajouter</button>
            <!-- Annuler : retour à l'accueil sans modifier les données -->
            <a class="btn btn-annuler" href="index.php">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
