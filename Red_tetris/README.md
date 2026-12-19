# Red Tetris

Red Tetris est un jeu de Tetris réalisé avec React et NestJS. Il propose un
mode solo jouable dans le navigateur et un mode multijoueur en temps réel,
jusqu'à deux joueurs dans une même partie.

## Captures d'écran

### Accueil

Depuis l'accueil, indiquez un pseudo et, si vous voulez rejoindre une partie
existante, son identifiant.

![Écran d'accueil](<screenshots/Screenshot from 2026-12-19 14-13-31.png>)

### Mode solo

![Partie en mode solo](<screenshots/Screenshot from 2026-12-19 14-17-05.png>)

## Technologies

- **Client** : React, React Router et Socket.IO Client
- **Serveur** : NestJS, TypeScript et Socket.IO
- **Échanges multijoueurs** : WebSocket via Socket.IO

## Prérequis

- Node.js et npm

Le client et le serveur ont chacun leur propre `package.json` et leurs propres
dépendances. Il faut donc installer les dépendances dans les deux dossiers.

## Installation et lancement

Ouvrez deux terminaux à la racine du projet.

### 1. Démarrer le serveur

Dans le premier terminal :

```bash
cd server
npm install
npm run start:dev
```

Le serveur NestJS écoute sur `http://localhost:3000`. Gardez ce terminal ouvert
pendant la partie.

### 2. Démarrer le client

Dans le deuxième terminal :

```bash
cd client
npm install
npm start
```

Le navigateur s'ouvre sur le client React. Comme le serveur utilise déjà le port
`3000`, Create React App peut proposer de démarrer le client sur `3001` :
acceptez cette proposition.

Pour le mode solo, seul le client est nécessaire. Le serveur est requis pour le
mode multijoueur.

## Comment jouer

1. Sur la page d'accueil, saisissez un pseudo.
2. Laissez l'identifiant de partie vide pour en créer une, ou entrez un
   identifiant existant pour la rejoindre.
3. Choisissez le mode solo ou multijoueur.
4. En multijoueur, partagez l'identifiant de la partie avec l'autre joueur. Une
   partie accepte deux joueurs ; le premier joueur dans la salle en est l'hôte
   et peut démarrer lorsque les deux joueurs sont connectés.

### Contrôles

| Touche | Action |
| --- | --- |
| `←` / `→` | Déplacer la pièce |
| `↑` | Tourner la pièce |
| `↓` | Descendre la pièce |
| `Espace` | Chute rapide |
| `P` | Mettre en pause ou reprendre (solo) |

## Organisation du projet

```text
client/
  src/
    App.jsx                 Routes de l'application
    socket.js               Connexion Socket.IO au serveur local
    components/
      HomePage.jsx          Accueil et choix du pseudo/de la partie
      GamePage.jsx          Sélection du mode
      TetrisSolo.jsx        Logique et écran du mode solo
      TetrisGame.jsx        Écran du mode multijoueur
      GameAera.jsx          Composition de la zone de jeu
      GameBoard.jsx         Affichage de la grille
server/
  src/
    main.ts                 Démarrage du serveur sur le port 3000
    tetris.gateway.ts       Événements Socket.IO et boucle du jeu
    game/
      game.ts               État et règles d'une partie
      room.ts               Salle et gestion des joueurs
      player.ts             État d'un joueur et de sa grille
      piece.ts              Pièces et sac de pièces
screenshots/                Captures d'écran du projet
```

Le mode solo gère sa partie côté client dans `TetrisSolo.jsx`. En multijoueur,
le serveur conserve l'état des salles et des joueurs ; le client envoie les
commandes et reçoit les mises à jour en temps réel.

## Tests

Lancer les tests du client :

```bash
cd client
npm test -- --watchAll=false
```

Lancer les tests du serveur :

```bash
cd server
npm test
```
