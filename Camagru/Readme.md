# Camagru

Camagru est une petite application web de partage de photos, réalisée dans le cadre du projet 42. Un utilisateur peut créer un compte, prendre une photo avec sa webcam ou importer une image, y placer des stickers, puis publier le résultat dans une galerie. Les autres utilisateurs peuvent consulter les photos, les aimer et les commenter.

## Fonctionnalités

- Inscription avec validation du compte par e-mail, connexion et déconnexion.
- Réinitialisation du mot de passe par e-mail.
- Éditeur d’images : webcam ou image importée, stickers déplaçables et redimensionnables, capture et galerie personnelle.
- Galerie publique paginée, avec affichage des likes et des commentaires.
- Page de détail d’une photo, ajout de commentaires et notifications par e-mail configurables dans le profil.
- Protection des formulaires par jeton CSRF.

## Aperçu

### Inscription

![Formulaire d’inscription](screenshots/Screenshot%20from%202026-12-19%2012-23-25.png)

### Éditeur et composition d’une image

![Éditeur avec webcam et stickers](screenshots/Screenshot%20from%202026-12-19%2012-27-26.png)

![Éditeur avec une image importée](screenshots/Screenshot%20from%202026-12-19%2012-29-04.png)

### Galerie et détail d’une photo

![Galerie publique](screenshots/Screenshot%20from%202026-12-19%2012-31-23.png)

![Détail d’une photo et commentaires](screenshots/Screenshot%20from%202026-12-19%2012-32-00.png)

## Technologies

- PHP 8.1 avec Apache, HTML, CSS et JavaScript sans framework front-end.
- MySQL 8.0, accès aux données avec PDO.
- Docker Compose pour lancer l’application et ses services.
- MailHog pour consulter localement les e-mails envoyés par l’application.

## Lancer le projet

Prérequis : Docker et Docker Compose (plugin `docker compose`).

1. À la racine du dépôt, créez un fichier `.env`. Le fichier est ignoré par Git. Exemple de configuration locale :

   ```dotenv
   APP_URL=http://localhost:8080
   APP_DEBUG=false

   MYSQL_HOST=mysql
   MYSQL_DATABASE=camagru
   MYSQL_USER=root
   MYSQL_PASSWORD=change-me
   MYSQL_ROOT_PASSWORD=change-me
   MYSQL_PORT=3306

   DB_HOST=mysql
   DB_DATABASE=camagru
   DB_USER=root
   DB_PASSWORD=change-me
   DB_ROOT_PASSWORD=change-me
   DB_PORT=3306
   ```

   Remplacez `change-me` par un mot de passe local de votre choix et gardez les deux valeurs de mot de passe cohérentes. Les variables `MYSQL_*` servent notamment à la configuration de Docker Compose ; l’application PHP lit les variables `DB_*`. `APP_URL` doit correspondre à l’adresse depuis laquelle vous ouvrez l’application.

2. Construisez les images et démarrez les services :

   ```bash
   docker compose up --build -d
   ```

3. Ouvrez l’application :

   - Camagru : [http://localhost:8080](http://localhost:8080)
   - MailHog : [http://localhost:8025](http://localhost:8025)
   - phpMyAdmin : [http://localhost:8081](http://localhost:8081)

   Pour phpMyAdmin, sélectionnez l’hôte `mysql` et connectez-vous avec les identifiants configurés pour MySQL (dans cet exemple : `root` et le mot de passe choisi).

L’application demande l’accès à la webcam au moment de l’activation. Les navigateurs autorisent généralement la webcam sur `localhost` ; pour un autre nom d’hôte, une connexion HTTPS peut être nécessaire.

### Commandes Docker utiles

```bash
docker compose ps                 # état des services
docker compose logs -f php-apache # journaux PHP/Apache
docker compose logs -f mysql      # journaux MySQL
docker compose down               # arrêter les services
```

Les données MySQL sont stockées dans le volume Docker `dbData`. Le script de création du schéma se trouve dans `mysql/init/01-create_base.sql` et est exécuté par MySQL lors de l’initialisation d’un volume vide. `docker compose down` conserve ce volume ; `docker compose down -v` le supprime également et efface les données de la base.

> **À noter pour les photos :** le script `build/server/entrypoint.sh` vide actuellement `public/gallery/` au démarrage du conteneur PHP. Les fichiers photo peuvent donc être supprimés lors d’un redémarrage, même si les enregistrements et les autres données de la base persistent. Évitez de redémarrer le conteneur si vous souhaitez conserver les photos actuelles.

## Comment l’application fonctionne

1. `public/index.php` démarre l’application et distribue la requête aux routeurs selon l’action demandée.
2. Les contrôleurs (`app/controllers/`) reçoivent les requêtes. Les services (`app/services/`) portent les opérations métier et les dépôts (`app/models/repository/`) exécutent les requêtes PDO.
3. Les modèles représentent les utilisateurs, les photos, les likes et les commentaires. Les vues PHP (`app/views/`) sont assemblées avec les gabarits (`app/templates/`).
4. Les scripts JavaScript de `public/scripts/` gèrent les interactions de la galerie et de l’éditeur, puis communiquent avec les contrôleurs.
5. Pour une capture, le navigateur envoie l’image de fond et les positions des stickers au serveur. PHP GD compose l’image finale en PNG, l’enregistre dans `public/gallery/` et ajoute ses informations à MySQL.

Les principales tables sont `users`, `password_reset_tokens`, `pictures`, `likes` et `comments`. Les relations entre photos, utilisateurs, likes et commentaires sont définies par des clés étrangères dans `mysql/init/01-create_base.sql`.

## Organisation du dépôt

```text
app/
  config/          chargement de la configuration et connexion MySQL
  controllers/     traitement des requêtes
  models/          modèles et dépôts de données
  routers/         distribution des actions
  services/        logique métier
  templates/       structure commune des pages
  utils/           sécurité, e-mails, notifications et journaux
  views/           pages de l’application
build/server/      image PHP/Apache et configuration du conteneur
mysql/init/        script d’initialisation du schéma SQL
public/            point d’entrée web, ressources statiques, stickers et galerie
screenshots/       captures d’écran du projet
```