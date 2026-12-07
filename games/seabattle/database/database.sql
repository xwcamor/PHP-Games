CREATE DATABASE IF NOT EXISTS seabattle_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE seabattle_db;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS games (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    status ENUM('setup', 'playing', 'player_won', 'opponent_won') NOT NULL DEFAULT 'setup',
    player_board LONGTEXT NULL,
    opponent_board LONGTEXT NULL,
    player_shots LONGTEXT NULL,
    opponent_shots LONGTEXT NULL,
    current_turn ENUM('player', 'opponent', 'none') NOT NULL DEFAULT 'player',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_games_user_status_updated (user_id, status, updated_at),
    CONSTRAINT fk_seabattle_games_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
