<?php 
declare(strict_types=1);

/**
 * Represents a trainer.
 * 
 * Trainers manage their schedule, class rosters
 * and attendance records.
 */
class Trainer extends User {
    public ?string $specialization;
    
    public function __construct(
        int $id,
        string $username,
        string $email,
        string $fullName,
        string $role,
        ?string $bio = null,
        string $profilePhoto = 'default.png',
        ?string $specialization = null
    ) {
        parent::__construct($id, $username, $email, $fullName, $role, $bio, $profilePhoto);
        $this->specialization = $specialization;
    }

    //Updates trainer profile information..
    function updateTrainerProfile(PDO $db, string $full_name, string $username, string $email, ?string $bio = null, ?string $specialization = null) : bool {
        $stmt = $db->prepare('
            UPDATE users 
            SET full_name = ?, username = ?, email = ?, bio = ?, specializations = ?
            WHERE id = ?
        ');

        try {
            $result= $stmt->execute(array($full_name, $username, $email, $bio, $specialization, $this->id));
            if ($result) {
                $this->fullName = $full_name;
                $this->username = $username;
                $this->email = $email;
                $this->bio = $bio;
                $this->specialization = $specialization;
            }
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }

    //Returns all sessions assigned to the trainer.
    function getSchedule(PDO $db) : array {
        $stmt =$db->prepare('
            SELECT 
                cs.id as session_id,
                cs.day_of_week,
                cs.start_time,
                cs.end_time,
                cs.room,
                c.id as class_id,
                c.name as class_name,
                c.abbreviation,
                c.color_code,
                c.max_capacity,
                (SELECT COUNT(*) FROM class_enrollments ce WHERE ce.session_id = cs.id AND ce.status = \'enrolled\') as enrolled_count
            FROM class_sessions cs
            JOIN classes c ON cs.class_id = c.id
            WHERE cs.trainer_id = ?
            ORDER BY 
                CASE cs.day_of_week
                    WHEN \'Monday\' THEN 1
                    WHEN \'Tuesday\' THEN 2
                    WHEN \'Wednesday\' THEN 3
                    WHEN \'Thursday\' THEN 4
                    WHEN \'Friday\' THEN 5
                    WHEN \'Saturday\' THEN 6
                    WHEN \'Sunday\' THEN 7
                END,
                cs.start_time
        ');
        $stmt->execute([$this->id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Returns all members enrolled in a session managed by the trainer.
    function getSessionPeople(PDO $db, int $session_id) : ?array {
        $stmt = $db->prepare('SELECT trainer_id FROM class_sessions WHERE id = ?');
        $stmt->execute([$session_id]);
        $session = $stmt->fetch();
        if (!$session || $session['trainer_id'] != $this->id) {
            return null;
        }
        $stmt = $db->prepare('
            SELECT 
                u.id,
                u.username,
                u.full_name,
                u.email,
                u.profile_photo,
                ce.enrolled_at,
                ce.status,
                ce.id as enrollment_id
            FROM class_enrollments ce
            JOIN users u ON ce.member_id = u.id
            WHERE ce.session_id = ?
            ORDER BY ce.status, u.full_name
        ');
        $stmt->execute([$session_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //Marks a member's enrollment as attended.
    function markAttendance(PDO $db, int $enrollment_id) : bool {
        $stmt = $db->prepare('
            SELECT cs.trainer_id 
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.session_id = cs.id
            WHERE ce.id = ?
        ');
        $stmt->execute([$enrollment_id]);
        $result = $stmt->fetch();
        
        if (!$result || $result['trainer_id'] != $this->id) {
            return false;
        }
        $stmt = $db->prepare('
                    UPDATE class_enrollments
                    SET status = ?
                    WHERE id = ?
                ');
                
        return $stmt->execute(['attended', $enrollment_id]);
    }

    //Returns the number of enrolled members in a trainer-owned session.
    function getEnrollmentCount(PDO $db, int $session_id) : ?int {
        $stmt = $db->prepare('SELECT trainer_id FROM class_sessions WHERE id = ?');
        $stmt->execute(array($session_id));
        $session = $stmt->fetch();

        if (!$session || $session['trainer_id'] != $this->id) {
            return null;
        }
        $stmt = $db->prepare('
            SELECT COUNT(*) as count
            FROM class_enrollments
            WHERE session_id = ? AND status = \'enrolled\'
        ');
        $stmt->execute(array($session_id));
        $result = $stmt->fetch();
        return (int)$result['count'];
    }

    //Returns a trainer object by identifier.
    static function getTrainerUsingId(PDO $db, int $id) : Trainer {
        $stmt = $db->prepare('
            SELECT id, username, email, full_name, role, bio, profile_photo, specializations
            FROM users 
            WHERE id = ? AND role = \'trainer\'
        ');
        $stmt->execute(array($id));

        if ($userData = $stmt->fetch()) {
            return new Trainer(
                $userData['id'],
                $userData['username'],
                $userData['email'],
                $userData['full_name'],
                $userData['role'],
                $userData['bio'] ?? null,
                $userData['profile_photo'] ?? 'default.png',
                $userData['specializations'] ?? null
            );
        }
        return null;
    }
}
?>