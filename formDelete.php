<?php
/* formDelete.php : formulaire de suppression. Envoie "id" en POST vers deletePerson.php (slide XX : formulaires) */
session_start();
// Message d'erreur éventuel posé par deletePerson.php
$erreur = $_SESSION["erreur"] ?? "";
unset($_SESSION["erreur"]);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1 class="titre">Supprimer une personne</h1>
    <?php if ($erreur !== ""): ?>
        <p class="message"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form class="formulaire" action="deletePerson.php" method="POST">
        <label for="id">ID :</label>
        <input type="number" id="id" name="id" min="1" required>

        <div class="boutons">
            <button class="btn btn-supprimer" type="submit">Supprimer</button>
            <!-- Annuler : retour à l'accueil sans rien supprimer -->
            <a class="btn btn-annuler" href="index.php">Annuler</a>
        </div>
    </form>
</div>
</body>
</html>
