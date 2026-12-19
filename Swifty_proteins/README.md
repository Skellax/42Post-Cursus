# Swifty Proteins

Application Flutter réalisée dans le cadre du projet **Swifty Proteins** de 42. Elle permet de rechercher des ligands et d'explorer leur structure moléculaire en 3D depuis un appareil mobile.

## Captures d'écran

| Connexion | Liste des ligands |
| --- | --- |
| ![Écran de connexion](screenshots/Screenshot%20from%202026-12-19%2015-23-46.png) | ![Recherche et favoris](screenshots/Screenshot%20from%202026-12-19%2015-24-39.png) |

| Visualisation 3D — thème clair | Visualisation 3D — thème sombre |
| --- | --- |
| ![Molécule en thème clair](screenshots/Screenshot%20from%202026-12-19%2015-25-48.png) | ![Molécule en thème sombre](screenshots/Screenshot%20from%202026-12-19%2015-26-16.png) |

## Fonctionnalités

- Création de compte et connexion avec identifiants enregistrés localement.
- Authentification biométrique lorsqu'elle est disponible sur l'appareil.
- Recherche et filtrage des ligands, avec une liste de favoris.
- Visualisation 3D des atomes et des liaisons, avec rotation, déplacement et zoom.
- Sélection d'un atome pour afficher son élément chimique.
- Capture et partage de la visualisation.
- Thème clair et thème sombre.

Les données CIF des ligands sont récupérées en ligne depuis le dépôt RCSB. Une connexion Internet est donc nécessaire pour charger une molécule.

## Prérequis

- Flutter **3.47 ou supérieur** sur le canal stable.
- Dart **3.13.1 ou supérieur**.
- Un appareil Android connecté et autorisé pour le débogage USB.

Le projet cible les appareils mobiles. L'authentification locale/biométrique, le stockage sécurisé et le partage reposent sur des intégrations natives et ne sont pas destinés à un usage web ou desktop. Le rendu 3D avec `flutter_scene` nécessite également Flutter GPU.

## Installation et lancement

Depuis la racine du projet :

```bash
flutter pub get
flutter devices
flutter run -d "<device-id>" --enable-flutter-gpu
```

Remplacez `<device-id>` par l'identifiant affiché par `flutter devices`. Les guillemets sont utiles si l'identifiant contient des espaces.

La commande `flutter run -d "<device-id>" --enable-flutter-gpu` est correcte. L'option `--enable-flutter-gpu` est requise par `flutter_scene` pour activer le rendu 3D. Pour ce projet, il est recommandé d'utiliser un **téléphone physique** : le rendu `flutter_scene` peut être instable sur certains émulateurs.

## Tests et analyse

```bash
flutter analyze
flutter test
```
