# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003090 |
| **Nom et prénom** | ANDRIANALIZAKA Aina Harilala |
| **Date** | 24/12/2026 |
| **Durée réelle** | 2h |
| **Dépôt public** |  https://github.com/aina-ha/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 4ec840a |
| **Système et version de PHP** | Ubuntu 24.04, PHP 8.3.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑   | ☐ |
| Écrire une expression régulière simple | ☑   | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☑   | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☑ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑   | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.

Trois défauts repérés à la séance 2 :
1. Requêtes SQL directement dans les pages PHP.
2. Répétition de la gestion des couleurs des états.
3. Validation, enregistrement et affichage du formulaire dans le même fichier.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 01h05| 1 | Création du point d'entrée unique + configuration connexion PDO| | |
|01h20 | 2 | 	Création des routes et du routeur | Fonction repartir introuvable | Ajout de la fonction dans router.php |
| 01h40 | 3 | Migration des pages vers les actions et les gabarits | | |
| 01h55 | 4 | Tests du routeur et des codes HTTP| | |
| 02h05 | 5 |  Test de l'exposition de la base SQLite |Base accessible depuis public/ | Remise de la base dans data/ |
| 02h25| 6 |Journalisation des requêtes HTTP | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim, les deux chemins sont différents. Après rtrim, ils correspondent à la même route. Le dossier public est utilisé comme racine pour ne pas exposer les fichiers sources, la configuration et la base de données

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : L'opérateur ... permet de transmettre les éléments du tableau comme paramètres de la fonction. Une erreur 404 indique que la route ou la ressource est introuvable alors qu'une erreur 405 indique que la méthode HTTP n'est pas autorisée. La conversion en entier permet de transmettre les identifiants avec le bon type.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul public/index.php est accessible directement. La connexion à la base, la navigation et la mise en page sont maintenant centralisées au lieu d'être répétées dans chaque page.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers contenant des informations sensibles doivent rester en dehors du dossier public afin de ne pas être accessibles directement depuis le navigateur.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200 — Affichage de l'accueil | Oui |
| `GET /equipements/` | 200 — Affichage de la liste | Oui |
| `GET /equipements/3?q=x` | 200 — Affichage de l'équipement 3 | Oui |
| `GET /equipements/999` | 404 — Équipement introuvable | Oui |
| `GET /equipements/abc` | 404 — Route introuvable | Oui |
| `POST /equipements` | 405 — Méthode non autorisée | Oui |
| `GET /prets/3/retour` | 405 — Méthode non autorisée | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 409 — Prêt déjà rendu | Oui |
| `GET /index.php` | 404 — Route introuvable | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8005/pret.sqlite, code 200, possibilité de télécharger la base
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404, 404 et 404.
- **Explication du risque** : lorsqu'une base de données se trouve dans le dossier public, un utilisateur peut la télécharger directement sans passer par les contrôles de l'application
- **Règle d'architecture retenue** : placer les fichiers sources, la configuration et la base de données en dehors du dossier public

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1/1
- **Essai seul avant le prompt (durée, résultat)** : création de public/index.php, observation de la méthode, de l'URI et des paramètres sur plusieurs adresses, récupération du chemin avec parse_url et début de la fonction chemin_courant()
- **Prompt envoyé** : Comment traiter les chemins avec une barre oblique finale sans que le chemin / de la page d'accueil devienne vide ?
- **Réponse retenue (résumé)** : 
  - Récupérer le chemin avec parse_url() et PHP_URL_PATH.
  - Utiliser rtrim($chemin, '/') pour supprimer les barres obliques finales.
  - Traiter séparément le cas où le chemin est /.
- **Réponse rejetée ou modifiée, avec la raison** : utilisation de str_replace() pour retirer les / car elle supprimerait également les séparateurs à l'intérieur du chemin
- **Vérification effectuée (documentation, test, relecture du code)** : comparaison des résultats obtenus pour /, /equipements/ et /equipements/3?q=cam
- **Apprentissage (une phrase, avec vos mots)** : récupération et normalisation du chemin d'une requête HTTP

### Échange n° 2

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt (durée, résultat)** : création de la table des routes, complétion des expressions régulières, utilisation de preg_match pour comparer les chemins et récupération des valeurs capturées dans un tableau
- **Prompt envoyé** : Comment transmettre uniquement les identifiants capturés par preg_match à une fonction qui attend des paramètres entiers ?
- **Réponse retenue (résumé)** : 
  - Utiliser array_shift() pour retirer la correspondance complète du tableau.
  - Utiliser array_map('intval', $trouve) pour convertir les valeurs capturées en entiers.
  - Utiliser l'opérateur ... pour transmettre les éléments du tableau comme paramètres de la fonction.
- **Réponse rejetée ou modifiée, avec la raison** : transmettre directement le tableau à la fonction car celle-ci attend un identifiant entier et non un tableau
- **Vérification effectuée (documentation, test, relecture du code)** : test des routes contenant un identifiant numérique et vérification du paramètre reçu par l'action
- **Apprentissage (une phrase, avec vos mots)** : récupération, conversion et transmission des paramètres d'une route

### Échange n° 3

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt (durée, résultat)** : déplacement des requêtes SQL dans actions.php, récupération des données dans les fonctions d'action, séparation du HTML dans les gabarits et préparation de la mise en page commune
- **Prompt envoyé** : Comment récupérer le HTML généré par un gabarit dans une variable pour l'insérer ensuite dans layout.php ?
- **Réponse retenue (résumé)** : 
  - Utiliser extract() pour transmettre les données au gabarit.
  - Démarrer la mise en tampon avec ob_start().
  - Inclure le gabarit, puis récupérer son contenu avec ob_get_clean().
  - Insérer le contenu obtenu dans la variable $contenu utilisée par le layout.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : affichage des pages liste, détail et formulaire avec le même en-tête et le même pied de page
