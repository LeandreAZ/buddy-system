# Buddy System

Application web de parrainage et d'accompagnement d'étudiants internationaux, développée avec **Symfony** dans le cadre d'un projet académique réalisé en équipe à l'**Université de Reims**.

> Ce dépôt constitue une version publique du projet d'origine. Les informations personnelles, identifiants universitaires et éléments propres à l'infrastructure utilisée pendant le développement ont été retirés.

---

## Contexte

Buddy System a été réalisé dans le cadre d'une **SAE de BUT Informatique à l'Université de Reims**, par une équipe de quatre étudiants.

L'objectif du projet était de concevoir une application web permettant de faciliter l'intégration d'étudiants internationaux en les mettant en relation avec des étudiants locaux et des familles d'accueil.

Le projet nous a permis de travailler sur plusieurs aspects du développement d'une application web complète : conception du modèle de données, authentification, gestion des utilisateurs et des rôles, relations entre entités, formulaires, recherche, messagerie, administration, internationalisation et tests automatisés.

---

## Présentation

**Buddy System** centralise plusieurs outils destinés à faciliter les échanges et l'accompagnement des étudiants internationaux.

La plateforme permet notamment de créer et gérer un profil, rechercher d'autres utilisateurs, établir un parrainage, rejoindre des familles d'accueil, organiser des événements et communiquer au travers de conversations privées ou de groupe.

L'application dispose également d'une interface d'administration et d'une interface disponible en français et en anglais.

---

## Technologies

### Backend

- **PHP 8.2+**
- **Symfony 7.4**
- **Doctrine ORM**
- **Doctrine DBAL**
- **Symfony Security**
- **Symfony Forms**
- **Symfony Translation**

### Frontend

- **Twig**
- **JavaScript**
- **Symfony AssetMapper / Importmap**
- **Stimulus**
- **Symfony UX Turbo**

### Administration et données

- **EasyAdmin 4**
- **Doctrine Fixtures**
- **FakerPHP**
- **Zenstruck Foundry**

### Qualité et tests

- **PHPUnit**
- **Codeception**
- **PHP CS Fixer**
- **Twig CS Fixer**

---

# Fonctionnalités

## Authentification et profils

L'application possède un système d'inscription et d'authentification basé sur Symfony Security.

Chaque utilisateur dispose d'un profil contenant notamment :

- nom et prénom ;
- date de naissance ;
- adresse et ville ;
- nationalité ;
- langue ;
- biographie ;
- centres d'intérêt ;
- avatar ;
- statut d'étudiant international ou local ;
- informations liées au parrainage.

Les utilisateurs authentifiés peuvent consulter et modifier leurs informations ainsi que leur avatar.

---

## Recherche d'utilisateurs

Une interface de recherche permet de retrouver les autres utilisateurs de la plateforme.

La recherche peut notamment s'appuyer sur les informations présentes dans leur profil.

Depuis les résultats, il est possible de :

- consulter un profil ;
- contacter un utilisateur ;
- accéder au système de parrainage.

---

## Parrainage

Buddy System permet de créer une relation de parrainage entre utilisateurs.

Un utilisateur peut devenir le parrain d'un étudiant qui n'en possède pas encore. Cette relation est directement représentée dans le modèle de données de l'application.

Le profil permet ensuite de retrouver les informations associées au parrainage.

---

## Familles d'accueil

L'application permet de créer et gérer des groupes représentant des familles d'accueil.

Un utilisateur peut :

- créer une famille ;
- rechercher des familles ;
- rejoindre une famille ;
- quitter une famille ;
- consulter ses membres ;
- consulter le profil d'un membre.

Chaque famille possède également un fondateur disposant de droits supplémentaires sur sa gestion.

---

## Événements

Les utilisateurs peuvent créer des événements et participer à ceux proposés sur la plateforme.

Un événement possède notamment :

- un nom ;
- un lieu ;
- une date de début et de fin ;
- un type ;
- une description ;
- un créateur ;
- une liste de participants.

Les utilisateurs peuvent rechercher les événements disponibles et retrouver ceux auxquels ils participent.

La modification et la suppression d'un événement sont réservées à son créateur ou à un administrateur.

---

## Messagerie

Buddy System intègre un système de conversations entre utilisateurs.

Il permet de :

- créer une conversation avec un ou plusieurs utilisateurs ;
- retrouver ses conversations ;
- rechercher une conversation ;
- consulter l'historique des messages ;
- envoyer de nouveaux messages ;
- ajouter des participants ;
- quitter une conversation ;
- contacter directement un utilisateur depuis son profil.

Lorsqu'un utilisateur contacte une personne avec laquelle une conversation existe déjà, l'application peut réutiliser cette conversation au lieu d'en créer une nouvelle.

Les nouveaux messages sont récupérés par l'interface via des requêtes HTTP vers des endpoints JSON.

---

## FAQ interactive

L'application propose une aide interactive accessible depuis l'interface.

Cette FAQ guide l'utilisateur vers différentes fonctionnalités de Buddy System à partir d'un ensemble de questions et réponses prédéfinies.

Elle peut notamment aider à :

- rechercher un parrain ;
- créer un événement ;
- modifier son profil ;
- contacter un utilisateur ;
- rejoindre une famille ;
- créer un compte.

L'interface adapte ses réponses et ses redirections à la langue actuellement utilisée.

---

## Internationalisation

L'interface prend en charge le **français et l'anglais** grâce au composant Translation de Symfony.

Les traductions couvrent notamment les interfaces utilisateur, l'administration, les formulaires et la FAQ interactive.

---

## Administration

Une interface basée sur **EasyAdmin** permet aux administrateurs de gérer les principales données de l'application.

