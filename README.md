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
- Nettoyer le répertoire "_output" et le code généré par Codeception :
```
composer test:codeception
```
-  Exécution des étapes db :
```
composer db
```

- Etapes db :
      - Destruction forcée de la base de données :
      ```
      composer db:destruct
      ```
      - Création de la base de données :
      ```
      composer db:create
      ```
      - Application des migrations successives sans questions interactives :
      ```
      composer db:apply
      ```
      - Génération des données factices sans questions interactives :
      ```
      composer db:generate
      ```

