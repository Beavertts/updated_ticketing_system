<?php

/**
 * Database connection wrapper.
 */
class Database
{
    private $connection;

    public function __construct()
    {
        require_once __DIR__ . '/Config.php';

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';

        $this->connection = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    public function getConnection()
    {
        return $this->connection;
    }

    public function connect()
    {
        return $this->connection;
    }
}