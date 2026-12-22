# Sprint 1 — Lire un article publié

## 1. Informations générales

- **Projet :** Blog des Lauréats
- **Sprint :** Sprint 1
- **User Story :** US-01 — Lire un article
- **Epic :** Epic 1
- **Estimation :** 2 Story Points
- **Niveau d'encadrement :** Découvrir (Imiter)

## 2. Sprint Goal

Permettre à un lecteur de consulter un article publié complet afin de découvrir les conseils d'un lauréat.

La fonctionnalité sera développée avec Laravel en utilisant une architecture MVC avec une couche Service.

## 3. User Story — US-01

En tant que lecteur, je veux lire un article publié complet afin de découvrir les conseils d'un lauréat.

### Critères d'acceptation

- Un lecteur peut accéder à la page de détail d'un article publié.
- Le titre de l'article est affiché.
- Le contenu complet de l'article est affiché.
- Le nom de l'auteur est affiché.
- Un article inexistant retourne une erreur 404.
- Un article non publié n'est pas accessible.

## 4. Découpage technique et Issues

### A. Conception

- [ ] Créer les diagrammes UML nécessaires à US-01.
- [ ] Rédiger ADR-01 pour justifier l'architecture MVC + Service.

### B. Base de données

- [ ] Créer la migration de la table articles.
- [ ] Créer le modèle Article.
- [ ] Créer ArticleFactory et ArticleSeeder.

### C. Back-end

- [ ] Créer ArticleService pour récupérer les articles publiés.
- [ ] Créer ArticleController et la route de consultation.

### D. Front-end

- [ ] Créer le layout Blade.
- [ ] Créer la page de détail d'un article.

### E. Tests

- [ ] Créer les tests unitaires du ArticleService.
- [ ] Créer les tests Feature de consultation d'un article.

### F. Clôture

- [ ] Vérifier la Definition of Done.
- [ ] Préparer la Sprint Review 1.
- [ ] Réaliser la Sprint Retrospective 1.

## 5. Tableau de suivi des Issues

| Tâches techniques regroupées | Issue GitHub | Message de commit |
|---|---|---|
| Diagrammes UML et ADR-01 | #1 | `docs: add UML and ADR-01, Closes #1` |
| Migration articles + Modèle Article + Factory et Seeder | #2 | `feat(database): create articles migration, model, factory and seeder, Closes #2` |
| ArticleService | #3 | `feat(service): implement ArticleService, Closes #3` |
| Controller et route | #4 | `feat(backend): add article controller and route, Closes #4` |
| Layout Blade + Page détail article | #5 | `feat(frontend): create main Blade layout and article detail page, Closes #5` |
| Tests unitaires + Tests Feature | #6 | `test: add ArticleService unit tests and article consultation tests, Closes #6` |
| Contrôle DoD + Sprint Review + Rétrospective | #7 | `docs: validate DoD, prepare Sprint Review and document Retrospective, Closes #7` |


## 6. Definition of Done (DoD)

Une tâche est considérée comme terminée lorsque :

- Le développement respecte l'architecture définie.
- Le code est fonctionnel.
- Les tests automatiques passent.
- Les règles de validation et de sécurité sont respectées.
- La fonctionnalité est vérifiée dans le navigateur.
- Le code est enregistré et publié sur GitHub.
- Le commit correspondant ferme l'Issue avec `Closes #X`.

Le Sprint 1 est terminé lorsque les critères d'acceptation de US-01 sont respectés et que la fonctionnalité est validée lors de la Sprint Review.