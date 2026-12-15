# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                                                                                                     |
| ------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| Membre 1 (nom, prénom)                      | Bryano310506                                                                                               |
| ETU 1 (numéro étudiant du membre 1)         | ETU004115                                                                                                  |
| Membre 2 (nom, prénom)                      | ma-Nekena                                                                                                  |
| ETU 2 (numéro étudiant du membre 2)         | ETU004193                                                                                                  |
| Contexte choisi (gargote, papeterie, autre) | clinique veterinaire                                                                                       |
| Nom du projet                               | Animalert                                                                                                  |
| Adresse du dépôt Git                        | [https://github.com/Bryano310506/AnimalertFlight.git](https://github.com/Bryano310506/AnimalertFlight.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| #   | Étape                                                | Statut   | Date de fin |
| --- | ---------------------------------------------------- | -------- | ----------- |
| 1   | Organisation du binôme                               | Terminé  | 07-12-2026  |
| 2   | Environnement installé                               | Terminé  | 07-12-2026  |
| 3   | Premier « Hello » avec Flight                        | Terminé  | 07-12-2026  |
| 4   | Cahier des charges lu et note de recherche commencée | En cours | …           |
| 5   | Modèle de données et base SQLite                     | Terminé  | 08-12-2026  |
| 6   | Première entité de bout en bout (clients)            | Terminé  | 08-12-2026  |
| 7   | Authentification et rôles                            | En cours | …           |
| 8   | Maquettes et retours visuels                         | Terminé  | …           |
| 9   | Jalon de fin de séance                               | En cours | …           |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 
+ Nous avons pensé le contexte ensemble puis on a déduit le nom du projet.
+ Moi, j'ai crée le dépôt git et ajouté comme collaborateurs mon binôme.
+ Mon binôme a recherché tous ce que .gitignore doit contenir concernant flihgt
+ Comme règles, sur les branches, on a gardé main comme principale, et dev pour la partie en cours de developpement et c'est à partir de là qu'on crée chacun notre branche pour les fonctionnalités.
+ Sur les messages de commit, on met l'action dans un crochet, et le message après. ex: `[ add ] : fichier.sql`.
 
**Difficultés rencontrées :** 
+ Aucun

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5)
- [x] Composer installé (version : 2.9)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** 
+ version php et composer differente .
+ Comme solution, on a pris la version la plus récente existant chez un membre et les adaptés.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
+ Le navigateur recoit la requête,  la route analyse la requête envoyé et redirige vers le cotntroller correspondant au endpoint de la requête. 
+ Le controller execute le service (le metier) et c'est le service qui utilise le model.
+ Et c'est le model qui communique avec la base de donnée. 

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action       | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| ------------ | -------- | ----------- | ------------ | -------------- |
| Creation     | non      | oui         | oui          | oui            |
| Modification | non      | oui         | oui          | oui            |
| Suppression  | non      | non         | non          | oui            |
| Voir liste   | oui      | oui         | oui          | oui            |

**Pistes de recherche traitées :**

