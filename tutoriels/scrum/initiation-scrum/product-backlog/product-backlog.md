# Atelier Scrum — Créer, estimer et ordonner le Product Backlog

## 1. Présentation
**Projet :** Plateforme de gestion et vente de produits.
**Objectif :** Application web responsive permettant aux clients de consulter et acheter facilement des produits organisés par catégories.

## 2. Product Backlog
Le Product Backlog est la liste priorisée des besoins à réaliser. Le Product Owner en assure l'organisation et la priorisation.

| ID | User Story | Valeur métier | Points | Priorité |
|---|---|---|---:|---|
| US01 | Client — consulter les produits | Découvrir les articles | 2 | Must |
| US02 | Client — consulter les catégories | Faciliter la navigation | 2 | Must |
| US03 | Client — voir les détails d'un produit | Aider à la décision | 2 | Must |
| US04 | Client — rechercher un produit | Gagner du temps | 3 | Should |
| US05 | Client — créer un compte | Fidéliser les clients | 5 | Should |
| US06 | Client — se connecter | Sécuriser l'accès | 3 | Should |
| US07 | Client — ajouter au panier | Faciliter l'achat | 5 | Must |
| US08 | Client — modifier les quantités | Gérer les achats | 3 | Should |
| US09 | Client — confirmer sa commande | Réaliser une vente | 8 | Won't |
| US10 | Administrateur — gérer les produits | Maintenir le catalogue | 5 | Could |

## 3. Estimation
Les Story Points suivent Fibonacci : **1 — 2 — 3 — 5 — 8 — 13**. Ils mesurent un effort relatif, pas une durée en heures.
- Faible : 2 points — US01, US02, US03.
- Moyenne : 3 ou 5 points — US04, US06, US07, US08, US10.
- Élevée : 8 points — US09.

## 4. Priorisation MoSCoW
- **Must :** US01, US02, US03, US07 — indispensables.
- **Should :** US04, US05, US06, US08 — importantes.
- **Could :** US10 — facultative.
- **Won't :** US09 — reportée à une version ultérieure.

## 5. MVP et Sprint 1
Le MVP contient les fonctionnalités essentielles : consulter les produits et catégories, voir les détails et ajouter au panier.
**Sprint 1 :** US01, US02, US03 et US07 — **11 SP**.

## 6. Definition of Ready
Avant le développement : besoin clair, critères d'acceptation définis, valeur connue, estimation réalisée, dépendances identifiées et maquettes disponibles si nécessaires.

## 7. Definition of Done
Une User Story est terminée lorsque le développement, les validations et les tests sont réussis, sans bug bloquant, avec code relu, fonctionnement desktop/mobile et documentation mise à jour.

## 8. Conclusion
Le backlog organise la valeur métier, les Story Points évaluent l'effort, MoSCoW fixe les priorités et le MVP livre progressivement un produit utile. La DoR vérifie la préparation des besoins et la DoD garantit leur qualité.
