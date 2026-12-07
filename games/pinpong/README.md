# Ping Pong

A PHP and MySQL ping-pong game with user accounts, profile avatars, and a local two-player canvas match.

## Setup

1. Import `database/pingpong_db.sql` in phpMyAdmin. It creates the `pingpong_db` database and `usuarios` table.
2. The default MySQL connection is `127.0.0.1`, user `root`, with an empty password.
3. Set `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD` in the PHP server environment when your MySQL credentials differ.
4. Open the collection catalogue and select Ping Pong, or open this folder directly.

The routes, stylesheets, JavaScript, sounds, and avatar uploads use paths relative to this project folder so it can run under `/php_games/games/pinpong/` without relying on the old `/pingpong_game/` URL.
