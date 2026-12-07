# Arkanoid

A PHP and MySQL Arkanoid game with user registration and login.

## Database setup

The application uses the `juego_arkanoid_db` database and the `usuarios` table.

You can import `database/db.sql` using phpMyAdmin. The application also creates the database and users table automatically on first request, provided the MySQL user has permission to create databases.

## MySQL connection

By default, the application expects a local MySQL server with user `root` and an empty password (the default Laragon setup). You can override the connection settings with these environment variables:

- `PHP_GAMES_DB_HOST`
- `PHP_GAMES_DB_USER`
- `PHP_GAMES_DB_PASSWORD`
