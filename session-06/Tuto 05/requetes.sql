-- Requête SQL : Extraction des articles avec jointure sur les catégories
-- Projet : Blog Personnel N1

USE blog_n1;

SELECT 
    a.*, 
    c.libelle AS categorie_libelle, 
    c.couleur AS categorie_couleur
FROM articles a
JOIN categories c ON a.categorie_id = c.id
ORDER BY a.date_creation DESC
LIMIT 6;