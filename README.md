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

Each game is an independent project and uses its own MySQL database. Before launching a game, check its folder for a README and import the SQL file in its `database/` directory when required. All updated database connections support the shared environment variables `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD`. Defaults are `127.0.0.1`, `root`, and an empty password (the usual Laragon local setup).

## Standalone collection

All 11 games are stored directly in this repository as independent projects. The original source repositories are not required to run this collection.
