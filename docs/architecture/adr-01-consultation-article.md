# ADR-01 — Architecture MVC + Couche Service pour la consultation d'un article

## 1. Contexte

Dans le cadre du Sprint 1 (US-01), nous devons développer la fonctionnalité de consultation d'un article.

L'utilisation d'un Contrôleur contenant toutes les requêtes à la base de données et toute la logique métier peut rendre le code difficile à maintenir, à tester et à faire évoluer.

Nous avons donc besoin d'une architecture qui sépare clairement les responsabilités de chaque partie de l'application.

## 2. Décision

Nous choisissons d'adopter une architecture **MVC + Couche Service**.

Cette architecture conserve les trois composants MVC (Modèle, Vue et Contrôleur) et ajoute une couche Service entre le Contrôleur et le Modèle.

### Schéma de l'architecture

```mermaid
flowchart LR
    U[Utilisateur / Navigateur] --> C[Contrôleur]
    C --> S[Couche Service]
    S --> M[Modèle]
    M --> DB[(Base de données)]
    C --> V[Vue HTML]
    V --> U
```

### Responsabilités des couches

- **Contrôleur (Controller) :** reçoit les requêtes de l'utilisateur, appelle le Service et retourne la Vue.
- **Couche Service (Service) :** contient la logique métier et les règles de traitement des articles.
- **Modèle (Model) :** gère l'accès aux données et les interactions avec la base de données.
- **Vue (View) :** affiche les informations de l'article à l'utilisateur.
- **Base de données :** stocke les informations des articles.

Le Contrôleur reste mince (*Thin Controller*) : il délègue les traitements au Service au lieu de contenir toute la logique métier.

## 3. Conséquences

### Avantages

- Séparation claire des responsabilités.
- Contrôleurs plus simples et plus lisibles.
- Logique métier centralisée dans la couche Service.
- Code plus facile à tester et à maintenir.
- Architecture plus facile à faire évoluer.

### Limites

- Ajout de fichiers Service supplémentaires.
- Organisation légèrement plus complexe pour les fonctionnalités simples.
- Nécessite de respecter les responsabilités de chaque couche.

## 4. Statut

**Accepté** — Cette architecture sera utilisée pour développer la fonctionnalité de consultation d'un article dans le Sprint 1.