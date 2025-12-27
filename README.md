# TP 3 – Les formulaires en Symfony

## Objectif
Réaliser une page produit avec un formulaire Symfony en utilisant Twig,
les Form Types et Bootstrap.

## Outils utilisés
- Symfony 7
- PHP 8.3
- Twig
- Symfony Form
- Bootstrap 5.3

## Étapes réalisées

1. Création du projet Symfony avec la commande :
   symfony new tp3-formulaire --webapp

2. Création d’un contrôleur ProductController
   - Route : /product
   - Affichage de la page produit

3. Installation de Twig et affichage du template
   - Utilisation de Twig pour séparer la vue du contrôleur

4. Création du formulaire avec ProductType
   - Champs : quantité et couleur
   - Utilisation de Symfony Form

5. Affichage du formulaire dans la page produit
   - Utilisation de form_start, form_widget et form_end

6. Test du formulaire dans le navigateur

## Résultat
Une page produit fonctionnelle accessible via :
http://127.0.0.1:8000/product

Le formulaire est affiché et peut être soumis.

## Auteur
Abdelhamid Bouyaknifen  
EHEI – Génie Informatique  
Année universitaire 2025/2026
