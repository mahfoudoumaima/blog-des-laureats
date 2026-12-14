# Atelier Scrum — Créer, estimer et ordonner le Product Backlog

## 1. Présentation

**Projet :** Plateforme de gestion et vente de produits.

**Objectif :** Développer une application web responsive permettant aux clients de consulter les produits, découvrir les catégories et effectuer des achats en ligne. L’administrateur gère également le catalogue.

## 2. Organisation par Epics

Un Epic regroupe plusieurs User Stories liées à une même fonctionnalité.

| ID | Epic | Description |
|---|---|---|
| E01 | Consultation des produits | Découvrir les produits et leurs catégories. |
| E02 | Gestion des comptes | Créer un compte et se connecter. |
| E03 | Gestion du panier et des commandes | Préparer et confirmer les achats. |
| E04 | Administration du catalogue | Gérer les produits et les catégories. |

## 3. Product Backlog

Le Product Backlog est une liste ordonnée des besoins du produit, gérée et priorisée par le Product Owner.

| ID | Epic | User Story | Valeur métier | SP | MoSCoW |
|---|---|---|---|---:|---|
| US01 | E01 | En tant que client, je veux consulter les produits pour découvrir les articles disponibles. | Découverte | 2 | Must |
| US02 | E01 | En tant que client, je veux consulter les catégories pour faciliter ma navigation. | Organisation | 2 | Must |
| US03 | E01 | En tant que client, je veux voir les détails d’un produit pour prendre une décision. | Décision | 2 | Must |
| US04 | E01 | En tant que client, je veux rechercher un produit pour le trouver rapidement. | Gain de temps | 3 | Could |
| US05 | E02 | En tant que client, je veux créer un compte pour accéder à mon espace personnel. | Fidélisation | 5 | Should |
| US06 | E02 | En tant que client, je veux me connecter pour accéder à mon compte de façon sécurisée. | Sécurité | 3 | Should |
| US07 | E03 | En tant que client, je veux ajouter un produit au panier pour préparer mon achat. | Vente | 5 | Must |
| US08 | E03 | En tant que client, je veux modifier les quantités du panier pour adapter ma commande. | Flexibilité | 3 | Should |
| US09 | E03 | En tant que client, je veux confirmer ma commande pour finaliser mon achat. | Chiffre d’affaires | 8 | Could |
| US10 | E04 | En tant qu’administrateur, je veux gérer les produits pour maintenir le catalogue à jour. | Catalogue | 5 | Should |

## 4. Estimation en Story Points

Les Story Points évaluent l’effort relatif : complexité, incertitude et travail nécessaire. Ils ne représentent pas une durée.

**Échelle Fibonacci :** 1 — 2 — 3 — 5 — 8 — 13.

- **2 SP — faible :** US01, US02, US03.
- **3 SP — moyenne :** US04, US06, US08.
- **5 SP — élevée :** US05, US07, US10.
- **8 SP — très élevée :** US09.

## 5. Priorisation MoSCoW

- **Must Have :** US01, US02, US03, US07 — fonctions essentielles.
- **Should Have :** US05, US06, US08, US10 — fonctions importantes.
- **Could Have :** US04, US09 — fonctions utiles mais facultatives.
- **Won’t Have :** fonctions reportées à une version future.

## 6. MVP et Sprint 1

Le MVP contient les fonctions indispensables : consulter les produits, consulter les catégories, voir les détails et ajouter un produit au panier.

**Sprint 1 :** US01, US02 et US03.

**Estimation totale :** 6 Story Points.

Ce Sprint construit d’abord le catalogue et la navigation avant les autres fonctionnalités.

## 7. Definition of Ready (DoR)

Une User Story est prête lorsqu’elle présente un besoin clair, une valeur métier identifiée, des critères d’acceptation, une estimation, des dépendances identifiées et, si nécessaire, des maquettes.

## 8. Definition of Done (DoD)

Une User Story est terminée lorsque le développement est réalisé, les critères sont respectés, les tests fonctionnels réussis, aucun bug bloquant présent, le code conforme aux conventions et l’affichage adapté aux ordinateurs et mobiles.

## 9. Conclusion

Le Product Backlog organise les besoins en Epics et User Stories. Les Story Points estiment l’effort et MoSCoW ordonne les priorités. Cette organisation permet de définir un MVP clair et de développer progressivement le produit selon la démarche Scrum.
