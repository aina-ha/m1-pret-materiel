# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003090 |
| **Nom et prénom** | ANDRIANALIZAKA Aina Harilala|
| **Date** | 23/02/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/aina-ha/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |Ubuntu 24.04, PHP 8.3.6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☑ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☑| ☐ | ☐ |
| Requêtes préparées | ☐ | ☑ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☑ | ☐ | ☐ |
| Échappement et failles XSS | ☑ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 01h45 | 1 | Création et initialisation de la base SQLite | | |
| 02h04| 2 | 	Affichage dynamique des équipements| | |
| 02h16| 3 |	Traitement et validation du formulaire | | |
| 02h30| 4 | Affichage des détails et de l'historique des prêts| | |
| 02h40 | 5 | Factorisation de l'en-tête et du pied de page | | |
| 02h50 | 6 | Tests et corrections des failles SQL et XSS | | |
| | 7 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : Au premier lancement, la base est créée. Au deuxième, les tables sont supprimées puis recréées avec les données initiales. PDO::ERRMODE_EXCEPTION permet de signaler les erreurs sous forme d'exceptions. Le fichier SQLite n'est pas versionné car il peut être recréé avec init.php

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : Les deux permettent d'afficher une valeur mais la première écriture est plus courte. (int) permet de convertir l'identifiant en entier avant de l'utiliser dans le lien

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Après la redirection, F5 recharge simplement la page sans renvoyer le formulaire. Sans redirection, le navigateur pourrait demander de renvoyer les données

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 34 lignes étaient communes entre les trois pages avant la factorisation

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Affichage des cinq messages d'erreur | Oui |
| E-mail invalide | Message indiquant que l'e-mail est invalide | Oui |
| Retour antérieur à la sortie | Enregistrement refusé et message d'erreur sur les dates | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt enregistré et équipement passé à l'état Prêté | Oui |
| Actualisation (F5) après enregistrement | Aucun nouvel enregistrement | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Enregistrement refusé, équipement indisponible | Oui |
---

## 4. Expériences de sécurité (partie 6)


### Expérience A : injection SQL

- **Requête avec concaténation** : `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference";`
- **Recherche normale** : recherche de Caméra, affichage d'un seul équipement.
- **Recherche `' OR '1'='1`** : la requête obtenue est `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`. Les quatre équipements s'affichent car la valeur saisie modifie la requête SQL.
- **Correction appliquée** : utilisation de `$pdo->prepare($sql)` et de `$stmt->execute(['q' => '%' . $q . '%'])` avec le paramètre `:q`.
- **Résultat après correction** : aucun équipement trouvé.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : boîte d'alerte XSS quiapparait.
- **Explication** : le navigateur interprète la valeur enregistrée comme du code JavaScript.
- **Correction appliquée et résultat** : utilisation de `<?= e($pret['emprunteur']) ?>`. Le code est affiché comme du texte et l'alerte ne s'exécute plus.

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1/1
- **Essai seul avant le prompt** (durée, résultat) : complétion du schéma SQL, des clés primaires et de la liaison entre 2 tables
- **Prompt envoyé** : À quoi servent les attributs ERRMODE_EXCEPTION et FETCH_ASSOC dans une connexion PDO ?
- **Réponse retenue** (résumé) : 
  - ERRMODE_EXCEPTION permet de signaler les erreurs SQL sous forme d'exceptions.
  - FETCH_ASSOC permet de récupérer les résultats sous forme de tableaux associatifs en utilisant les noms des colonnes.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : exécution de php init.php 2  fois et vérification du fichier SQLite.
- **Apprentissage** (une phrase, avec vos mots) : configuration d'une connexion PDO

### Échange n° 2

- **Partie / niveau** : 2/1
- **Essai seul avant le prompt** : reprise du tableau de la séance 1, connexion à la base et préparation de la requête SELECT.
- **Prompt envoyé** : Quelle différence entre fetch et fetchAll avec PDO ? Comment parcourir les résultats obtenus?
- **Réponse retenue** : 
  - fetch récupère une ligne du résultat.
  - fetchAll récupère toutes les lignes restantes sous forme de tableau.
  - Utiliser foreach pour parcourir les équipements et afficher leurs informations.
- **Réponse rejetée ou modifiée** : 
- **Vérification effectuée** : affichage des quatre équipements dans le navigateur
- **Apprentissage** : récupération et parcours des résultats d'une requête SQL


### Échange n° 3

- **Partie / niveau** :  3/2 
- **Essai seul avant le prompt** : récupération des données avec $_POST, chargement des équipements disponibles et validation des champs obligatoires
- **Prompt envoyé** : Comment faire pour que l'enregistrement du prêt et le changement d'état de l'équipement se fassent ensemble, sans risque d'enregistrer seulement l'un des deux ?
- **Réponse retenue** : 
  - Démarrer une transaction avec beginTransaction().
  - Exécuter les requêtes d'enregistrement et de modification dans cette transaction.
  - Utiliser commit() si tout s'est bien passé.
  - Utiliser rollBack() en cas d'erreur pour annuler les modifications.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : enregistrement d'un prêt et vérification du nouveau état de l'équipement
- **Apprentissage** : utilisation des transactions pour garantir la cohérence des données

### Échange n° 4

- **Partie / niveau** : 4/2
- **Essai seul avant le prompt** : récupération de l'identifiant avec $_GET, affichage des informations et préparation de la requête de l'historique
- **Prompt envoyé** : Comment gérer le cas où l'identifiant transmis dans l'URL est invalide ou ne correspond à aucun équipement ?
- **Réponse retenue** : 
  - Vérifier que l'identifiant est un entier positif.
  - Vérifier si la requête retourne un équipement.
  - Utiliser http_response_code(404) si l'équipement est introuvable.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : test de la page détail avec un identifiant valide puis un identifiant inexistant
- **Apprentissage** : validation des paramètres transmis dans l'URL

### Échange n° 5

- **Partie / niveau** : 5/2
- **Essai seul avant le prompt** : identification des parties communes et séparation de l'en-tête et du pied de page
- **Prompt envoyé** : Comment utiliser le même fichier header.php sur plusieurs pages tout en gardant un titre et un lien actif différents ?
- **Réponse retenue** :
  - Définir une variable $titre dans chaque page avant d'inclure l'en-tête.
  - Utiliser une variable $pageActive pour identifier la page courante.
  - Ajouter la classe active selon la valeur de cette variable.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : affichage des titres et des liens actifs sur les différentes pages
- **Apprentissage** : partage de variables entre une page PHP et un fichier inclus


### Échange n° 6

- **Partie / niveau** : 6/2
- **Essai seul avant le prompt** : ajout du champ de recherche et réalisation des 2 expériences en local
- **Prompt envoyé** : Pourquoi le code JavaScript enregistré peut-il encore s'exécuter dans le navigateur alors que j'utilise déjà une requête préparée ?
- **Réponse retenue** :
  - a requête préparée protège la construction de la requête SQL.
  - Elle n'empêche pas le navigateur d'interpréter une valeur affichée sans échappement.
  - Utiliser htmlspecialchars à travers la fonction e avant l'affichage des données.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : comparaison du comportement avant et après les corrections
- **Apprentissage** : différence entre les injections SQL et les failles XSS

### Échange n° 7

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :


*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> 

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> 

**4. Pourquoi rediriger après un POST réussi ?**

> 

**5. Différence entre `include` et `require`**

> 

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.
  2.
  3.
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ x ] `php init.php` recrée la base sans erreur
- [   x ] Numéro ETU renseigné en tête de journal
- [ x ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
