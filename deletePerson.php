<?php
/*
 * deletePerson.php : supprime la ligne dont le numéro (N°) est donné,
 * puis redirige vers index.php.
 */
session_start();   // slide XX : sessions

// Accès uniquement via le formulaire (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupération de l'id saisi (numéro de ligne affiché dans la colonne N°)
$id = $_POST["id"] ?? "";

// Validation : entier positif existant dans le tableau (slide XX : conditions)
$persons = $_SESSION["persons"] ?? [];
if (!ctype_digit((string)$id) || (int)$id < 1 || (int)$id > count($persons)) {
    $_SESSION["erreur"] = "ID invalide : choisissez un numéro entre 1 et " . count($persons) . ".";
    header("Location: formDelete.php");
    exit;
}

// Suppression de la ligne (l'indice vaut id - 1) (slide XX : unset)
unset($persons[(int)$id - 1]);

// array_values ré-indexe le tableau : les numéros se recalculent (1, 2, 3...) (slide XX : fonctions sur tableaux)
$_SESSION["persons"] = array_values($persons);

// Redirection vers l'accueil
header("Location: index.php");
exit;
