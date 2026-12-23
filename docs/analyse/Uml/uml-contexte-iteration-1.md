
# Diagramme de contexte — Blog des Lauréats

- **Phase :** Analyse
- **Itération :** 1
- **Sprint :** 1

## Diagramme de contexte

```mermaid
usecase-beta
  Blog[Blog des Lauréats]

  actor Visiteur("Visiteur / Apprenant (Youssef)")
  actor Auteur("Lauréat Auteur (Sara)")
  actor Admin("Modérateur / Admin (Karim)")

  Visiteur -- Consulte les articles -- Blog
  Auteur -- Rédige et suit ses articles -- Blog
  Admin -- Modère les articles et catégories -- Blog
```
