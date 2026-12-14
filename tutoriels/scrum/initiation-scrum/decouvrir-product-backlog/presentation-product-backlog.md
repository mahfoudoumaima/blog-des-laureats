﻿---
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

Dans cet atelier, nous allons :

- Transformer les besoins utilisateurs en User Stories.
- Organiser les besoins en Epics.
- Estimer l’effort avec les Story Points.
- Prioriser les fonctionnalités avec MoSCoW.
- Définir le MVP et le Sprint 1.

---

# Présentation du projet

**Projet :** Plateforme de gestion et vente de produits.

**Objectif :** permettre aux clients de consulter les produits, découvrir les catégories et effectuer des achats en ligne.

**Administration :** l’administrateur peut gérer le catalogue de produits.

**Responsable du backlog :** le Product Owner maintient et ordonne les besoins selon leur valeur métier.

---

# Organisation en Epics

Un Epic regroupe plusieurs User Stories liées à une même fonctionnalité.

| ID | Epic | Besoin principal |
|---|---|---|
| E01 | Consultation des produits | Découvrir les produits et catégories |
| E02 | Gestion des comptes | Créer un compte et se connecter |
| E03 | Panier et commandes | Préparer et confirmer les achats |
| E04 | Administration du catalogue | Gérer les produits et catégories |

---

# Qu’est-ce qu’un Product Backlog ?

Le Product Backlog est une liste évolutive et ordonnée de tous les besoins du produit.

## Principes

- Maintenue par le Product Owner.
- Estimée et affinée avec l’équipe.
- Priorisée selon la valeur métier.
- Mise à jour selon les retours utilisateurs.

## Structure d’une User Story

> En tant que [utilisateur], je veux [besoin], afin de [valeur métier].

---

# Product Backlog — Découverte

| ID | Epic | Besoin utilisateur | Valeur métier | SP | Priorité |
|---|---|---|---|---:|---|
| US01 | E01 | Consulter les produits | Découvrir les articles | 2 | Must |
| US02 | E01 | Consulter les catégories | Faciliter la navigation | 2 | Must |
| US03 | E01 | Voir les détails d’un produit | Aider à la décision | 2 | Must |
| US04 | E01 | Rechercher un produit | Gagner du temps | 3 | Could |

Ces User Stories constituent le parcours principal de découverte du catalogue.

---

# Product Backlog — Compte et achat

| ID | Epic | Besoin utilisateur | Valeur métier | SP | Priorité |
|---|---|---|---|---:|---|
| US05 | E02 | Créer un compte | Fidélisation | 5 | Should |
| US06 | E02 | Se connecter | Sécuriser l’accès | 3 | Should |
| US07 | E03 | Ajouter un produit au panier | Préparer l’achat | 5 | Must |
| US08 | E03 | Modifier les quantités | Adapter la commande | 3 | Should |
| US09 | E03 | Confirmer une commande | Réaliser une vente | 8 | Could |

**US10 :** l’administrateur peut ajouter, modifier et supprimer des produits — 5 SP — Should Have.

---

# Estimation en Story Points

Les Story Points évaluent un effort relatif : complexité, incertitude et travail nécessaire.

**Échelle utilisée :** Fibonacci — 1, 2, 3, 5, 8, 13.

| Niveau | Story Points | User Stories |
|---|---:|---|
| Faible | 2 | US01, US02, US03 |
| Moyenne | 3 | US04, US06, US08 |
| Élevée | 5 | US05, US07, US10 |
| Très élevée | 8 | US09 |

Les Story Points ne représentent pas directement des heures de travail.

---

# Priorisation avec MoSCoW

La méthode MoSCoW distingue l’essentiel du souhaitable.

- **Must Have :** US01, US02, US03, US07.
- **Should Have :** US05, US06, US08, US10.
- **Could Have :** US04, US09.
- **Won’t Have :** fonctionnalités reportées à une version future.

La priorité est donnée aux fonctions permettant de découvrir les produits et préparer un achat.

---

# MVP — Minimum Viable Product

Le MVP contient les fonctions indispensables à une première utilisation utile.

## Fonctionnalités retenues

- Consulter les produits.
- Consulter les catégories.
- Voir les détails d’un produit.
- Ajouter un produit au panier.

**Objectif :** permettre aux clients de découvrir les produits et préparer leurs achats.

---

# Sprint 1

Le premier Sprint construit d’abord le catalogue et la navigation.

| User Story | Besoin | Story Points |
|---|---|---:|
| US01 | Consulter les produits | 2 |
| US02 | Consulter les catégories | 2 |
| US03 | Voir les détails d’un produit | 2 |
| **Total** | | **6 SP** |

Cette base précède progressivement l’intégration du panier et des autres fonctionnalités.

---

# Definition of Ready — DoR

Une User Story est prête avant son intégration au Sprint lorsqu’elle :

- Présente un besoin clair et compréhensible.
- Identifie la valeur métier.
- Définit des critères d’acceptation.
- Est estimée en Story Points.
- Identifie ses dépendances.
- Dispose de maquettes si nécessaire.

---

# Definition of Done — DoD

Une User Story est terminée lorsque :

- Le développement est réalisé.
- Les critères d’acceptation sont respectés.
- Les tests fonctionnels sont réussis.
- Aucun bug bloquant n’est présent.
- Le code respecte les conventions du projet.
- L’affichage est adapté aux ordinateurs et aux mobiles.
- La documentation nécessaire est mise à jour.

---

<!-- _class: lead -->

# À retenir

Le Product Backlog transforme les besoins en travail priorisé :

- Les **Epics** regroupent les besoins liés.
- Les **User Stories** expriment la valeur utilisateur.
- Les **Story Points** évaluent l’effort relatif.
- **MoSCoW** distingue les besoins essentiels.
- Le **MVP** livre rapidement une valeur utile.
- La **DoR** prépare le travail et la **DoD** garantit sa qualité.

**Merci pour votre attention !**
