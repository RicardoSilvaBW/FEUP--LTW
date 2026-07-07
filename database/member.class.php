<?php
declare(strict_types=1);

/**
 * Repressents a gym member.
 * 
 * Members can enroll in classes, manage enrollments,
 * submit reviews and access trainer information.
 */

class Member extends User {

    // Returns classes matching the provided filters.
    // all filters are optional, WHERE 1=1 lets us append conditions cleanly
    static function browseClasses(PDO $db, ?string $classsType=null, ?int $trainerId = null, ?string $day = null, ?string $time = null) : array {
        $sql = '
            SELECT
                cs.id as session_id,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                c.id as class_id,
                c.name as class_name,
                c.abbreviation,
                c.description,
                c.color_code,
                c.max_capacity,
                u.id as trainer_id,
                u.full_name as trainer_name,
                u.bio as trainer_bio,
                (SELECT COUNT(*) FROM class_enrollments cs where ce.session_id = cs.id and cs.status = \'enrolled\') as enrolled_count
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            WHERE 1=1
        ';
        $params = [];
        if ($classType){
            $sql .= ' AND c.abbreviation = ?';
            $params[] = $classType;
        }
        if ($trainerId){
            $sql .= ' AND u.id = ?';
            $params[] = $trainerId;
        }
        if ($day){
            $sql .= ' AND cs.day_of_week = ?';
            $params[] = $day;
        }
        if ($time){
            $sql .= ' AND cs.start_time = ?';
            $params[] = $time;
        }

        $sql .= ' ORDER BY cs.day_of_week, cs.start_time';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // tries to enroll, falls back to the waitlist if the class is full
    // returns 'enrolled', 'waitlisted' or 'failed'
    function enroll(PDO $db, int $session_id): string {
        // dont let someone join twice if they already have a spot or are waiting
        $stmt = $db->prepare('SELECT status FROM class_enrollments WHERE session_id = ? AND member_id = ?');
        $stmt->execute([$session_id, $this->id]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($existing && in_array($existing['status'], ['enrolled', 'waitlisted'])) {
            return 'failed';
        }

        $stmt = $db->prepare('
            SELECT COALESCE(cs.max_capacity, c.max_capacity) as max_capacity, COUNT(ce.id) as enrolled_count
                        FROM class_sessions cs
                        JOIN classes c ON cs.class_id = c.id
                        LEFT JOIN class_enrollments ce ON ce.session_id = cs.id AND ce.status = \'enrolled\'
                        WHERE cs.id = ?
                        GROUP BY cs.max_capacity, c.max_capacity
        ');
        $stmt->execute(array($session_id));
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // if full go on the waitlist instead of failing
        $newStatus = ($result && $result['enrolled_count'] >= $result['max_capacity'])
            ? 'waitlisted'
            : 'enrolled';

        // upsert so a previously cancelled row gets reused (UNIQUE constraint)
        $stmt = $db->prepare('
            INSERT INTO class_enrollments (session_id, member_id, status, enrolled_at)
                        VALUES (?, ?, ?, CURRENT_TIMESTAMP)
                        ON CONFLICT(session_id, member_id)
                        DO UPDATE SET status = excluded.status, enrolled_at = CURRENT_TIMESTAMP
                    ');
        try {
            $stmt->execute([$session_id, $this->id, $newStatus]);
            return $newStatus;
        } catch (PDOException $e) {
            return 'failed';
        }
    }

    // we dont delete the row, just mark as cancelled to keep history
    // if an enrolled spot frees up, promote the first person on the waitlist
    function cancelEnroll(PDO $db, int $session_id) : bool {
        $stmt = $db->prepare('
            UPDATE class_enrollments
            SET status = ?
            WHERE session_id = ? AND member_id = ? AND status IN (\'enrolled\', \'waitlisted\')
        ');
        $ok = $stmt->execute(['cancelled', $session_id, $this->id]);

        if ($ok && $stmt->rowCount() > 0) {
            $this->promote_from_waitlist($db, $session_id);
        }
        return $ok;
    }

    // promotes the earliest waitlisted member if there is now a free spot
    private function promote_from_waitlist(PDO $db, int $session_id) : void {
        $stmt = $db->prepare('
            SELECT COALESCE(cs.max_capacity, c.max_capacity) as max_capacity, COUNT(ce.id) as enrolled_count
                        FROM class_sessions cs
                        JOIN classes c ON cs.class_id = c.id
                        LEFT JOIN class_enrollments ce ON ce.session_id = cs.id AND ce.status = \'enrolled\'
                        WHERE cs.id = ?
                        GROUP BY cs.max_capacity, c.max_capacity
        ');
        $stmt->execute([$session_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        // still full (eg a waitlisted person cancelled), nothing to promote
        if ($result && $result['enrolled_count'] >= $result['max_capacity']) {
            return;
        }

        $stmt = $db->prepare('
            SELECT id FROM class_enrollments
            WHERE session_id = ? AND status = \'waitlisted\'
            ORDER BY enrolled_at ASC
            LIMIT 1
        ');
        $stmt->execute([$session_id]);
        $next = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($next) {
            $stmt = $db->prepare('UPDATE class_enrollments SET status = \'enrolled\' WHERE id = ?');
            $stmt->execute([$next['id']]);
        }
    }

    // classes this member is waiting for, with their position in the queue
    function getWaitlist(PDO $db) : array {
        $stmt = $db->prepare('
            SELECT
                ce.session_id,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                u.full_name as trainer_name,
                (SELECT COUNT(*) FROM class_enrollments w
                    WHERE w.session_id = ce.session_id AND w.status = \'waitlisted\'
                    AND w.enrolled_at <= ce.enrolled_at) as position
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.session_id = cs.id
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            WHERE ce.member_id = ? AND ce.status = \'waitlisted\'
            ORDER BY cs.day_of_week, cs.start_time
        ');
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ordered by day of week manually since sqlite doesnt know Mon < Tue etc
    function getEnrollments(PDO $db): array {
        $stmt =  $db->prepare('
            SELECT
                ce.id as enrollment_id,
                cs.id as session_id,
                ce.enrolled_at,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                u.full_name as trainer_name
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.session_id = cs.id
            JOIN classes c ON cs.class_id = c.id
            JOIN users u ON cs.trainer_id = u.id
            WHERE ce.member_id = ? AND ce.status = ?
            ORDER BY
                CASE cs.day_of_week
                    WHEN \'Monday\' THEN 1
                    WHEN \'Tuesday\' THEN 2
                    WHEN \'Wednesday\' THEN 3
                    WHEN \'Thursday\' THEN 4
                    WHEN \'Friday\' THEN 5
                END,
                cs.start_time
        ');
        $stmt->execute([$this->id, 'enrolled']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // also fetches the classes this trainer teaches
    static function getTrainerProfile(PDO $db, int $trainerId) : ?array {
        $stmt = $db->prepare('
            SELECT
                u.id,
                u.username,
                u.full_name,
                u.bio,
                u.specializations,
                u.profile_photo
            FROM users u
            WHERE u.id = ? AND u.role = \'trainer\'
        ');
        $stmt->execute(array($trainerId));
        $trainer = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!trainer){
            return null;
        }

        $stmt = $db->prepare('
            SELECT DISTINCT
                c.id,
                c.name,
                c.abbreviation,
                c.description
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            WHERE cs.trainer_id = ?
        ');
        $stmt->execute(array($trainerId));
        $trainer['classes'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $trainer;
    }

    static function getAllTrainers(PDO $db) : array {
        $stmt = $db->query('
            SELECT
                id,
                username,
                full_name,
                bio,
                specializations,
                profile_photo
            FROM users
            WHERE role = \'trainer\' AND is_active = 1
            ORDER BY full_name
        ');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // member must have been enrolled in the class to leave a review.
    // the UI only offers this for classes whose session time has already passed.
    function submitReview(PDO $db, int $classId, int $rating, string $comment) : bool {
        if ($rating < 1 || $rating > 5) {
            return false;
        }

        // must have an enrollment (or attendance) record for this class
        $stmt = $db->prepare('
                    SELECT COUNT(*) as count
                    FROM class_enrollments ce
                    JOIN class_sessions cs ON ce.session_id = cs.id
                    WHERE ce.member_id = ? AND cs.class_id = ? AND ce.status IN (\'enrolled\', \'attended\')
        ');
        $stmt->execute(array($this->id, $classId));
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($result['count'] == 0) {
            return false;
        }

        // dont allow the same member to review the same class twice
        $stmt = $db->prepare('SELECT COUNT(*) as count FROM reviews WHERE member_id = ? AND class_id = ?');
        $stmt->execute(array($this->id, $classId));
        if ($stmt->fetch(PDO::FETCH_ASSOC)['count'] > 0) {
            return false;
        }

        $stmt = $db->prepare('
            INSERT INTO reviews (class_id, member_id, rating, comment)
            VALUES (?, ?, ?, ?)
        ');
        try {
            $stmt->execute(array($classId, $this->id, $rating, $comment));
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // enrolled sessions with class info + whether this member already reviewed them.
    // we filter by "session time already passed" in PHP since weekly slots have no date.
    function get_reviewable_sessions(PDO $db) : array {
        $stmt = $db->prepare('
            SELECT DISTINCT
                c.id as class_id,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                cs.day_of_week,
                cs.end_time,
                (SELECT COUNT(*) FROM reviews r WHERE r.member_id = ? AND r.class_id = c.id) as already_reviewed
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.session_id = cs.id
            JOIN classes c ON cs.class_id = c.id
            WHERE ce.member_id = ? AND ce.status IN (\'enrolled\', \'attended\')
        ');
        $stmt->execute([$this->id, $this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // average rating + review count per class, keyed by class id, for display
    static function getClassRatings(PDO $db) : array {
        $stmt = $db->query('
            SELECT class_id, ROUND(AVG(rating), 1) as avg_rating, COUNT(*) as review_count
            FROM reviews
            GROUP BY class_id
        ');
        $ratings = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $ratings[$row['class_id']] = $row;
        }
        return $ratings;
    }

    /**
     * Returns all reviews associated with a class.
     */
    static function getReviews(PDO $db, int $classId) : array {
        $stmt = $db->prepare('
            SELECT
                r.id,
                r.rating,
                r.comment,
                r.created_at,
                u.username,
                u.full_name
            FROM reviews r
            JOIN users u ON r.member_id = u.id
            WHERE r.class_id = ?
            ORDER BY r.created_at DESC
        ');
        $stmt->execute(array($classId));
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