| Piste                                                                                 | Réponse en 3 à 5 lignes                                                                                                                                                           | Source consultée |
| ------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------- |
| Comment stocker un mot de passe en sécurité ?                                         | Pour stocker un mot de passe en securité, il va falloir haché pour qu'il soit illisible et irreversible                                                                           | Misaina          |
| Session ou jeton : quelle différence ?                                                | <ul><li>Pour le Session, il stocke l'utilisateur connecté</li><li>Le jeton joue un rôle d'un badge pour chaque requête envoyé vers le Serveur </li></ul>                          | Misaina          |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ?       | L'authentification vérifie l'existance d'un user, tandisque  pour l'autoriisation, il indique ce que peut faire l'user connecté (=droit), les droits se vérifient dans le Serveur | Misaina          |
| Que désigne une route ? Comment traiter une adresse inexistante ?                     | Une route désigne l'association d'un endpoint de requête avec le controlleur, pour traiter un adresse inexistante, on renvoye l'erreur 404                                        | Misaina          |
| Pagination côté client ou côté serveur ? Comment trier et filtrer sans tout charger ? | La pagination se fait côté serveur, on trie et filtre á l'aide de fetch pour qu'il ne charge pas tout                                                                             | Gemini           |
| En quoi consiste le problème N+1 ? Comment réagir à un identifiant inexistant ?       | Le probléme N+1 consite a recupéré une liste de N élément qui generera ensuite une nouvelle requete pour chaque N élement                                                         | Gemini           |
| Où valider les données ? Comment éviter le                                            |
| double envoi ?                                                                        |                                                                                                                                                                                   |                  |
| Suppression logique ou définitive ? Que devient                                       |
| une donnée liée ?                                                                     |                                                                                                                                                                                   |                  |
| Quels indicateurs pour ce métier ? Quel                                               |
| graphique pour quelle donnée ?                                                        |                                                                                                                                                                                   |                  |
| Quelles modifications demandent une                                                   |
| vérification supplémentaire ?                                                         |                                                                                                                                                                                   |                  |
| Quels états prévoir pour chaque écran ?                                               |
Comment présenter une erreur sans détail
technique? |  |  |
|  |  |  |
| Que désigne un persona ? Que désigne un parcours utilisateur ? |  |  |
| Comment organiser un menu ? Que montre un tri par cartes ? |  |  |
| Que contient une charte graphique ? |  |  |
| Grille, échelle d'espacement, hiérarchie typographique : quelles pratiques
courantes ? |  |  |
| Quel contraste minimal recommandé ? Quelle taille pour une zone tactile ? |  |  |
| Que désigne un design system ? |  |  |
| Quels états faut-il dessiner pour un composant ? |  |  |
| Quels outils de maquette existent ? Comment mener un test avec peu
d'utilisateurs ? |  |  |


---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :**
+ connexion PDO

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction                                            | Fait | Date     | Réalisé par (ETU 1, ETU 2 ou les deux) |
| --------------------------------------------------- | ---- | -------- | -------------------------------------- |
| Liste                                               | [x]  | 08/12/26 | ETU004115                              |
| Pagination                                          | [x]  | 08/12/26 | ETU004115                              |
| Détail                                              | [x]  | 08/12/26 | ETU004193                              |
| Page 404 pour un identifiant inexistant             | [x]  | 08/12/26 | ETU004193                              |
| Formulaire de création avec validation côté serveur | [x]  | 08/12/26 | ETU004115                              |
| Modification                                        | [x]  | 08/12/26 | ETU004115                              |
| Suppression avec confirmation                       | [x]  | 08/12/26 | ETU004193                              |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**
+ nous avons cree un repository service pour gerer les regles metiers.
+ pour la validation des donnees, nous avons fait au niveau du model pour ne pas dupliquer le code

…

---

## Étape 7 : Authentification et rôles

| Fonction                             | Fait | Date       | Réalisé par (ETU 1, ETU 2 ou les deux) |
| ------------------------------------ | ---- | ---------- | -------------------------------------- |
| Inscription                          | [x]  | 07/12/2026 | ETU004193                              |
| Connexion avec mot de passe haché    | [x]  | 07/12/2026 | ETU004193                              |
| Déconnexion                          | [x]  | 08/12/2026 | ETU004115                              |
| Protection des pages selon le rôle   | [x]  | 08/12/2026 | ETU004115                              |
| Contrôle des droits sur chaque route | [x]  | 08/12/2026 | ETU004115                              |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …
+ Couleurs: bleu, blanc, vert
+ polices: Arial, sans-serif

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
| ---- | ----- | ------- | ------------- | -------- |
| …    | …     | …       | …             | …        |

---

## Répartition globale du travail

| Membre   | Principales contributions |
| -------- | ------------------------- |
| Membre 1 | …                         |
| Membre 2 | …                         |

---

## Bilan du binôme

**Points réussis :**
+ Utilisation git

**Difficultés principales du projet :**
+ Gestion des routes en fontion des roles

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …
+ routes, données envoyées, accès à la base

**Points à reprendre avec l'enseignant :** …
