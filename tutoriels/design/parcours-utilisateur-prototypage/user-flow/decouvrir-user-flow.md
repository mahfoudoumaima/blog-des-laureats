
# Comprendre le User Flow

## 1. Objectif

Représenter le parcours suivi par un utilisateur
dans l'application de gestion des produits.

## 2. Scénario principal

L'utilisateur ouvre l'application, arrive sur
la page d'accueil, recherche un produit et
consulte son détail si le produit existe.

## 3. Diagramme Mermaid

```mermaid
flowchart TD
    A[Ouvrir l'application] --> B[Accueil]
    B --> C[Saisir un produit]
    C --> D[Lancer la recherche]
    D --> E{Champ vide ?}
    E -->|Oui| F[Demander une saisie]
    F --> C
    E -->|Non| G{Produit trouvé ?}
    G -->|Oui| H[Afficher les résultats]
    H --> I[Consulter le détail]
    G -->|Non| J[Aucun résultat trouvé]
    J --> C
```

## 4. Cas particuliers

- Recherche vide : demander une saisie.
- Produit trouvé : afficher les résultats.
- Aucun produit : afficher un Empty State.

## 5. Conclusion

Le User Flow permet de comprendre le parcours
utilisateur avant de créer les maquettes.
