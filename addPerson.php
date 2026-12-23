<?php
/*
 * addPerson.php : ajoute une personne à $persons (stocké en session)
 * puis redirige vers index.php.
 */
session_start();   // slide XX : sessions

// Accès uniquement via le formulaire (POST) (slide XX : $_POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Récupération des champs du formulaire
$nom    = trim($_POST["nom"]    ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$points = $_POST["points"] ?? "";

// Validation (slide XX : conditions)
if ($nom === "" || $prenom === "" || !is_numeric($points)) {
    $_SESSION["erreur"] = "Données invalides : remplissez tous les champs (points numériques).";
    header("Location: formAdd.php");
    exit;
}

// Si la session est vide, on laisse index.php créer le tableau initial d'abord
if (!isset($_SESSION["persons"])) {
    header("Location: index.php");
    exit;
}

// Ajout d'une nouvelle ligne à la fin du tableau (slide XX : tableaux)
$_SESSION["persons"][] = ["nom" => $nom, "prenom" => $prenom, "points" => $points + 0];

// Redirection vers l'accueil (slide XX : header)
header("Location: index.php");
exit;
