# Swifty Companions

Swifty Companions est une application mobile Flutter réalisée dans le cadre du cursus 42. Elle permet de rechercher un étudiant à partir de son login 42 et de consulter les informations de son profil.

## Fonctionnalités

- Connexion à l'API de 42 avec OAuth.
- Recherche d'un profil par login.
- Affichage des informations principales : photo, email, campus, portefeuille et niveau.
- Visualisation des compétences sous forme de radar et de barres de progression.
- Consultation des projets réussis ou échoués et de leurs notes.
- Renouvellement du jeton d'accès lorsqu'il expire.

## Captures d'écran

| Recherche d'un étudiant | Profil et compétences | Projets |
| --- | --- | --- |
| ![Écran de recherche](capture/capture.png) | ![Profil et compétences](capture/capture2.png) | ![Liste des projets](capture/capture3.png) |

## Prérequis

- Flutter et Dart installés.
- Un compte 42 et une application OAuth configurée sur l'intra 42.
- Pour compiler sur Android : JDK 17.

### Compatibilité Java et Gradle

La configuration Android utilise Android Gradle Plugin 8.1.2 et Gradle 8.2.1 (via le wrapper). Cette combinaison nécessite Java 17 pour exécuter Gradle. La cible Java 8 indiquée dans la configuration du projet ne change pas cette exigence : elle concerne le code compilé, pas la version du JDK utilisée par Gradle.

Si plusieurs versions de Java sont installées, vérifiez celle utilisée par Flutter avec `flutter doctor -v`. Au besoin, configurez le chemin de votre JDK 17 :

```bash
flutter config --jdk-dir=/chemin/vers/jdk-17
```

## Lancer le projet

1. Récupérer le projet et installer ses dépendances :

   ```bash
   git clone https://github.com/Skellax/42Post-Cursus.git
   cd 42Post-Cursus/swifty_companions
   flutter pub get
   ```

2. Créer un fichier `.env` à la racine du projet avec les identifiants de votre application OAuth :

   ```env
   CLIENT_ID=votre_client_id
   CLIENT_SECRET=votre_client_secret
   REDIRECT_URI=votre_redirect_uri
   ```

   La `REDIRECT_URI` doit correspondre à celle déclarée dans la configuration OAuth de 42.

3. Démarrer l'application sur un émulateur ou un appareil connecté :

   ```bash
   flutter run
   ```

Ne partagez pas votre fichier `.env` et ne publiez pas vos identifiants OAuth dans le dépôt.

## Technologies

- Flutter / Dart
- API de l'intra 42
- OAuth 2.0
