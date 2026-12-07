# Sea Battle

A PHP and MySQL battleship game against a computer opponent.

## Setup

1. Create the database by importing `database/database.sql` in phpMyAdmin.
2. The script creates the `seabattle_db` database, the `users` table, and the `games` table.
3. By default, the connection uses MySQL at `127.0.0.1`, user `root`, and an empty password.
4. To override the connection, set `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD` in the PHP server environment.
5. Open the game folder in your browser and register an account.

The game stores the two boards, the player's shots, the computer's shots, the game status, and its update timestamp in the `games` table.
