---
marp: true
theme: default
paginate: true
size: 16:9
title: Sprint Planning &amp; Execution
---

<!-- _class: lead -->
<!-- _paginate: skip -->
<div class="logo-bar">
  <img src="../comprendre-scrum/images/logo-ofppt.png" height="95" alt="Logo OFPPT">
  <img src="../comprendre-scrum/images/logo-solicode.png" height="75" alt="Logo SoliCode">
</div>

# Sprint Planning &amp; Execution

## Planifier, découper et piloter un Sprint

### Projet : Gestion de projets

- **Encadré par** : ES-SARRAJ FOUAD
- **Présenté par** : Oumaima Mahfoud
- **Formation** : SoliCode — Module Initiation à Scrum

---

# Introduction

Après avoir constitué et priorisé le Product Backlog, l’équipe prépare un Sprint pour livrer les fonctionnalités essentielles.


---

# Plan de la présentation

1. Présenter le Sprint Goal.
2. Construire le Sprint Backlog.
3. Découper les User Stories en tâches.
4. Organiser le travail avec Kanban.
5. Suivre l’avancement avec le Daily Scrum.
6. Présenter l’incrément attendu.

---

# Sprint Backlog

| User Story | Priorité | Estimation |
|---|---|---:|
| Créer un projet | Must Have | 6 h |
| Consulter les projets | Must Have | 7 h |
| Modifier un projet | Should Have | 5 h |

**Total estimé : 18 heures**

Le Sprint Backlog contient les éléments sélectionnés dans le Product Backlog pour atteindre le Sprint Goal.

---

# US01 — Créer un projet

### Tâches techniques

- Créer la table `Projects` : 1 h.
- Créer le formulaire : 2 h.
- Développer l’API : 2 h.
- Tester la création : 1 h.

**Total : 6 heures**

Chaque tâche doit être suffisamment petite pour être réalisée et vérifiée pendant le Sprint.

---

# US02 — Consulter les projets

### Tâches techniques

- Développer l’API de récupération : 2 h.
- Créer l’interface de liste : 2 h.
- Afficher les données dynamiquement : 2 h.
- Tester l’affichage : 1 h.

**Total : 7 heures**

---

# US03 — Modifier un projet

### Tâches techniques

- Créer le formulaire de modification : 2 h.
- Développer l’API de modification : 2 h.
- Tester la modification : 1 h.

**Total : 5 heures**

**Règle :** une micro-tâche dure idéalement entre 1 et 3 heures.

---

# Tableau Kanban

| À faire | En cours | Terminé |
|---|---|---|
| Formulaire de modification | API de création | Table Projects |
| API de modification | | Interface de liste |

### Règle WIP

Le nombre maximal de tâches en cours est limité à **2**.

**Objectif :** éviter les interruptions et terminer le travail commencé.

---

# Daily Scrum

Réunion quotidienne limitée à **15 minutes**.

### Les 3 questions

1. Qu’ai-je réalisé hier ?
2. Que vais-je réaliser aujourd’hui ?
3. Quels obstacles me bloquent ?

**Rôle :** suivre l’avancement et ajuster le plan du Sprint.

---

# Exemple de blocage

**Problème :** l’API ne retourne pas la liste des projets.

### Solution

- Vérifier la requête SQL.
- Vérifier la connexion à la base de données.
- Corriger l’erreur.
- Tester à nouveau.

**Résultat :** l’API retourne correctement les projets.

---

# Organisation du Sprint

| Étape | Objectif |
|---|---|
| Planning | Définir l’objectif et sélectionner les tâches |
| Développement | Réaliser les fonctionnalités |
| Daily Scrum | Suivre l’avancement |
| Review | Présenter le résultat |
| Retrospective | Identifier les améliorations |

---

# Incrément attendu

À la fin du Sprint, l’utilisateur pourra :

- Créer un projet.
- Consulter la liste des projets.
- Modifier un projet.

**Résultat :** un CRUD partiellement fonctionnel, testé et validé.

---

<!-- _class: lead -->

# À retenir

Le Sprint Planning permet de :

- transformer le backlog en travail réalisable ;
- donner une direction claire à l’équipe ;
- rendre l’avancement visible avec Kanban ;
- identifier rapidement les obstacles ;
- livrer un incrément fonctionnel à la fin du Sprint.

**Merci pour votre attention !**