- **Apprentissage (une phrase, avec vos mots)** : utilisation de la mise en tampon pour séparer les gabarits et la logique de l'application


### Échange n° 4

- **Partie / niveau** : 4/2
- **Essai seul avant le prompt (durée, résultat)** : tests des routes avec curl, vérification des codes HTTP, comparaison des chemins valides et invalides et envoi de requêtes avec différentes méthodes
- **Prompt envoyé** : Comment faire la différence entre un chemin qui n'existe pas et un chemin qui existe mais qui n'accepte pas la méthode HTTP utilisée ?
- **Réponse retenue (résumé)** : 
  - Vérifier d'abord si le chemin correspond à un motif de la table des routes.
  - Utiliser une variable $chemin_connu pour mémoriser cette correspondance.
  - Vérifier ensuite la méthode HTTP.
  - Renvoyer 405 si le chemin existe mais que la méthode n'est pas autorisée, sinon 404
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : comparaison de GET /equipements/abc, POST /equipements et GET /prets/3/retour
- **Apprentissage (une phrase, avec vos mots)** : - distinction entre les erreurs de chemin et les erreurs de méthode


### Échange n° 5

- **Partie / niveau** : 5/2
- **Essai seul avant le prompt (durée, résultat)** : déplacement temporaire de la base SQLite dans public/, modification de DB_FILE, test de l'adresse du fichier et vérification de l'accessibilité des fichiers situés dans src/ et templates/
- **Prompt envoyé** : Pourquoi la base SQLite reste-t-elle accessible directement depuis le navigateur alors que son adresse n'est pas définie dans le routeur ?
- **Réponse retenue (résumé)** :
  - Le serveur peut servir directement les fichiers présents dans le dossier public.
  - L'accès à ces fichiers ne nécessite pas de passer par le point d'entrée PHP.
  - Les fichiers sensibles doivent donc rester hors du dossier public.
- **Réponse rejetée ou modifiée, avec la raison** : 
- **Vérification effectuée (documentation, test, relecture du code)** : comparaison des codes HTTP avant le déplacement de la base et après sa remise dans data/
- **Apprentissage (une phrase, avec vos mots)** : séparation des fichiers publics et privés pour limiter leur accessibilité


### Échange n° 6

- **Partie / niveau** : 6/3
- **Essai seul avant le prompt (durée, résultat)** : récupération de la méthode HTTP et du chemin courant dans index.php, préparation du format des lignes du journal et recherche d'une manière de récupérer le code de réponse
- **Prompt envoyé** : Comment enregistrer le code HTTP réellement retourné par une action, même lorsque celle-ci effectue une redirection suivie d'un exit ?
- **Réponse retenue (résumé)** :
  - Utiliser register_shutdown_function() pour exécuter la journalisation à la fin de la requête.
  - Récupérer le code de réponse avec http_response_code().
  - Utiliser file_put_contents() avec FILE_APPEND pour ajouter les informations sans supprimer les lignes précédentes.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test de plusieurs routes et comparaison des méthodes, chemins et codes HTTP avec les informations du fichier acces.log
- **Apprentissage (une phrase, avec vos mots)** : journalisation des requêtes et récupération du code de réponse final

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Call to undefined function repartir() (Standard input code, ligne 16) | Fonction repartir absente du fichier chargé |  Ajout de la fonction dans router.php | Vérifier le contenu et l'enregistrement du fichier|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** : C
- **Démarche suivie** : ajout d'une fonction dans index.php pour enregistrer les requêtes dans data/acces.log
- **Résultat** : affichage de la date, méthode HTTP, chemin et code de réponse dans le fichier acces.log
- **Limites constatées** : le fichier augmente progressivement de taille à chaque requête et les anciennes lignes ne sont pas supprimées automatiquement

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un seul fichier reçoit les requêtes et les dirige vers l'action correspondante. Cela évite de répéter certains traitements dans chaque page

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Pour empêcher l'accès direct aux fichiers de configuration, au code source et à la base de données

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> Il contient l'adresse demandée avec ses paramètres. On utilise parse_url avec PHP_URL_PATH pour récupérer le chemin

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 404 signifie que la route ou la ressource n'existe pas. 405 signifie que la méthode HTTP utilisée n'est pas autorisée

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() permet de stocker temporairement l'affichage et ob_get_clean() permet de récupérer ce contenu pour l'intégrer dans le layout

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> Les actions sont définies sous forme de fonctions globales et les requêtes SQL se trouvent directement dans ces fonctions

---

## 9. Bilan

- **Une notion maintenant claire** : fonctionnement du routeur et du point d'entrée unique
- **Une notion encore floue** : le rôle des symboles `#`, `^` et `$` dans la définition des routes
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : src/routes.php, ligne 5 : `['GET', '#^/equipements$#', 'action_liste'],`
- **Part du travail assistée par l'IA** (estimation en %) : 50
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Utilisation de fonctions globales pour les actions.
  2. Requêtes SQL directement dans les actions.
  3. Validation et enregistrement des prêts dans une même fonction.
- **Question à poser en début de séance 4** : Comment mieux organiser les actions et les requêtes SQL à l'aide de classes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☑ | ☐ |
| Écrire une expression régulière simple | ☐ | ☑ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ |  ☑| ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☑| ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☑ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-03/` du dépôt public
- [x] Captures dans `journal/seance-03/captures/`
- [x] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé
