# Design Thinking et Double Diamant

**Définition.** Démarche centrée sur les personnes, itérative, qui explore les problèmes et teste des réponses désirables, faisables et viables.
**Objectifs.** Comprendre les besoins, cadrer le bon défi, explorer des solutions et apprendre tôt avec des prototypes.

## 1. Les cinq phases
- **Empathie** — comprendre personnes, tâches et contexte par l’écoute et l’observation; distinguer faits et interprétations.
- **Définition** — synthétiser les éléments recueillis et formuler un défi ouvert : « Comment pourrions-nous… ? »
- **Idéation** — générer plusieurs pistes, les combiner puis choisir lesquelles méritent un essai.
- **Prototypage** — matérialiser une idée simplement (croquis, wireframe, maquette) pour répondre à une question.
- **Test** — proposer une tâche, observer sans guider, noter les difficultés et décider de la suite.
Le processus est itératif : un test peut faire revoir le prototype, l’idée ou le problème.

### Schéma itératif
```mermaid
flowchart LR
A[Empathie : comprendre] --> B[Définition : cadrer]
B --> C[Idéation : explorer] --> D[Prototypage : matérialiser]
D --> E[Test : observer] --> F{Apprentissage ?}
F -- Oui --> A
F -- Piste retenue --> G[Étape suivante]
```

## 2. Le Double Diamant
**Discover** explore le contexte; **Define** cadre le problème; **Develop** ouvre les solutions; **Deliver** les teste, les améliore ou les écarte.
**Divergence** : ouvrir les observations et options. **Convergence** : synthétiser, comparer selon des critères et choisir la suite.
### Schéma explicatif
```mermaid
flowchart LR
A([Question]) --> B[DISCOVER : explorer]
B --> C1[Usages]
B --> C2[Contraintes]
C1 --> D[DEFINE : cadrer]
C2 --> D
D --> E([Défi défini]) --> F[DEVELOP : ouvrir]
F --> G1[Concept A]
F --> G2[Concept B]
G1 --> H[DELIVER : tester et choisir]
G2 --> H
H --> I([Solution améliorée])
H -. apprentissages .-> D
```
**Correspondance :** Empathie → Discover; Définition → Define; Idéation → Develop; Prototypage → Develop puis Deliver; Test → Deliver, avec retours possibles.

## 3. Approche technique et centrée utilisateur
L’approche technique part des outils et contraintes, au risque de résoudre le mauvais problème; l’approche utilisateur part des tâches et contextes, mais doit aussi vérifier la faisabilité et la viabilité. Elles sont complémentaires.
## 4. Application au PTI : plateforme Web de gestion des produits
**Exemple hypothétique, sans recherche réelle :** une personne chargée du catalogue pourrait avoir besoin de retrouver et modifier une fiche produit. Défi à vérifier : « Comment l’aider à mettre à jour les informations d’un produit clairement et sans erreur ? »
Parcours possible : préparer des questions; reformuler le défi; imaginer recherche, filtres ou liste; prototyper le catalogue et son formulaire; tester la tâche « retrouver un produit et modifier sa catégorie » sans guider. Mesures à définir avant test : réussite, hésitations, erreurs — aucun résultat n’est présumé.
**Conclusion.** Comprendre, cadrer, explorer, prototyper et tester; ajuster selon les apprentissages. **Références officielles :** [Design Council — Double Diamond](https://www.designcouncil.org.uk/resources/the-double-diamond/), [Stanford d.school — Bootleg](https://dschool.stanford.edu/tools/design-thinking-bootleg), [IDEO — Design Thinking](https://designthinking.ideo.com/).
