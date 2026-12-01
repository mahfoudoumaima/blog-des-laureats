# Fiche Technique — Sprint Planning & Execution
## 1. Objectif
Planifier un Sprint d'une semaine, sélectionner les User Stories, les découper en tâches et suivre leur avancement.
## 2. Sprint Goal
Permettre aux utilisateurs de créer et gérer leurs projets : développement du CRUD.
## 3. Sprint Backlog

| User Story | Priorité | Estimation |
|---|---|---:|
| Créer un projet | Must Have | 6 h |
| Consulter les projets | Must Have | 7 h |
| Modifier un projet | Should Have | 5 h |

## 4. Découpage en tâches

**Créer un projet :** table (1 h), formulaire (2 h), API (2 h), tests (1 h).

**Consulter les projets :** API (2 h), interface (2 h), affichage dynamique (2 h), tests (1 h).

**Modifier un projet :** formulaire (2 h), API (2 h), tests (1 h).

## 5. Tableau Kanban

| À faire | En cours | Terminé |
|---|---|---|
| Formulaire de modification | API de création | Table Projects |
| API de modification | | Interface de liste |

**Règle WIP :** maximum 2 tâches en cours simultanément.

## 6. Daily Scrum

Réunion quotidienne limitée à 15 minutes :

1. Qu'ai-je réalisé hier ?
2. Que vais-je réaliser aujourd'hui ?
3. Quels obstacles me bloquent ?

**Exemple de blocage :** l'API ne retourne pas les projets.

**Solution :** vérifier la requête SQL, la connexion à la base de données et corriger l'erreur.

## 7. Organisation du Sprint

- **Planning :** définir le Sprint Goal et sélectionner les User Stories.
- **Développement :** réaliser les tâches techniques.
- **Daily Scrum :** suivre l'avancement et supprimer les obstacles.
- **Review :** présenter les fonctionnalités réalisées.
- **Retrospective :** identifier les améliorations.

## 8. Incrément attendu

À la fin du Sprint :

- créer un projet,
- consulter la liste des projets,
- modifier un projet.

Toutes les fonctionnalités doivent être testées et fonctionnelles.

## 9. Conclusion

Le Sprint Planning organise le travail, répartit les tâches et permet un suivi efficace avec Scrum et Kanban.
