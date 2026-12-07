<?php
declare(strict_types=1);

class Database {
    private string $host;
    private string $db_name = "juego_db";
    private string $username;
    private string $password;
    public ?PDO $conn = null;

    public function __construct() {
        $this->host = getenv('PHP_GAMES_DB_HOST') ?: '127.0.0.1';
        $this->username = getenv('PHP_GAMES_DB_USER') ?: 'root';
        $this->password = getenv('PHP_GAMES_DB_PASSWORD') ?: '';
    }

    public function getConnection(): ?PDO {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $exception) {
            error_log('Pac-Man database connection failed: ' . $exception->getMessage());
            http_response_code(500);
        }

        return $this->conn;
    }
}
