<?php

declare(strict_types=1);

final class Database
{
    private PDO $pdo;

    /**
     * @param array{host: string, port: string, name: string, user: string, password: string} $config
     */
    public function __construct(array $config)
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            $config['host'],
            $config['port'],
            $config['name']
        );

        $this->pdo = new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public function initialize(): void
    {
        $this->pdo->exec(
            'CREATE TABLE IF NOT EXISTS url (
                id BIGSERIAL PRIMARY KEY,
                short_id VARCHAR(255) NOT NULL UNIQUE,
                long_url TEXT NOT NULL
            )'
        );
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }
}
