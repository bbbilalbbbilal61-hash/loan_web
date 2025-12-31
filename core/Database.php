<?php
/**
 * Database Class
 * PDO wrapper with dual MySQL/PostgreSQL support
 */

class Database {
    private static $instance = null;
    private $connection;
    private $config;

    private function __construct() {
        $this->config = require __DIR__ . '/../config/database.php';
        $this->connect();
    }

    /**
     * Get singleton instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Get PDO connection
     */
    public static function getConnection() {
        return self::getInstance()->connection;
    }

    /**
     * Establish database connection
     */
    private function connect() {
        try {
            $dsn = $this->buildDSN();
            $this->connection = new PDO(
                $dsn,
                $this->config['user'],
                $this->config['pass'],
                $this->config['options']
            );
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    /**
     * Build DSN string based on database type
     */
    private function buildDSN() {
        $type = $this->config['type'];
        $host = $this->config['host'];
        $port = $this->config['port'];
        $name = $this->config['name'];

        if ($type === 'mysql') {
            return "mysql:host={$host};port={$port};dbname={$name};charset={$this->config['charset']}";
        } elseif ($type === 'pgsql') {
            return "pgsql:host={$host};port={$port};dbname={$name}";
        } else {
            die("Unsupported database type: {$type}");
        }
    }

    /**
     * Execute a query and return statement
     */
    public static function query($sql, $params = []) {
        $conn = self::getConnection();
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Fetch single row
     */
    public static function fetchOne($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetch();
    }

    /**
     * Fetch all rows
     */
    public static function fetchAll($sql, $params = []) {
        $stmt = self::query($sql, $params);
        return $stmt->fetchAll();
    }

    /**
     * Insert record and return last insert ID
     */
    public static function insert($table, $data) {
        // Normalize data for database compatibility
        $data = self::normalizeData($data);

        $columns = implode(', ', array_keys($data));
        $placeholders = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})";
        self::query($sql, $data);

        return self::getConnection()->lastInsertId();
    }

    /**
     * Update records
     */
    public static function update($table, $data, $where, $whereParams = []) {
        // Normalize data for database compatibility
        $data = self::normalizeData($data);

        $setParts = [];
        foreach (array_keys($data) as $key) {
            $setParts[] = "{$key} = :{$key}";
        }
        $setClause = implode(', ', $setParts);

        $sql = "UPDATE {$table} SET {$setClause} WHERE {$where}";
        $params = array_merge($data, $whereParams);

        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Delete records
     */
    public static function delete($table, $where, $params = []) {
        $sql = "DELETE FROM {$table} WHERE {$where}";
        $stmt = self::query($sql, $params);
        return $stmt->rowCount();
    }

    /**
     * Begin transaction
     */
    public static function beginTransaction() {
        return self::getConnection()->beginTransaction();
    }

    /**
     * Commit transaction
     */
    public static function commit() {
        return self::getConnection()->commit();
    }

    /**
     * Rollback transaction
     */
    public static function rollback() {
        return self::getConnection()->rollBack();
    }

    /**
     * Normalize data for database compatibility
     * Handles boolean conversion for PostgreSQL
     */
    private static function normalizeData($data) {
        $config = require __DIR__ . '/../config/database.php';
        $isPostgres = ($config['type'] ?? 'mysql') === 'pgsql';

        foreach ($data as $key => $value) {
            // Handle boolean values for PostgreSQL
            if (is_bool($value)) {
                if ($isPostgres) {
                    // PostgreSQL accepts 'true'/'false' strings or actual booleans
                    $data[$key] = $value ? 't' : 'f';
                } else {
                    // MySQL accepts 1/0 for booleans
                    $data[$key] = $value ? 1 : 0;
                }
            }
            // Handle empty strings that should be null
            elseif ($value === '') {
                $data[$key] = null;
            }
        }

        return $data;
    }

    /**
     * Check if using PostgreSQL
     */
    public static function isPostgres() {
        $config = require __DIR__ . '/../config/database.php';
        return ($config['type'] ?? 'mysql') === 'pgsql';
    }
}
