# Memorama

A PHP and MySQL memory matching game.

## Setup

1. Import `database/memorama_db.sql` in phpMyAdmin.
2. The script creates the `memorama_db` database and `users` table.
3. By default, the connection uses MySQL at `127.0.0.1`, user `root`, and an empty password.
4. To override the connection, set `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD` in the PHP server environment.
5. Open the game folder and register an account. There is no default account in a fresh installation.

New passwords are stored as hashes. Passwords created by older versions are upgraded to hashes after a successful login.
