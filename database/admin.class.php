<?php
declare(strict_types=1);

/**
 * Represents a system administrator.
 * 
 * Administrators manage users, classes, sessions,
 * equipment and platform statistics.
 */
class Admin extends User {

    //Returns all users registered in the system.
    function getAllUsers(PDO $db): array {
        $stmt = $db->query('
            SELECT id, username, email, full_name, role, is_active, created_at
            FROM users
            ORDER BY created_at DESC
        ');

        return $stmt->fetchAll();
    }

    //Deletes a user account. Admins cannot delete their own account.
    function deleteUser(PDO $db, int $userId): bool {
        if ($userId === $this->id) {
            return false;
        }
        $stmt = $db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute(array($userId));
    }

    //Toggle's a user's active status. 
    function toggleUserStatus(PDO $db, int $userId): bool {
        $stmt = $db->prepare('
            UPDATE users
            SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END
            WHERE id = ?
        ');
        return $stmt->execute(array($userId));
    }

    //Change's a user's role.
    function changeRole(PDO $db, int $userId, string $new_role): bool {
        if (!in_array($new_role, array('member', 'trainer', 'admin'))) {
            return false;
        }
        $stmt = $db->prepare('UPDATE users SET role = ? WHERE id = ?');
        return $stmt->execute(array($new_role, $userId));
    }

    //Creates a new class from the given data.
    function createClass(PDO $db, string $name, string $abbreviation, string $description, int $duration, int $maxCapacity, string $colorCode) : ?int {
        $stmt = $db->prepare('
            INSERT INTO classes (name, abbreviation, description, duration_minutes, max_capacity, color_code)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        try {
            $stmt->execute(array($name, $abbreviation, $description, $duration, $maxCapacity, $colorCode));
            return (int)$db->lastInsertId();
        } catch (PDOException $e) {
            return null;
        }
    }

    //Update an existing class with the given data.
    function updateClass(PDO $db, int $class_id, string $name, string $abbreviation, string $description, int $duration, int $maxCapacity, string $colorCode): bool {
        $stmt = $db->prepare('
            UPDATE classes
            SET name = ?, abbreviation = ?, description = ?, duration_minutes = ?, max_capacity = ?, color_code = ?
            WHERE id = ?
        ');
        return $stmt->execute(array($name, $abbreviation, $description, $duration, $maxCapacity, $colorCode, $class_id));
    }

    //Delete a class by its ID.
    function deleteClass(PDO $db, int $class_id): bool {
        $stmt = $db->prepare('DELETE FROM classes WHERE id = ?');
        return $stmt->execute(array($class_id));
    }

    //Create a new session for a class.
    function createSession(PDO $db, int $classId, int $trainerId, string $dayOfWeek, string $startTime, string $endTime, ?string $room = null) : ?int {
        $stmt = $db->prepare('
            INSERT INTO class_sessions (class_id, trainer_id, day_of_week, start_time, end_time, room)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        try {
            $stmt->execute(array($classId, $trainerId, $dayOfWeek, $startTime, $endTime, $room));
            return (int)$db->lastInsertId();
        } catch (PDOException $e) {
            return null;
        }
    }

    //Delete a session by its ID.
    function deleteSession(PDO $db, int $session_id): bool {
        $stmt = $db->prepare('DELETE FROM class_sessions WHERE id = ?');
        return $stmt->execute(array($session_id));
    }

    //Get all trainers that are active.
    function getTrainers(PDO $db): array {
        $stmt = $db->query('
            SELECT id, username, full_name, email, bio
            FROM users
            WHERE role = \'trainer\' AND is_active = 1
            ORDER BY full_name
        ');

        return $stmt->fetchAll();
    }

    //Available starts equal to quantity - will decrease as equipment gets checked out.
    function addEquipment(PDO $db, string $name, string $type, int $quantity): bool {
        $stmt = $db->prepare('
            INSERT INTO equipment (name, type, quantity, available, status)
            VALUES (?, ?, ?, ?, ?)
        ');
        try {
            $stmt->execute(array($name, $type, $quantity, $quantity, 'available'));
            return (int)$db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    //Update the equipment status by its ID.
    function updateEquipment(PDO $db, int $equipmentId, string $name, string $type, int $quantity, string $status): bool {
        if (!in_array($status, ['available', 'unavailable'])) {
            return false;
        }

        $stmt = $db->prepare('UPDATE equipment SET status = ? WHERE id = ?');
        return $stmt->execute(array($status, $equipmentId));
    }

    //Returns administrative platform statistics.
    function getStats(PDO $db): array {
        $stats = array();

        $stmt = $db->query('SELECT role, COUNT(*) as count FROM users GROUP BY role');
        $stats['users_by_role'] = $stmt->fetchAll();

        // Total enrollments
        $stmt = $db->query('SELECT COUNT(*) as count FROM class_enrollments WHERE status = \'enrolled\'');
        $stats['total_enrollments'] = $stmt->fetch()['count'];

        // Most popular class
        $stmt = $db->query('
            SELECT c.name, COUNT(*) as enrollment_count
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.session_id = cs.id
            JOIN classes c ON cs.class_id = c.id
            WHERE ce.status = \'enrolled\'
            GROUP BY c.id
            ORDER BY enrollment_count DESC
            LIMIT 1
        ');
        $stats['most_popular_class'] = $stmt->fetch();
        return $stats;
    }
}
?>
