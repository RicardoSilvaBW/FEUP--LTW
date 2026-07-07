<?php
declare(strict_types=1);

/**
 * Provides roster management for trainers.
 * 
 * Used to access session information and enrolled members.
 */
class Roster {

    //Validates trainer ownership of a session and returns the corresponding session details.
    public static function getSessionTrainer(PDO $db, int $sessionId, int $trainerId): ?array {
        if (!$sessionDetails = ClassSession::getSessionById($db, $sessionId));

        if (!$sessionDetails) {
            return null;
        }

        if ($sessionDetails['trainer_id'] != $trainerId) {
            return null;
        }

        return $sessionDetails;
    }

    //Returns all members enrolled in a session.
    public static function getEnrolledMembers(PDO $db, int $sessionId): array {
        $stmt = $db->prepare('
            SELECT 
                u.id,
                u.full_name,
                u.email,
                u.profile_photo,
                ce.enrolled_at,
                ce.status
            FROM class_enrollments ce
            JOIN users u ON ce.member_id = u.id
            WHERE ce.session_id = ?
            ORDER BY ce.enrolled_at ASC
        ');
        $stmt->execute([$sessionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>