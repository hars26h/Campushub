<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

class DatabaseException extends RuntimeException {}

/**
 * Returns a shared database connection instance per request (Section 20 & 21).
 * Supports standard PHP ODBC (syllabus focus) with seamless PDO MySQL fallback.
 */
function db()
{
    static $conn = null;
    static $driver = null;

    if ($conn === null) {
        $cfg = (require __DIR__ . '/../config/config.php')['db'];
        $driverChoice = $cfg['driver'] ?? 'odbc';

        // Try ODBC first if selected and extension is available
        if ($driverChoice === 'odbc' && extension_loaded('odbc')) {
            try {
                $conn = @odbc_connect($cfg['dsn'], $cfg['user'], $cfg['password']);
            } catch (ErrorException $ex) {
                throw new DatabaseException('Could not connect to ODBC database: ' . $ex->getMessage(), 0, $ex);
            }

            if ($conn !== false) {
                $driver = 'odbc';
                return $conn;
            }
        }

        // Fallback to PDO MySQL (as recommended on page 71 of tutorial for environments without ODBC driver)
        if (extension_loaded('pdo_mysql')) {
            try {
                $host = $cfg['host'] ?? 'localhost';
                $port = $cfg['port'] ?? 3306;
                $dbname = $cfg['dbname'] ?? 'campushub';
                $charset = $cfg['charset'] ?? 'utf8mb4';
                $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

                $conn = new PDO($dsn, $cfg['user'], $cfg['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                $driver = 'pdo';
                return $conn;
            } catch (PDOException $e) {
                throw new DatabaseException('Database connection failed (PDO fallback): ' . $e->getMessage(), 0, $e);
            }
        }

        // If neither worked
        $err = function_exists('odbc_errormsg') ? odbc_errormsg() : 'ODBC and PDO extensions unavailable or connection rejected.';
        throw new DatabaseException('Could not connect to database: ' . $err);
    }

    return $conn;
}

/**
 * Identify whether current active connection is ODBC or PDO.
 */
function db_driver_type(): string
{
    $conn = db();
    return ($conn instanceof PDO) ? 'pdo' : 'odbc';
}

/**
 * Prepare and execute a parameterized query with protection against SQL injection (Section 20).
 */
function db_run(string $sql, array $params = [])
{
    // PHP ODBC treats parameters wrapped in single quotes as external files to read
    foreach ($params as $p) {
        if (is_string($p) && strlen($p) >= 2 && $p[0] === "'" && substr($p, -1) === "'") {
            throw new InvalidArgumentException('A value may not start and end with a single quote.');
        }
    }

    $conn = db();

    if ($conn instanceof PDO) {
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute(array_values($params));
            return $stmt;
        } catch (PDOException $ex) {
            throw new DatabaseException('Query failed: ' . $ex->getMessage(), 0, $ex);
        }
    }

    // ODBC implementation
    try {
        $stmt = odbc_prepare($conn, $sql);
        if ($stmt === false || !odbc_execute($stmt, array_values($params))) {
            throw new DatabaseException('Query failed: ' . odbc_errormsg($conn));
        }
        return $stmt;
    } catch (ErrorException $ex) {
        throw new DatabaseException('Query failed: ' . $ex->getMessage(), 0, $ex);
    }
}

/**
 * SELECT: retrieve all rows as an array of associative arrays (Section 20).
 */
function db_select(string $sql, array $params = []): array
{
    $conn = db();
    if ($conn instanceof PDO) {
        $stmt = db_run($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    $stmt = db_run($sql, $params);
    $rows = [];
    while ($row = odbc_fetch_array($stmt)) {
        $rows[] = $row;
    }
    odbc_free_result($stmt);
    return $rows;
}

/**
 * SELECT: retrieve the first matched row or null (Section 20).
 */
function db_one(string $sql, array $params = []): ?array
{
    $rows = db_select($sql, $params);
    return $rows[0] ?? null;
}

/**
 * INSERT, UPDATE, DELETE: returns affected rows count (Section 20).
 */
function db_execute(string $sql, array $params = []): int
{
    $conn = db();
    if ($conn instanceof PDO) {
        $stmt = db_run($sql, $params);
        return $stmt->rowCount();
    }

    $stmt = db_run($sql, $params);
    $count = odbc_num_rows($stmt);
    odbc_free_result($stmt);
    return $count;
}

/**
 * Transaction helpers (Section 20).
 */
function db_begin_transaction(): void
{
    $conn = db();
    if ($conn instanceof PDO) {
        $conn->beginTransaction();
    } else {
        odbc_autocommit($conn, false);
    }
}

function db_commit(): void
{
    $conn = db();
    if ($conn instanceof PDO) {
        $conn->commit();
    } else {
        odbc_commit($conn);
        odbc_autocommit($conn, true);
    }
}

function db_rollback(): void
{
    $conn = db();
    if ($conn instanceof PDO) {
        $conn->rollBack();
    } else {
        odbc_rollback($conn);
        odbc_autocommit($conn, true);
    }
}

/**
 * Returns last inserted auto-increment ID.
 */
function db_last_insert_id(): int
{
    $conn = db();
    if ($conn instanceof PDO) {
        return (int) $conn->lastInsertId();
    }
    $res = db_one('SELECT LAST_INSERT_ID() AS id');
    return (int) ($res['id'] ?? 0);
}
