# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Bryano310506 |
| ETU 1 (numéro étudiant du membre 1) | ETU004115 |
| Membre 2 (user git) | ma-Nekena |
| ETU 2 (numéro étudiant du membre 2) | ETU004193 |
| Contexte choisi (gargote, papeterie, autre) | clinique veterinaire |
| Nom du projet | Animalert |
| Adresse du dépôt Git | [https://github.com/Bryano310506/AnimalertFlight.git](https://github.com/Bryano310506/AnimalertFlight.git) |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [ ] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [ ] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 09/12/2026 |
| 2 | Commandes et lignes de commande | Terminé | 11/12/2026 |
| 3 | Tri, recherche et filtres | Terminé | 10/12/2026 |
| 4 | Formulaires complets | Terminé | 11/12/2026 |
| 5 | Suppression logique et suppression définitive | En cours | … |
| 6 | Tableau de bord | En cours | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | À faire | … |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | … | … |
| Liste des produits avec leur catégorie | [x] | … | ETU004115 |
| Détail d'un produit | [x] | … | ETU004115 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 09/12/26 | ETU004193 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 10/12/26 | ETU004193 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 07/12/2026 | les deux |
| Création d'une commande avec plusieurs lignes | [x] | 10/12/2026 | ETU004193 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 10/12/2026 | ETU004193 |
| Total de la commande recalculé à chaque modification des lignes | [x] | 11/12/2026 | ETU004193 |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [x] | 11/12/2026 | ETU004193 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 11/12/2026 | ETU004193 |
| Un utilisateur ne modifie que ses propres commandes | [x] | 11/12/2026 | ETU004193 |
| Annulation d'une commande par le gestionnaire | [x] | 11/12/2026 | ETU004193 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**
1. Le total d'une commande est la somme des sous-totaux de ses lignes : quantité × prix unitaire pour chaque produit.
2. Le prix unitaire est copié dans commande_ligne au moment de l'ajout du produit afin de conserver son prix à cette date.
3. Ainsi, si le prix du produit change plus tard dans la table produit, les anciennes commandes gardent leur montant d'origine.
…

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 10/12/2026 | ETU004115 |
| Recherche textuelle avec délai de déclenchement | [x] | 10/12/2026 | ETU004115 |
| Filtres (statut, date, catégorie) | [x] | 10/12/2026 | ETU004115 |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 10/12/2026 | ETU004115 |
| Message clair quand aucun résultat ne correspond | [x] | 10/12/2026 | ETU004115 |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**
D'abord, la requete envoyee par l user est intercepte par les routes et le redirige dans la fonction correspondant, sachant que la requete envoye les donnee de filtre par get, puis le controller appelle le logique metier corrsepondant qui se trouve dans services. et c est cette service qui appelle le modele et envoye les donnee correspondnat des filtre pour que le model manipule et execute la requete sql avec les donnees envoyes

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** …

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire       | Règles de validation                                     | Message d'erreur affiché                         |
| ---------------- | -------------------------------------------------------- | ------------------------------------------------ |
| form.php         | les champs ne doit pas etre vide                         | Le nom du chaamp est obligatoire                 |
| form.php         | les choix de dropdown doit avoir une valeur selectionnee | Veuillez sélectionner un type de produit valide. |
| form.php         | les donnees entre dans formulaire doit etre valide       | Le prix unitaire doit être un nombre valide.     |
| client-sasie.php | les champs ne doit pas etre vide                         | Le nom du chaamp est obligatoire                 |
| client-sasie.php | validation d'email                                       | Veuillez saisir une adresse email valide.        |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**

Nous avons choisi d'appliquer une suppression logique (`deleted_at`) aux données liées lorsque cela est nécessaire, plutôt que de supprimer définitivement les enregistrements associés.

Lorsqu'une entité est supprimée, ses relations sont traitées selon leur nature :
- **Commande :** les lignes de commande associées sont également supprimées logiquement.
- **Produit :** les anciennes lignes de commande sont conservées afin de préserver l'historique des achats.
- **Animal et propriétaire :** les associations entre eux sont conservées ou supprimées logiquement selon le cas, afin de préserver l'historique.
- **Consultation et ordonnance :** les données médicales liées sont conservées pour préserver l'historique médical.

**Justification :** cette règle permet de préserver l'intégrité et l'historique des données, d'éviter les pertes accidentelles et de maintenir la cohérence entre les différentes tables de la base de données.


---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :**
La modification du nom et de l'e-mail fonctionne correctement. Le changement de mot de passe nécessite la saisie de l'ancien mot de passe. Enfin, le rôle de l'utilisateur ne peut pas être modifié depuis le profil, même si un champ `id_role` est ajouté manuellement à la requête.

---
         
## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [ ] S'inscrire, puis se connecter
- [ ] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [ ] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [ ] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [ ] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
