# User Flow — Page d'accueil du Blog des Lauréats

## 1. Objectif

Définir le parcours des utilisateurs sur la page d'accueil du Blog des Lauréats afin de faciliter la découverte, la recherche et la lecture des articles.

## 2. Acteurs et objectifs

| Acteur | Objectif |
|---|---|
| Youssef (Lauréat) | Consulter les articles et partager son expérience. |
| Sara (Étudiante) | Trouver des conseils et découvrir les expériences des lauréats. |
| Visiteur | Découvrir le blog et lire les articles sans connexion. |

## 3. Diagramme User Flow

```mermaid
flowchart TD
    A([Début]) --> B[Accès à la page d'accueil /]
    B --> C[Afficher la Navbar]
    C --> D[Afficher la Hero Section]
    D --> E{Action utilisateur}

    E -->|Espace Lauréat| F[Page Login /login]
    F --> G([Connexion])

    E -->|Découvrir les articles| H[Afficher les articles]
    H --> I[Choisir une catégorie ou rechercher]
    
    I --> J[Filtrer les articles]
    J --> K{Articles trouvés ?}

    K -->|Non| L[Afficher état vide]
    L --> M[Réinitialiser les filtres]
    M --> H

    K -->|Oui| N[Afficher les cartes d'articles]
    N --> O{Action utilisateur}

    O -->|Lire rapidement| P[Ouvrir une modale]
    O -->|Voir le détail| Q[Ouvrir la fiche article]
    O -->|Voir le lauréat| R[Ouvrir la fiche lauréat]
    O -->|Continuer| S{Autres articles ?}

    S -->|Oui| T[Pagination]
    T --> N
    S -->|Non| U([Fin])

    P --> V{Continuer la lecture ?}
    V -->|Oui| Q
    V -->|Non| N

    Q --> U
    R --> U

    H --> W{Erreur de chargement ?}
    W -->|Oui| X[Afficher un message d'erreur]
    X --> Y[Réessayer]
    Y --> H
    W -->|Non| I
```

## 4. Description des étapes

### 4.1 Navbar (Navigation)
- Logo : retour à la page d'accueil.
- Accueil : accéder à la page principale.
- Espace Lauréat : accéder à `/login`.
- Navigation simple et accessible.

### 4.2 Hero Section
- Présenter le Blog des Lauréats.
- Afficher un titre et une description.
- Encourager les visiteurs à découvrir les expériences et les réussites des lauréats.

### 4.3 Filtres et recherche
- Filtrer les articles par catégorie.
- Rechercher un article par mot-clé ou titre.
- Actualiser la liste selon les critères sélectionnés.

### 4.4 Cartes d'articles
Chaque carte affiche :
- Image de couverture.
- Titre de l'article.
- Résumé.
- Nom du lauréat.
- Catégorie.
- Bouton pour lire l'article.

### 4.5 Lecture
L'utilisateur peut :
- Ouvrir une modale pour une lecture rapide.
- Accéder à la fiche complète de l'article.
- Consulter la fiche du lauréat pour découvrir son profil.

### 4.6 Pagination
- Afficher les articles par pages.
- Permettre de passer à la page suivante ou précédente.
- Conserver les filtres et la recherche pendant la navigation.

## 5. Cas particuliers et cas limites

| Situation | Comportement attendu |
|---|---|
| Aucun article trouvé | Afficher un message « Aucun article trouvé ». |
| Aucun filtre sélectionné | Afficher tous les articles. |
| Erreur de chargement | Afficher un message d'erreur et un bouton Réessayer. |
| Navigation mobile | Adapter la Navbar, les filtres et les cartes aux petits écrans. |
| Recherche vide | Afficher la liste complète des articles. |
| Article indisponible | Afficher un message informatif. |

## 6. Responsive Design

- **Desktop :** Navbar complète, filtres visibles et cartes en plusieurs colonnes.
- **Tablette :** Adapter le nombre de colonnes et l'espacement.
- **Mobile :** Menu hamburger, filtres adaptés et cartes en une seule colonne.

## 7. Résultat attendu

Le parcours permet à Youssef, Sara et aux visiteurs de découvrir facilement les articles, de rechercher du contenu, de consulter les profils des lauréats et d'accéder à l'espace de connexion.

Le User Flow sert de base à la création de la maquette de la page d'accueil du Blog des Lauréats.
