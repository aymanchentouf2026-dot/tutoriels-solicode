
<?php

// 1. Connexion à la base de données
require_once 'db.php';

// 2. Récupération des articles avec leurs catégories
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

// 3. Récupération des catégories
$stmtCategories = $pdo->query(
    "SELECT * FROM categories ORDER BY libelle ASC"
);

$categories = $stmtCategories->fetchAll();

// 4. Affichage de la vue
require 'index-template.php';
