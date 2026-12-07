# Shooter

A PHP, MySQL, JavaScript, and Canvas arcade shooter with user accounts and a leaderboard.

## Setup

1. Import `database/bd.sql` in phpMyAdmin.
2. The script creates the `juegos` database, `usuarios` accounts table, and `puntajes` leaderboard table.
3. By default, the connection uses MySQL at `127.0.0.1`, user `root`, and an empty password.
4. To override the connection, set `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD` in the PHP server environment.
5. Open the game folder, register an account, and then play.

Passwords are stored as password hashes. Scores are associated with the authenticated account on the server; submitted user IDs and names are not trusted.
