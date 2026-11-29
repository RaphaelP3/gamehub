# Soirées Jeux de Société

## Présentation du site

C'est un site qui présente un catalogue de jeux de société et qui permet de réserver une place pour des soirées jeux organisées autour de ces jeux.
Gamehub est un site qui possède une liste de jeux de sociétés et qui permet de réserver des soirées de jeux de société en fonction de la liste présente sur le site. 

### Les actions du site

Visiteur :

* Il peut consulter la liste des jeux et des soirées.
* Il peut trier les jeux de société et les soirées avec une barre de recherche pour chacun. 
* Il peut voir la description des jeux et la description des soirées. 

Utilisateur connecté :

* Il peut réserver une place pour une soirée, il peut réserver pour plusieurs soirées. 
* Il peut consulter ses réservations. 
* Il peut annuler ses réservations. 

Administrateur :

* Il peut gérer les jeux, les soirées ou les catégories de jeux. 
* Il peut aussi accéder de façon plus rapide à un tableau de bord EasyAdmin pour tout avoir sur la même page, il faut aller dans la barre de recherche du navigateur et taper "/admin" après "localhost:8000", il peut également gérer les utilisateurs depuis ce tableau de bord. 

### Fonctionnement des réservations

- On ne peut pas réserver une soirée dont la date est déjà passée.
- On ne peut réserver qu'une seule place par soirée.
- Si la soirée est complète (plus de places disponibles), on reçoit un message et la réservation échoue.

### Contraintes pour l'administrateur

- Il ne peut pas supprimer une catégorie qui contient encore des jeux.
- Il ne peut pas supprimer un jeu utilisé par au moins une soirée.
- Il ne peut pas baisser la capacité d'une soirée en dessous du nombre de places déjà réservées.
- Si il supprime une soirée, les réservations de cette soirée sont aussi supprimées.


### Les rôles des existants pour les utilisateurs

* ROLE_USER -> Rôle initial à la création d'un utilisateur. 
* ROLE_ADMIN -> Rôle permettant de gérer les jeux, les soirées et les catégories, il faut modifier la base de données pour le créer.

### Fonctionnement du site

- A l'inscription, le compte est enregistré dans la base de donnés avec le nom, le prénom, l'adresse mail et le mot de passe hashé. 
- Si le compte existe déjà, on est informé avec un message. 
- Les créations des jeux et des soirées sont enregistrées dans la base de données. 
- Une action entraine l'affichage d'un message de succès ou d'erreur. 
- On peut se déconnecter d'une session. 



## Installation du projet

Pour lancer le projet, il faut avoir PHP 8.4 ou une version supérieure, avoir Composer et MySQL.
Pour voir si PHP et Composer sont installés dans le terminal :

* php -v
* composer --version
* php -m | findstr /i pdo_mysql 

### Récupérer le projet

Dans un navigateur :
* https://github.com/NOM_UTILISATEUR/NOM_DU_REPO  (Pour récupérer le repo manuellement avec l'adresse)

Sur VS Code, dans un nouveau dossier :
* git clone https://github.com/NOM_UTILISATEUR/NOM_DU_REPO.git
* cd NOM\_DU\_REPO

### Installer les dépendances

* composer install

(Permet l'installation de Symfony, Doctrine, Twig, EasyAdmin et Symfony UX)

### Configurer la connexion

Il faut créer un fichier .env.local à la racine du projet et y mettre la ligne ci-dessous en l'adaptant en fonction du nom d'utilisateur, du mot de passe (si on en a un sur MySQL), du nom de la base de données et de la version de MySQL :

* DATABASE\_URL="mysql://root:ton\_mot\_de\_passe\_mysql@127.0.0.1:3306/nom\_de\_bdd?serverVersion=8.0.32&charset=utf8mb4"

(Le fichier .env.local n'est pas envoyé sur GitHub, le mot de passe reste donc sur ton ordinateur)

### Créer la base de données

Il faut être à la racine du projet et taper les commandes suivantes dans le terminal :

* php bin/console doctrine:database:create
* php bin/console doctrine:migrations:migrate

(La première crée la base de données, la seconde crée toutes les tables)

### Créer un compte administrateur

Il faut d'abord créer un compte normal avec la page "S'inscrire", puis lui donner le rôle administrateur avec la commande suivante (en remplaçant l'adresse email) :

* php bin/console dbal:run-sql "UPDATE user SET roles = '[\"ROLE\_ADMIN\"]' WHERE email = 'ton@email.fr'"

Il faut ensuite se déconnecter puis se reconnecter pour que le rôle soit pris en compte.

### Lancer le site

Il faut être à la racine du projet et ensuite taper une des commandes suivantes dans le terminal :

* symfony serve  (avec la Symfony CLI)
* php -S localhost:8000 -t public  (sans la Symfony CLI)

Ensuite il faut ouvrir http://localhost:8000/game dans son navigateur.

Pour utiliser le site :

* Clique sur "Se connecter pour réserver" puis sur "S'inscrire" et crée un compte (nom, prénom, email et mot de passe obligatoires).
* Connecte-toi avec ton email et ton mot de passe.
* Réserve une soirée avec le bouton "Réserver".
* Retrouve tes réservations avec le bouton "Mes réservations".