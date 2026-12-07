# PHP Games Collection

A centralized collection of 11 independent PHP games. Each project is kept in its own folder under `games/`, preserving its original source code, assets, and project structure.

## Games

- [Bomberman](games/bomberman/)
- [Arkanoid](games/arkanoid/)
- [Pac-Man](games/pacman/)
- [Ping Pong](games/pinpong/)
- [Sea Battle](games/seabattle/)
- [Sudoku](games/sudoku/)
- [Flappy Bird](games/flappy/)
- [Road Fighter](games/road_fighter/)
- [Memorama](games/memorama/)
- [Tic-Tac-Toe](games/tic-tac-toe/)
- [Shooter](games/shooter/)

## Run locally

1. Clone this repository into your local PHP web-server directory (for example, `www` in Laragon).
2. Start your web server.
3. Open `http://localhost/php_games/` in your browser.
4. Select a game from the collection.

Each game is an independent project and may use its own MySQL database. Before launching a game, check its folder for a README and import the SQL file in its `database/` directory when required. Database names and connection credentials are project-specific, so check the relevant PHP database configuration before running the game.

## Standalone collection

All 11 games are stored directly in this repository as independent projects. The original source repositories are not required to run this collection.
