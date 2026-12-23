# Diagramme de classes statique — Itération 1

## 1. Objectif

Modéliser la structure des données métier du Blog des Lauréats pour le Sprint 1.

## 2. Diagramme de classes

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```

## 3. Description de la classe

**Article :** représente un article publié sur le Blog des Lauréats.

| Attribut | Type | Description |
|---|---|---|
| id | int | Identifiant de l'article |
| title | string | Titre de l'article |
| slug | string | URL simplifiée |
| excerpt | text | Résumé de l'article |
| content | longText | Contenu complet |
| author_name | string | Nom de l'auteur |
| reading_time | int | Temps de lecture |
| is_published | boolean | État de publication |
| published_at | datetime | Date de publication |

## 4. Résultat

La classe Article représente les données nécessaires à la gestion des articles dans le Sprint 1.

**Périmètre :** diagramme de classes statique uniquement.