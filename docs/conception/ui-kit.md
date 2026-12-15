# UI Kit — Blog des Lauréats

## 1. Identité visuelle

L'interface utilise un design moderne, simple et professionnel pour faciliter la lecture et la navigation.

## 2. Palette de couleurs

| Utilisation | Couleur Tailwind |
|---|---|
| Couleur principale | `indigo-600` |
| Couleur principale au survol | `indigo-700` |
| Texte principal | `slate-900` |
| Texte secondaire | `slate-500` |
| Fond principal | `slate-50` |
| Fond des cartes | `white` |
| Bordures | `slate-200` |

### Couleurs des catégories

| Catégorie | Classes Tailwind |
|---|---|
| Conseils Carrière | `bg-blue-100 text-blue-700` |
| Tutoriels Laravel | `bg-red-100 text-red-700` |
| Insertion Professionnelle | `bg-green-100 text-green-700` |
| Architecture & Bonnes Pratiques | `bg-purple-100 text-purple-700` |

## 3. Typographie

| Élément | Classes Tailwind |
|---|---|
| Grand titre (Hero) | `text-4xl md:text-5xl font-bold` |
| Titre de section | `text-2xl font-bold` |
| Titre d'article | `text-lg font-semibold` |
| Texte normal | `text-base text-slate-600` |
| Petit texte | `text-sm text-slate-500` |

Police : `font-sans`.

## 4. Composants UI

### 4.1 Header / Navbar
- Fond : `bg-white`
- Bordure : `border-b border-slate-200`
- Espacement : `px-6 py-4`
- Logo : `text-xl font-bold text-indigo-600`
- Liens : `text-slate-600 hover:text-indigo-600`
- Bouton Espace Lauréat : `bg-indigo-600 text-white rounded-lg px-4 py-2`

### 4.2 Hero Section
- Fond : `bg-indigo-600`
- Texte : `text-white`
- Titre : `text-4xl font-bold`
- Description : `text-lg text-indigo-100`
- Bouton : `bg-white text-indigo-600 rounded-lg px-6 py-3 font-semibold`

### 4.3 Boutons

**Bouton principal :**
`bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition`

**Bouton secondaire :**
`bg-white text-indigo-600 border border-indigo-600 px-4 py-2 rounded-lg hover:bg-indigo-50 transition`

**Bouton désactivé :**
`bg-slate-200 text-slate-400 cursor-not-allowed`

### 4.4 Badges

Classes de base :
`inline-flex items-center px-3 py-1 rounded-full text-xs font-medium`

Les couleurs changent selon la catégorie de l'article.

### 4.5 Champ de recherche

Classes Tailwind :
`w-full px-4 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500`

Placeholder : « Rechercher un article... »

### 4.6 Carte d'article

- Conteneur : `bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition`
- Image : `w-full h-48 object-cover`
- Contenu : `p-5`
- Titre : `text-lg font-semibold text-slate-900`
- Description : `text-sm text-slate-600`
- Bouton : `text-indigo-600 font-medium hover:text-indigo-700`

### 4.7 Navigation et filtres

- Conteneur : `flex flex-wrap gap-3`
- Filtre actif : `bg-indigo-600 text-white px-4 py-2 rounded-full`
- Filtre inactif : `bg-slate-100 text-slate-600 px-4 py-2 rounded-full hover:bg-slate-200`

### 4.8 Footer

- Fond : `bg-slate-900`
- Texte : `text-slate-300`
- Titres : `text-white font-semibold`
- Liens : `hover:text-white transition`
- Espacement : `px-6 py-8`

## 5. Responsive Design

| Écran | Adaptation |
|---|---|
| Mobile | `grid-cols-1` |
| Tablette | `md:grid-cols-2` |
| Ordinateur | `lg:grid-cols-3` |

Classes complémentaires :
- Conteneur : `max-w-7xl mx-auto px-4`
- Menu mobile : `md:hidden`
- Menu desktop : `hidden md:flex`

## 6. Règles générales

- Utiliser les mêmes couleurs sur toutes les pages.
- Garder une typographie cohérente.
- Utiliser des boutons avec des états hover.
- Respecter les espacements entre les composants.
- Assurer une bonne lisibilité sur mobile et ordinateur.

## 7. Technologies utilisées

- HTML5 : structure de la page.
- Tailwind CSS : styles et design.
- Alpine.js : interactions et filtres.

**Objectif final :** créer une interface cohérente, moderne, responsive et facile à utiliser pour le Blog des Lauréats.