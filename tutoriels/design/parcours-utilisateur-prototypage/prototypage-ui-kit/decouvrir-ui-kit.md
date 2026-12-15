# UI Kit — Projet ARTFIT

**Objectif :** définir les couleurs, les textes et les composants principaux pour créer une interface moderne, simple et responsive avec Tailwind CSS et Preline UI.

## Étape 1 — Choisir les couleurs et les textes

### 1. Palette de couleurs

| Élément | Classe Tailwind CSS | Utilisation |
|---|---|---|
| Couleur principale | `bg-pink-600` | Boutons et liens importants |
| Couleur secondaire | `bg-indigo-600` | Actions secondaires |
| Fond principal | `bg-gray-50` | Fond des pages |
| Fond des cartes | `bg-white` | Cartes et sections |
| Texte principal | `text-gray-900` | Titres et textes importants |
| Texte secondaire | `text-gray-500` | Descriptions et informations |
| Texte sur bouton | `text-white` | Texte des boutons |

### 2. Typographie

| Élément | Classes Tailwind CSS |
|---|---|
| Grand titre | `text-3xl font-bold` |
| Sous-titre | `text-2xl font-semibold` |
| Titre de carte | `text-lg font-semibold` |
| Texte normal | `text-base` |
| Petit texte | `text-sm text-gray-500` |

## Étape 2 — Décrire les 4 composants

### 1. Header — En-tête

**Rôle :** afficher le logo, le menu de navigation et les boutons de connexion.

- **Ordinateur :** menu horizontal.
- **Mobile :** menu hamburger.

Classes de base :

```html
<header class="bg-white shadow-sm p-4">
  <nav class="flex items-center justify-between">
    <!-- Logo et menu -->
  </nav>
</header>
```

### 2. Hero — Section principale

**Rôle :** présenter ARTFIT, son service et encourager l'utilisateur à commencer.

- **Ordinateur :** image et texte côte à côte.
- **Mobile :** image et texte empilés verticalement.

Classes de base :

```html
<section class="flex flex-col md:flex-row items-center gap-6 p-6">
  <!-- Texte et image -->
</section>
```

### 3. Card — Carte produit

**Rôle :** présenter un produit avec son image, son nom, son prix et un bouton d'achat.

- **Ordinateur :** plusieurs cartes affichées en grille.
- **Mobile :** une carte par ligne.

Classes de base :

```html
<div class="bg-white rounded-lg shadow-sm p-4">
  <img class="w-full rounded-lg" alt="Produit">
  <h3 class="text-lg font-semibold">Produit</h3>
  <p class="text-gray-500">Prix</p>
  <button class="bg-pink-600 text-white rounded-lg p-2">
    Acheter
  </button>
</div>
```

### 4. Footer — Pied de page

**Rôle :** afficher les informations de contact, les réseaux sociaux et les liens utiles.

- **Ordinateur :** contenu organisé en plusieurs colonnes.
- **Mobile :** éléments empilés verticalement.

Classes de base :

```html
<footer class="bg-gray-900 text-white p-6">
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Liens et informations -->
  </div>
</footer>
```

## Résumé — Responsive Design

| Composant | Ordinateur | Mobile |
|---|---|---|
| Header | Menu horizontal | Menu hamburger |
| Hero | `md:flex-row` | `flex-col` |
| Card | `md:grid-cols-3` | `grid-cols-1` |
| Footer | `md:grid-cols-3` | `grid-cols-1` |

**Règle importante : Mobile First.** On commence par concevoir l'interface pour mobile, puis on l'adapte aux écrans plus grands avec les préfixes responsive comme `md:`.


