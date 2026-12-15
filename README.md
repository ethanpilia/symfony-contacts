# Symfony 7.4

## Auteur
Ethan PILIA (`pili0002`)

## Installation / Configuration
- Installation et configuration de Symfony
- Ecriture du README.md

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
- Effectuer toutes les vérifications :
```
composer test
```
- Effectuer toutes les corrections :
```
composer fix
```
- Initialisation de la base de données avant de lancer les tests :
```
composer test:codeception
```
-  Exécution des étapes db (Destruction, Création, Application, Génération) :
```
composer db
```

## Configuration de la base de données


## Utilisateurs de démonstration
| Rôle | Identifiant | Mot de passe |
| --- | --- | --- |
| Administrateur (Tony Stark) | `root@example.com` | `test` |
| Utilisateur (Peter Parker) | `user@example.com` | `test` |
| 10 Autres Utilisateurs | de forme `user-123@example.com` | `test` |

