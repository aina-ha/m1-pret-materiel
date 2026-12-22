# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003090|
| **Nom et prénom** | ANDRIANALIZAKA Aina Harilala|
| **Date** | 21/12/2026|
| **Durée réelle** |2h30 |  
| **Dépôt public** |https://github.com/aina-ha/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |8294ba6|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☑| ☐ |
| Formulaire HTML | ☐ | ☑ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ |☑| ☐ | ☐ |
| Grille Bootstrap | ☐ | ☑ | ☐ | ☐ |
| Tests responsive | ☐ | ☑| ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|23h43| 1 |Complété le HTML + ajout 3 équipements | W3C indisponible | Validation en local avec vnu.jar|
| 23h55| 2 | Création formulaire + ajout équipements | | |
| 00h15| 3 |Ajout Bootstrap sur les 2 pages | | |
|00h30 | 4 |Tests et captures | Tableau  coupé sur mobile| Ajout de table-responsive|
|00h45 | 5 |  Création page détail + historique des prêts| | |
| 01h00| 6 | Modification couleurs selon charte ITU| | |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport permet d'adapter l'affichage à la taille de l'écran. thead contient les titres des colonnes et tbody contient les données du tableau.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id permet d'identifier un champ et name de récupérer sa valeur lors de l'envoi du formulaire. PHP utilise name.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Le menu se replie quand la largeur de l'écran est inférieure à 768 px. C'est la classe navbar-expand-md qui définit cette limite.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 - aucun usage

### Échange n° 2

- **Partie / niveau** : 2 - aucun usage


### Échange n° 3

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt** : intégration des liens CSS et JavaScript de Bootstrap, consultation de la documentation Bootstrap, ajout de container, table-striped, table-hover, form-label et form-control
- **Prompt envoyé** : Comment faire un menu responsive, colorer les états et mettre les deux dates sur la même ligne à partir de 768 px avec Bootstrap ?
- **Réponse retenue** :
    - Utiliser navbar-expand-md pour replier le menu en dessous de 768 px.
  - Utiliser badge avec text-bg-success, text-bg-warning et text-bg-danger pour les états.
  - Placer les deux dates dans une row avec col-md-6 pour les afficher côte à côte à partir de 768 px.
- **Réponse rejetée ou modifiée** : proposition d'ajouter du CSS pour obtenir la couleur orange, rejetée car on demande de ne pas utiliser de CSS personnalisé
- **Vérification effectuée** : test du menu responsive, des couleurs des états et de l'alignement des dates dans le navigateur
- **Apprentissage** : utilisation des composants Bootstrap et de sa grille responsive


### Échange n° 4

- **Partie / niveau** : 4/2
- **Essai seul avant le prompt** :test de l'affichage sur plusieurs largeurs et constat du débordement du tableau à 360 px
- **Prompt envoyé** : À 360 px, la dernière colonne de mon tableau est coupée. Comment corriger ce problème avec Bootstrap sans modifier son affichage sur ordinateur ?
- **Réponse retenue** :
    - Placer le tableau dans un conteneur de classe table-responsive.
    - Activer ainsi le défilement horizontal lorsque l'écran est trop petit.
    - Conserver les classes Bootstrap déjà utilisées pour maintenir l'affichage sur les écrans plus larges.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage après correction et captures à 360, 768 et 1280 px
- **Apprentissage** : gestion du débordement d'un tableau sur mobile avec Bootstrap

### Échange n° 5

- **Partie / niveau** : 5/2
- **Essai seul avant le prompt** : reprise de la structure des pages précédentes, ajout des informations du vidéoprojecteur et de l'historique des prêts
- **Prompt envoyé** : Comment regrouper plusieurs informations dans un bloc avec Bootstrap , tout en affichant son état et un bouton Emprunter? 
- **Réponse retenue** :
    - Utiliser card et card-body pour regrouper les informations dans un bloc.
    - Utiliser badge avec text-bg-success pour afficher l'état disponible.
    - Utiliser btn btn-primary pour le bouton Emprunter et le relier au formulaire.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage de la carte, de l'état et du bouton Emprunter aux trois largeurs demandées
- **Apprentissage** : utilisation du composant card de Bootstrap


### Échange n° 6

- **Partie / niveau** : 6/3 
- **Essai seul avant le prompt** : consultation de la documentation Bootstrap sur la personnalisation des couleurs
- **Prompt envoyé** : Comment modifier les couleurs par défaut de Bootstrap avec des variables CSS sans changer les classes utilisées dans le HTML?
- **Réponse retenue** :
    - Redéfinir les variables de couleur dans :root du fichier style.css.
    - Modifier les variables CSS de btn-primary et btn-outline-primary pour personnaliser les boutons.
    - Modifier la couleur associée à success pour les pastilles de disponibilité.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage des nouvelles couleurs des boutons et des pastilles dans le navigateur
- **Apprentissage** : personnalisation des couleurs de Bootstrap avec les variables CSS



*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Tableau coupé sur mobile| tableau trop large| ajout de table-responsive| tester sur plusieurs largeur |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : modification des variables CSS de Bootstrap dans style.css
- **Résultat** (captures dans `journal/seance-01/captures/`) : boutons en bleu ITU et pastilles de disponibilité en vert ITU
- **Limites constatées** : changer la couleur principale de Bootstrap ne suffit pas pour modifier celle des boutons


---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> header contient l'en-tête, nav les liens de navigation, main le contenu principal et footer le pied de page

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> On les associe pour relier le label au champ correspondant et pouvoir sélectionner le champ en cliquant sur le label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, les champs sont l'un en dessous de l'autre. À 900 px, ils sont côte à côte et occupent chacun la moitié de la ligne

**4. Différence entre `container` et `container-fluid`**

> container adapte sa largeur selon la taille de l'écran alors que container-fluid occupe toute la largeur disponible

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Pour une même priorité, style.css l'emporte car il est chargé après Bootstrap

**6. Intérêt et coût d'un framework CSS**

> Il permet de gagner du temps en utilisant des classes déjà disponibles mais il faut connaître ces classes et charger les fichiers du framework

---

## 7. Bilan

- **Une notion maintenant claire** : fonctionnement de la grille responsive de Bootstrap
- **Une notion encore floue** : comment Bootstrap affiche l'icône du menu mobile à partir d'un span vide
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
liste.html, ligne 22 `<span class="navbar-toggler-icon"></span>`
- **Part du travail assistée par l'IA** (estimation en %) : 50
- **Question à poser en début de séance 2** : Comment récupérer les valeurs des champs d'un formulaire avec PHP ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☑|
| Formulaire HTML | ☐ | ☐ |  ☑ |☐
| CSS (sélecteurs, boîte, priorité) | ☐ | ☑|☐| ☐ |
| Grille Bootstrap | ☐ |☐| ☑| ☐ |
| Tests responsive | ☐ | ☐ | ☑| ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
