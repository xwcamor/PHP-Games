CREATE DATABASE IF NOT EXISTS juegos
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE juegos;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS puntajes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    puntaje INT UNSIGNED NOT NULL,
    nombre_usuario VARCHAR(20) NOT NULL,
    fecha_puntaje TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_puntajes_ranking (puntaje DESC, fecha_puntaje ASC),
    INDEX idx_puntajes_usuario (usuario_id),
    CONSTRAINT fk_shooter_puntajes_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
