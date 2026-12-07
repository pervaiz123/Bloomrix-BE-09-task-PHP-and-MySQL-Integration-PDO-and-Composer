<?php

declare(strict_types=1);

namespace BloomRix\BE09\Database;

use PDO;
use PDOException;
use RuntimeException;
use Throwable;

final class Database
{
    private ?PDO $connection = null;

    public function __construct(
        private readonly array $config
    ) {
    }

    /**
     * Create or reuse the PDO database connection.
     */
    public function getConnection(): PDO
    {
        if ($this->connection instanceof PDO) {
            return $this->connection;
        }

        $host = (string) ($this->config['host'] ?? '127.0.0.1');
        $port = (int) ($this->config['port'] ?? 3306);
        $database = (string) ($this->config['database'] ?? '');

        if (
            $database === ''
            || !preg_match('/^[a-zA-Z0-9_]+$/', $database)
        ) {
            throw new RuntimeException(
                'Invalid database configuration.'
            );
        }

        if ($port < 1 || $port > 65535) {
            throw new RuntimeException(
                'Invalid MySQL port configuration.'
            );
        }

        $username = (string) ($this->config['username'] ?? '');
        $password = (string) ($this->config['password'] ?? '');

        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
            $host,
            $port,
            $database
        );

        try {
            $this->connection = new PDO(
                $dsn,
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_STRINGIFY_FETCHES => false,
                ]
            );
        } catch (PDOException $exception) {
            throw $exception;
        }

        return $this->connection;
    }

    /**
     * Execute related database operations atomically.
     */
    public function transaction(callable $callback): mixed
    {
        $pdo = $this->getConnection();

        if ($pdo->inTransaction()) {
            throw new RuntimeException(
                'Nested transactions are not supported.'
            );
        }

        $pdo->beginTransaction();

        try {
            $result = $callback($pdo);

            $pdo->commit();

            return $result;
        } catch (Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            throw $exception;
        }
    }
}