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
| | 6 | | | |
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

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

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

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 4

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 5

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :


### Échange n° 6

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
