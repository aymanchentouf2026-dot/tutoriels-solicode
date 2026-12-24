<?php

// Contrôleur de la page d'accueil connecté à MySQL via PDO
require_once 'db.php';

// 1. Récupération des articles récents avec les données de catégorie
$sql = "
    SELECT a.*,
           c.libelle AS categorie_libelle,
           c.couleur AS categorie_couleur
    FROM articles a
    JOIN categories c ON a.categorie_id = c.id
    ORDER BY a.date_creation DESC
    LIMIT 6
";

$stmt = $pdo->query($sql);
$articles = $stmt->fetchAll();

// 2. Récupération de la liste des catégories pour la navigation
$stmtCategories = $pdo->query(
    "SELECT * FROM categories ORDER BY libelle ASC"
);

$categories = $stmtCategories->fetchAll();

// 3. Délégation de l'affichage à la vue
require 'index-template.php';
?>
