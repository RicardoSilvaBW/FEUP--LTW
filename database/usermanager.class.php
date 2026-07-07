<?php
declare(strict_types=1);

/**
 * Provides administrative user management utilities.
 * 
 * Handles user filtering, account status changes
 * and role administration.
 */
class UserManager {

    //Returns a users matching the provided filters.
    public static function getFilteredUsers(PDO $db, string $role_filter = 'all', string $status_filter = 'active'): array {
        $query = "SELECT id, username, email, full_name, role, is_active, created_at FROM users";
        $conditions = [];
        $params = [];
        if ($role_filter !== 'all') {
            $conditions[] = "role = ?";
            $params[] = $role_filter;
        }
        if ($status_filter !== 'active') {
            $conditions[] = "is_active = 1";
        }elseif ($status_filter !== 'inactive') {
            $conditions[] = "is_active = 0";
        }

        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        $query .= ' ORDER BY created_at DESC';
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Returns platform-wide user statistics.
    public static function getStats(PDO $db): array {
        return [
            'total_users' => $db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'active_users' => $db->query('SELECT COUNT(*) FROM users WHERE is_active = 1')->fetchColumn(),
            'members' => $db->query('SELECT COUNT(*) FROM users WHERE role = "member"')->fetchColumn(),
            'trainers' => $db->query('SELECT COUNT(*) FROM users WHERE role = "trainer"')->fetchColumn(),
            'admins' => $db->query('SELECT COUNT(*) FROM users WHERE role = "admin"')->fetchColumn(),
        ];
    }

    //Deactivates a user account.
    public static function deactivateUser(PDO $db, int $userId, int $currentAdminId): bool {
        if ($userId === $currentAdminId) {
            return false;
        }

        $stmt = $db->prepare('UPDATE users SET is_active = 0 WHERE id = ?');
        return $stmt->execute([$userId]);
    }

    //Activates a user account.
    public static function activateUser(PDO $db, int $userId) : bool {
        $stmt = $db->prepare('UPDATE users SET is_active = 1 WHERE id = ?');
        return $stmt->execute([$userId]);
    }

    //Promotes a user to administrator.
    public static function elevateToAdmin( $db, int $userId) : array {
        $stmt = $db->prepare('SELECT role, full_name FROM users WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        if ($user['role'] === 'admin') {
            return ['success' => false, 'message' => 'User is already an admin'];
        }
        $stmt = $db->prepare('UPDATE users SET role = ? WHERE id = ?');
        $success = $stmt->execute(['admin',$userId]);
        if ($success) {
            return ['success' => true, 'message' => htmlspecialchars($user['full_name']) . ' has been elevated to admin'];
        }
        return ['success' => false, 'message' => 'Failed to elevate user to admin'];
    }
}

?>