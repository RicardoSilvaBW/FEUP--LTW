<?php
declare(strict_types=1);

/**
 * Represents scheduled class sessions.
 * 
 * Provides access to timetable and session information.
 */
class ClassSession {

    //Returns all scheduled sessions.
    static function getSession(PDO $db): array {
        $stmt = $db->query("
            SELECT 
                cs.id,
                cs.class_id,
                cs.trainer_id,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                cs.room,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                COALESCE(cs.max_capacity, c.max_capacity) as max_capacity,
                c.duration_minutes,
                u.full_name as trainer_name,
                (SELECT COUNT(*) FROM class_enrollments ce
                    WHERE ce.session_id = cs.id AND ce.status = 'enrolled') as enrolled_count
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            ORDER BY 
                CASE cs.day_of_week
                    WHEN 'Monday' THEN 1
                    WHEN 'Tuesday' THEN 2
                    WHEN 'Wednesday' THEN 3
                    WHEN 'Thursday' THEN 4
                    WHEN 'Friday' THEN 5
                END,
                cs.start_time
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Returns all sessions for a specific day.
    static function getSessionByDay(PDO $db, string $day): array {
        $stmt = $db->prepare("
            SELECT 
                cs.id,
                cs.class_id,
                cs.trainer_id,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                u.full_name as trainer_name
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            WHERE cs.day_of_week = ?
            ORDER BY cs.start_time
        ");

        $stmt->execute(array($day));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Returns detailed information for a specific session.
    static function getSessionById(PDO $db, int $sessionId): array {
        $stmt = $db->prepare("
            SELECT 
                cs.id,
                cs.class_id,
                cs.trainer_id,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                cs.room,
                c.name as class_name,
                c.abbreviation,
                c.description,
                c.color_code,
                COALESCE(cs.max_capacity, c.max_capacity) as max_capacity,
                u.full_name as trainer_name,
                (SELECT COUNT(*) FROM class_enrollments ce 
                    WHERE ce.session_id = cs.id AND ce.status = 'enrolled') as enrolled_count
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            WHERE cs.id = ?
        ");
        $stmt->execute(array($sessionId));
        $result = $stmt->fetch();

        return $result ? $result : null;
    }
}

?>