<?php
declare(strict_types=1);

/**
 * Represents gym class definitions.
 * 
 * Stores class information such as duration,
 * capacity and visual styling.
 */
class GymClass {

    /**
     * Returns all available classes.
     */
    static function getClasses(PDO $db) : array {
        $stmt = $db->query("
            SELECT 
                id,
                name,
                abbreviation,
                description,
                duration_minutes,
                max_capacity,
                color_code
            FROM classes 
            ORDER BY name
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Returns a class by its identifier. 
     */
    static function getClassByid(PDO $db, int $id) : ?array {
        $stmt = $db->prepare("
            SELECT 
                id,
                name,
                abbreviation,
                description,
                duration_minutes,
                max_capacity,
                color_code
            FROM classes 
            WHERE id = ?
        ");

        $stmt->execute(array($id));
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ? $result : null;
    }
}
