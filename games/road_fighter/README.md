# Road Fighter

A PHP and JavaScript canvas driving game.

## Setup

1. Import `database/db.sql` in phpMyAdmin.
2. The script creates the `road_fighter` database and `users` table.
3. By default, the connection uses MySQL at `127.0.0.1`, user `root`, and an empty password.
4. To override the connection, set `PHP_GAMES_DB_HOST`, `PHP_GAMES_DB_USER`, and `PHP_GAMES_DB_PASSWORD` in the PHP server environment.
5. Open the game folder, create an account through `register.php`, and play.

New passwords are hashed. Existing accounts that still contain the old plain-text password format are upgraded to a password hash after a successful login. When upgrading an existing installation, import `database/db.sql` again first; its `ALTER TABLE` statement expands the old password column to 255 characters without deleting users.