Elle fournit notamment des interfaces de gestion pour :

- les utilisateurs ;
- les familles ;
- les événements.

L'accès est réservé aux utilisateurs disposant des permissions nécessaires.

---

# Architecture des données

Le modèle repose principalement sur cinq entités métier.

### `User`

Représente un utilisateur de Buddy System.

L'entité centralise les informations du profil, les données d'authentification, les rôles, le statut de l'utilisateur, son avatar et ses relations avec les autres fonctionnalités de la plateforme.

Une relation récursive entre utilisateurs permet de représenter le système **parrain / filleuls**.

### `Famille`

Représente une famille ou un groupe d'accueil.

Une relation Many-to-Many relie les familles à leurs membres, tandis qu'un utilisateur est identifié comme fondateur de chaque famille.

### `Evenement`

Représente un événement organisé sur la plateforme.

Les participants sont associés aux événements via une relation Many-to-Many.

### `Chat`

Représente une conversation.

Une conversation peut contenir plusieurs participants.

### `Message`

Représente un message envoyé dans une conversation et conserve notamment son contenu, son auteur et sa date d'envoi.

---

## Relations principales

```text
User ───── parrain / filleuls ───── User
 │
 ├──── N:N ──── Famille
 │
 ├──── N:N ──── Evenement
 │
 └──── N:N ──── Chat
                   │
                   └──── 1:N ──── Message
                                   │
                                   └──── auteur : User
```

Des diagrammes de conception réalisés pendant le projet sont également disponibles dans les ressources du dépôt.

---

# Installation

## Prérequis

Pour exécuter le projet localement :

- **PHP 8.2 ou supérieur**
- **Composer**
- une base de données compatible avec Doctrine
- **Symfony CLI** recommandé pour le serveur de développement

---

## Cloner le projet

```bash
git clone https://github.com/<username>/sae-buddy-system.git
cd sae-buddy-system
```

Remplacez `<username>` par le compte GitHub hébergeant le dépôt.

---

## Installer les dépendances

```bash
composer install
```

Les scripts Composer configurés dans le projet installent également les ressources nécessaires à Symfony.

Si nécessaire, les ressources peuvent être préparées manuellement avec :

```bash
php bin/console importmap:install
php bin/console assets:install --symlink --relative
```

---

# Configuration de la base de données

La connexion à la base de données est configurée à l'aide de la variable `DATABASE_URL`.

Pour une installation locale, créez de préférence un fichier `.env.local` afin de ne pas modifier la configuration versionnée.

Exemple avec MariaDB :

```env
DATABASE_URL="mysql://user:password@127.0.0.1:3306/buddy_system?serverVersion=10.11.2-MariaDB&charset=utf8mb4"
```

Adaptez le nom d'utilisateur, le mot de passe, l'hôte et la version du serveur à votre environnement.

---

## Initialiser la base de données

Le projet fournit un script Composer permettant de recréer la base, appliquer les migrations et charger les fixtures :

```bash
composer db
```

Cette commande **supprime et recrée la base de données configurée**. Elle doit donc uniquement être utilisée sur un environnement de développement ou de test.

Il est également possible d'exécuter séparément les commandes Doctrine nécessaires selon l'environnement utilisé.

---

# Lancer l'application

Avec le script Composer :

```bash
composer start
```

ou directement avec Symfony CLI :

```bash
symfony serve
```

Symfony CLI indique ensuite l'adresse locale utilisée par le serveur.

---

# Données de démonstration

Le projet contient des fixtures permettant de générer des utilisateurs, familles, événements, conversations et messages fictifs.

Des comptes de démonstration sont notamment disponibles après chargement des fixtures :

| Rôle                   | Identifiant                 | Mot de passe |
| ---------------------- | --------------------------- | ------------ |
| Administrateur         | `root@example.com`          | `test`       |
| Utilisateur local      | `user@example.com`          | `test`       |
| Étudiant international | `userforeigner@example.com` | `test`       |

Ces comptes et les autres données générées sont exclusivement destinés au développement et à la démonstration.

---

# Qualité du code

## PHP

Vérifier le formatage PHP sans modifier les fichiers :

```bash
composer test:phpcs
```

Appliquer automatiquement les corrections :

```bash
composer fix:phpcs
```

## Twig

Vérifier les templates :

```bash
composer test:twigcs
```

Appliquer les corrections :

```bash
composer fix:twigcs
```

## Vérification globale

```bash
composer test
```

Pour appliquer les corrections PHP et Twig :

```bash
composer fix
```

---

# Tests

Le projet utilise **Codeception** pour ses tests applicatifs et possède également une configuration PHPUnit.

La suite Codeception contient notamment des scénarios portant sur :

- les événements ;
- la navigation ;
- la recherche d'étudiants.

Pour préparer l'environnement de test puis exécuter la suite Codeception :

```bash
composer test:codeception
```

Le script recrée automatiquement la base de données de test, charge les fixtures puis lance les tests.

---

# Administration

L'interface EasyAdmin est accessible avec un compte administrateur via :

```text
/fr/admin
```

ou :

```text
/en/admin
```

selon la langue utilisée.

---

# À propos de cette version publique

Buddy System a initialement été développé dans un environnement académique et collaboratif à l'**Université de Reims**.

Cette version publique est destinée à présenter le projet et son implémentation technique. Les informations permettant d'identifier les membres de l'équipe, les comptes universitaires, les anciennes adresses de déploiement et les références à l'infrastructure interne ont été retirées.

Le projet reste présenté comme un **travail collectif réalisé par une équipe de quatre étudiants de l'Université de Reims**.
