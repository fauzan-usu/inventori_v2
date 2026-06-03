<?php
/**
 * SIMBADA - Database Connection (PDO Singleton)
 * Mendukung: prepared statements, transactions, logging query
 */

defined('SIMBADA_APP') or die('Direct access not permitted.');

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;
    private int $queryCount = 0;
    private array $queryLog = [];

    // ── Konstruktor privat (Singleton) ───────────────────────────────────────
    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_PERSISTENT         => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $this->handleConnectionError($e);
        }
    }

    // ── Mendapatkan instance tunggal ─────────────────────────────────────────
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // ── Cegah clone & unserialize ────────────────────────────────────────────
    private function __clone() {}
    public function __wakeup() { throw new \Exception("Cannot unserialize singleton."); }

    // ── Mendapatkan objek PDO mentah ─────────────────────────────────────────
    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    /**
     * Eksekusi query dengan prepared statement
     * @param string $sql   Query SQL dengan placeholder (? atau :nama)
     * @param array  $params Parameter binding
     * @return PDOStatement
     */
    public function query(string $sql, array $params = []): PDOStatement
    {
        $start = microtime(true);
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $this->queryCount++;

            if (DEBUG_MODE) {
                $this->queryLog[] = [
                    'sql'    => $sql,
                    'params' => $params,
                    'time'   => round((microtime(true) - $start) * 1000, 2) . 'ms',
                ];
            }
            return $stmt;
        } catch (PDOException $e) {
            $this->handleQueryError($e, $sql, $params);
        }
    }

    /**
     * Ambil satu baris hasil query
     */
    public function fetchOne(string $sql, array $params = []): ?array
    {
        $result = $this->query($sql, $params)->fetch();
        return $result === false ? null : $result;
    }

    /**
     * Ambil semua baris hasil query
     */
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Ambil nilai satu kolom dari baris pertama
     */
    public function fetchColumn(string $sql, array $params = []): mixed
    {
        return $this->query($sql, $params)->fetchColumn();
    }

    /**
     * Insert data ke tabel
     * @param  string $table   Nama tabel
     * @param  array  $data    Asosiatif [kolom => nilai]
     * @return int|string      Last insert ID
     */
    public function insert(string $table, array $data): int|string
    {
        $columns      = implode(', ', array_map(fn($k) => "`$k`", array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql          = "INSERT INTO `$table` ($columns) VALUES ($placeholders)";

        $this->query($sql, array_values($data));
        return $this->pdo->lastInsertId();
    }

    /**
     * Update data di tabel berdasarkan kondisi WHERE
     * @param  string $table      Nama tabel
     * @param  array  $data       Data yang diupdate [kolom => nilai]
     * @param  string $where      Kondisi WHERE (contoh: "id = ?")
     * @param  array  $whereParam Parameter WHERE
     * @return int                Jumlah baris yang terpengaruh
     */
    public function update(string $table, array $data, string $where, array $whereParam = []): int
    {
        $set = implode(', ', array_map(fn($k) => "`$k` = ?", array_keys($data)));
        $sql = "UPDATE `$table` SET $set WHERE $where";

        $stmt = $this->query($sql, [...array_values($data), ...$whereParam]);
        return $stmt->rowCount();
    }

    /**
     * Soft delete (set is_deleted = 1)
     */
    public function softDelete(string $table, int $id, int $deletedBy): int
    {
        return $this->update(
            $table,
            ['is_deleted' => 1, 'deleted_at' => date('Y-m-d H:i:s'), 'deleted_by' => $deletedBy],
            'id = ?',
            [$id]
        );
    }

    /**
     * Hard delete
     */
    public function delete(string $table, string $where, array $params = []): int
    {
        $stmt = $this->query("DELETE FROM `$table` WHERE $where", $params);
        return $stmt->rowCount();
    }

    // ── Manajemen Transaksi ──────────────────────────────────────────────────
    public function beginTransaction(): bool
    {
        return $this->pdo->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->pdo->commit();
    }

    public function rollback(): bool
    {
        return $this->pdo->rollBack();
    }

    /**
     * Eksekusi callable dalam transaksi
     * Rollback otomatis jika ada exception
     */
    public function transaction(callable $callback): mixed
    {
        $this->beginTransaction();
        try {
            $result = $callback($this);
            $this->commit();
            return $result;
        } catch (\Throwable $e) {
            $this->rollback();
            throw $e;
        }
    }

    // ── Utilitas ─────────────────────────────────────────────────────────────
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    public function getQueryCount(): int
    {
        return $this->queryCount;
    }

    public function getQueryLog(): array
    {
        return $this->queryLog;
    }

    // ── Error Handler ────────────────────────────────────────────────────────
    private function handleConnectionError(PDOException $e): never
    {
        $msg = DEBUG_MODE
            ? "Koneksi database gagal: " . $e->getMessage()
            : "Sistem sedang dalam pemeliharaan. Silakan coba beberapa saat lagi.";

        error_log("[SIMBADA DB] Connection Error: " . $e->getMessage());
        http_response_code(503);
        die('<div style="font-family:sans-serif;padding:40px;text-align:center;color:#dc2626;">
            <h2>⚠ Koneksi Database Gagal</h2><p>' . htmlspecialchars($msg) . '</p></div>');
    }

    private function handleQueryError(PDOException $e, string $sql, array $params): never
    {
        $logMsg = sprintf(
            "[SIMBADA DB] Query Error: %s | SQL: %s | Params: %s",
            $e->getMessage(), $sql, json_encode($params)
        );
        error_log($logMsg);

        if (DEBUG_MODE) {
            throw new \RuntimeException("Query Error: " . $e->getMessage() . "\nSQL: $sql", 0, $e);
        }
        throw new \RuntimeException("Terjadi kesalahan sistem. Silakan hubungi administrator.");
    }
}

// ── Shortcut global untuk kemudahan akses ────────────────────────────────────
function db(): Database
{
    return Database::getInstance();
}
