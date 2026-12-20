# Symfony 7.4

## Auteur
Ethan PILIA (`pili0002`)

## Fonctionnalités
- **Contacts** : liste triée par nom puis prénom, recherche par nom ou prénom, fiche détaillée (adresse mail, téléphone, catégorie)
- **Catégories** : liste avec le nombre de contacts de chaque catégorie, liste des contacts d'une catégorie
- **Formulaires** : création, modification et suppression (avec confirmation) d'un contact, avec validation des données (longueurs, adresse mail, téléphone français)
- **Authentification** : connexion / déconnexion par formulaire
- **Autorisations** :
    - consultation des contacts : tout le monde
    - catégories et création d'un contact : utilisateurs connectés
    - modification et suppression d'un contact : administrateurs
- **Back-office** (EasyAdmin) réservé aux administrateurs : gestion des catégories, des contacts et des utilisateurs (avec hachage du mot de passe)

## Prérequis
- **PHP 8.2** ou **supérieur**, avec les extensions `ctype`, `iconv`, `intl`, `pdo_mysql` et `pdo_sqlite` (utilisée par les tests)
- **Composer**
- **Symfony CLI** (pour `composer start`)
- Un serveur **MariaDB / MySQL**

## Installation / Configuration
1. Cloner le dépôt :
```
git clone https://iut-info.univ-reims.fr/gitlab/pili0002/symfony-contacts.git
```
2. Installer les dépendances :
```
composer install
```
3. Configurer la base de données (voir ci-dessous)
4. Créer la base de données et la remplir avec les données de démonstration :
```
composer db
```
5. Lancer le serveur web local :
```
composer start
```
L'application est ensuite accessible à l'adresse indiquée par la commande (par défaut <http://127.0.0.1:8000>).

## Configuration de la base de données
Les paramètres de connexion ne doivent pas être écrits dans le fichier `.env`, qui est versionné. Créez un fichier `.env.local` (ignoré par Git) à la racine du projet et indiquez-y votre connexion :
```
DATABASE_URL="mysql://identifiant:mot_de_passe@serveur:3306/nom_de_la_base?serverVersion=11.8.3-MariaDB&charset=utf8mb4"
```
Remplacez `identifiant`, `mot_de_passe`, `serveur` et `nom_de_la_base` par vos propres valeurs, et `serverVersion` par la version de votre serveur.

Les tests utilisent une base SQLite séparée, configurée dans `.env.test` : aucune configuration n'est nécessaire.

## Scripts
- Lancer le serveur Web local :
```
composer start
```
- Vérification du code par PHP CS Fixer :
```
composer test:phpcs
```
- Correction du code par PHP CS Fixer :
```
composer fix:phpcs
```
- Vérification du code par Twig CS Fixer :
```
composer test:twigcs
```
- Correction du code par Twig CS Fixer :
```
composer fix:twigcs
```
- Lancement des tests fonctionnels Codeception (nettoyage de `tests/_output`, recréation de la base de test, exécution des tests) :
```
composer test:codeception
```
- Effectuer toutes les vérifications :
```
composer test
```
- Effectuer toutes les corrections :
```
composer fix
```
-  Exécution des étapes db (Destruction, Création, Application, Génération) :
```
composer db
```

## Utilisateurs de démonstration
| Rôle | Identifiant | Mot de passe |
| --- | --- | --- |
| Administrateur (Tony Stark) | `root@example.com` | `test` |
| Utilisateur (Peter Parker) | `user@example.com` | `test` |
| 10 Autres Utilisateurs | de forme `user-123@example.com` | `test` |

## Données de démonstration
`composer db` génère :
- les catégories listées dans `src/DataFixtures/data/Category.json`, plus une catégorie aléatoire qui ne contient aucun contact
- 150 contacts, dont 90 % sont associés à une catégorie aléatoire
- les 12 utilisateurs ci-dessus

## Pages principales
| Adresse | Description | Accès |
| --- | --- | --- |
| `/contact` | Liste et recherche des contacts | Tout le monde |
| `/contact/{id}` | Fiche d'un contact | Tout le monde |
| `/contact/create` | Création d'un contact | Utilisateur connecté |
| `/contact/{id}/update` | Modification d'un contact | Administrateur |
| `/contact/{id}/delete` | Suppression d'un contact | Administrateur |
| `/category` | Liste des catégories | Utilisateur connecté |
| `/category/{id}` | Contacts d'une catégorie | Utilisateur connecté |
| `/login` et `/logout` | Connexion et déconnexion | Tout le monde |
| `/admin` | Back-office / Dashboard Admin | Administrateur |
