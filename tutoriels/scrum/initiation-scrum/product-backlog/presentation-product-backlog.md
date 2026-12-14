---
marp: true
theme: default
paginate: true
size: 16:9
title: Créer, estimer et ordonner le Product Backlog
---

<!-- _class: lead -->
<!-- _paginate: skip -->
<div class="logo-bar">
  <img src="../comprendre-scrum/images/logo-ofppt.png" height="95" alt="Logo OFPPT">
  <img src="../comprendre-scrum/images/logo-solicode.png" height="75" alt="Logo SoliCode">
</div>

# Créer, estimer et ordonner le Product Backlog

## Atelier Scrum — Plateforme de gestion et vente de produits

- **Encadré par** : ES-SARRAJ FOUAD
- **Présenté par** : Oumaima Mahfoud
- **Formation** : SoliCode — Module Initiation à Scrum

---

# Introduction

La gestion du travail Scrum commence par l’organisation des besoins du produit.

Dans cet atelier, nous allons apprendre à :

- Transformer les besoins utilisateurs en User Stories.
- Estimer l’effort nécessaire avec les Story Points.
- Prioriser les fonctionnalités selon leur valeur métier.
- Préparer le MVP et le premier Sprint.

---

# Plan de la présentation

1. Présenter le projet.
2. Construire le Product Backlog.
3. Rédiger les User Stories.
4. Estimer l’effort avec les Story Points.
5. Prioriser les besoins avec MoSCoW.
6. Définir le MVP et le Sprint 1.
7. Présenter la DoR et la DoD.

---

# Présentation du projet

**Nom :** Plateforme de gestion et vente de produits.

**Besoin :** permettre aux clients de consulter, rechercher et acheter facilement des produits.

**Objectif produit :** proposer une application web responsive organisée par catégories.

**Responsable du backlog :** le Product Owner organise les besoins selon leur valeur métier.

---

# Qu’est-ce qu’un Product Backlog ?

Le Product Backlog est une liste évolutive des fonctionnalités nécessaires au produit.

## Propriétés

- Organisée par priorité.
- Maintenue par le Product Owner.
- Estimée et affinée avec l’équipe.
- Évolutive selon les retours utilisateurs.

## Structure des User Stories

> En tant que [utilisateur], je veux [besoin], afin de [valeur métier].

---

# User Stories — Découvrir les produits

| ID | Besoin utilisateur | Valeur métier |
|---|---|---|
| **US01** | Consulter les produits | Découvrir les articles |
| **US02** | Consulter les catégories | Faciliter la navigation |
| **US03** | Voir les détails d’un produit | Aider à la décision |
| **US04** | Rechercher un produit | Gagner du temps |

Ces User Stories constituent le parcours principal de découverte du catalogue.

---

# User Stories — Compte et achat

| ID | Besoin utilisateur | Valeur métier |
|---|---|---|
| **US05** | Créer un compte | Fidéliser les clients |
| **US06** | Se connecter | Sécuriser l’accès |
| **US07** | Ajouter un produit au panier | Faciliter l’achat |
| **US08** | Modifier les quantités | Gérer les achats |
| **US09** | Confirmer une commande | Réaliser une vente |

**US10 :** permettre à l’administrateur de gérer les produits du catalogue.

---

# Estimation en Story Points

Les Story Points mesurent un effort relatif : complexité, incertitude et travail nécessaire.

**Échelle utilisée :** Fibonacci — 1, 2, 3, 5, 8, 13.

| Niveau | Story Points | User Stories |
|---|---:|---|
| Faible | 2 | US01, US02, US03 |
| Moyenne | 3 ou 5 | US04, US05, US06, US07, US08, US10 |
| Élevée | 8 | US09 |

Les Story Points ne représentent pas directement des heures de travail.

---

# Priorisation avec MoSCoW

La méthode MoSCoW permet de distinguer l’essentiel du souhaitable.

- **Must Have :** US01, US02, US03, US07.
- **Should Have :** US04, US05, US06, US08.
- **Could Have :** US10 — gestion du catalogue.
- **Won’t Have :** US09 — confirmation de commande reportée.

## Justification

La priorité est donnée aux fonctions permettant de découvrir les produits et de préparer un achat.

---

# MVP — Minimum Viable Product

Le MVP contient uniquement les fonctions indispensables à une première utilisation utile.

## Fonctionnalités retenues

- Consulter les produits.
- Consulter les catégories.
- Voir les détails d’un produit.
- Ajouter un produit au panier.

**Objectif :** permettre aux clients de découvrir les produits et préparer leurs achats.

---

# Sprint 1

Le Sprint 1 réalise le premier catalogue fonctionnel avec un panier.

| User Story | Story Points |
|---|---:|
| US01 — Consulter les produits | 2 |
| US02 — Consulter les catégories | 2 |
| US03 — Voir les détails | 2 |
| US07 — Ajouter au panier | 5 |
| **Total** | **11 SP** |

---

# Definition of Ready — DoR

Une User Story doit être prête avant son intégration au Sprint.

- Besoin clairement rédigé.
- Utilisateur et valeur métier identifiés.
- Critères d’acceptation définis.
- Estimation réalisée.
- Dépendances techniques identifiées.
- Maquettes disponibles si nécessaires.

**Règle :** aucune User Story n’entre dans le Sprint sans remplir ces conditions.

---

# Definition of Done — DoD

Une User Story est terminée lorsque tous les critères suivants sont satisfaits :

- Développement terminé et validations fonctionnelles.
- Conventions du projet respectées.
- Tests réalisés avec succès.
- Aucun bug bloquant.
- Code relu et validé.
- Fonctionnement sur ordinateur et mobile.
- Documentation nécessaire mise à jour.

**Résultat :** un incrément utilisable, vérifié et documenté.

---

<!-- _class: lead -->

# À retenir

Le Product Backlog transforme les besoins en travail priorisé :

- Les **User Stories** expriment la valeur utilisateur.
- Les **Story Points** évaluent l’effort relatif.
- **MoSCoW** distingue les besoins essentiels.
- Le **MVP** livre rapidement une valeur utile.
- La **DoR** prépare le travail et la **DoD** garantit sa qualité.

**Merci pour votre attention !**
