<?php
declare(strict_types=1);

// [CHINOOK] Taken verbatim from chinook-master/database/connection.db.php.
//           Only the SQLite path was changed (removed one '../' level).

/**
 * Creates and returns a database connection.
 * 
 * Configures SQLite with associative fetch mode
 * and exception-based error handling.
 */
function getDatabaseConnection(): PDO {
    $db = new PDO('sqlite:' . __DIR__ . '/database.db');
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $db;
}
?>
