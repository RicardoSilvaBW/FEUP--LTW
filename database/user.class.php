<?php
declare(strict_types=1);

//Base class for all users, Admin and Trainer and Member extend this
class User {
    public int $id;
    public string $username;
    public string $email;
    public string $fullName;
    public string $role;
    public ?string $bio;
    public string $profilePicture;

    public function __construct(
        int $id,
        string $username,
        string $email,
        string $fullName,
        string $role,
        ?string $bio,
        string $profilePicture,
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->fullName = $fullName;
        $this->role = $role;
        $this->bio = $bio;
        $this->profilePicture = $profilePicture;
    }

    //Also updates the object in memory so we dont need to reload from db
    function updateProfile(PDO $db, string $fullname, string $username, string $email, ?string $bio) : bool {
        $stmt = $db->prepare('
            UPDATE users
            SET full_name = ?, username = ?, email = ?, bio = ?
            WHERE id = ?
        ');
        try {
            $result = $stmt->execute(array($fullname, $username, $email, $bio, $this->id));
            if ($result) {
                $this->fullName = $fullname;
                $this->username = $username;
                $this->email = $email;
                $this->bio = $bio;
            }
            return $result;
        } catch (PDOException $e) {
            return false;
        }
    }

    //Fetch the current hash from db to verify before allowing change
    function changePassword(PDO $db, string $current_password, string $new_password) : bool {
        $stmt = $db->prepare('SELECT password FROM users WHERE id = ?');
        $stmt->execute(array($this->id));
        $user = $stmt->fetch();

        if (!password_verify($current_password, $user['password'])) {
            return false;
        }

        $hased_password = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
        return $stmt->execute(array($hased_password, $this->id));
    }

    //Update user profile picture
    function update_pfp(PDO $db, string $profilePicture) : bool {
        $stmt = $db->prepare('UPDATE users SET profile_photo = ? WHERE id = ?');
        $result = $stmt->execute(array($profilePicture, $this->id));

        if ($result) {
            $this->profilePicture = $profilePicture;
        }
        return $result;
    }

    //Used for login - checks password and returns the right subclass
    static function getUserWithPassword(PDO $db, string $username, string $password) : ?User {
        $stmt = $db->prepare('
            SELECT id, username, password, email, full_name, role, bio, profile_photo
            FROM users
            WHERE username = ?
        ');
        $stmt->execute(array($username));

        if ($userData = $stmt->fetch()) {
            if (password_verify($password, $userData['password'])) {
                return self::createUserFromData($userData);
            }
        }
        return null;
    }

    //Returns a user by identifier.
    static function getUserById(PDO $db, int $id) : ?User {
        $stmt = $db->prepare('
            SELECT id, username, password, email, full_name, role, bio, profile_photo
            FROM users
            WHERE id = ?
        ');
        $stmt->execute(array($id));

        if ($userData = $stmt->fetch()) {
            return self::createUserFromData($userData);
        }
        return null;
    }

    // returns the correct subclass depending on role so we can use instanceof checks later
    private static function createUserFromData(array $user_data) : User {
        $role = $user_data['role'];

        if ($role === 'admin') {
            return new Admin(
                $user_data['id'],
                $user_data['username'],
                $user_data['email'],
                $user_data['full_name'],
                $user_data['role'],
                $user_data['bio'] ?? null,
                $user_data['profile_photo'] ?? 'default.png'
            );
        } elseif ($role === 'trainer') {
            return new Trainer(
                $user_data['id'],
                $user_data['username'],
                $user_data['email'],
                $user_data['full_name'],
                $user_data['role'],
                $user_data['bio'] ?? null,
                $user_data['profile_photo'] ?? 'default.png',
                $user_data['specialization'] ?? null
            );
        } else {
            return new Member(
                $user_data['id'],
                $user_data['username'],
                $user_data['email'],
                $user_data['full_name'],
                $user_data['role'],
                $user_data['bio'] ?? null,
                $user_data['profile_photo'] ?? 'default.png'
            );
        }
    }

    // returns the new user id or null if username/email already taken (unique constraint)
    static function register(PDO $db, string $username, string $password, string $email, string $full_name, string $role = 'member') : ?int {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, ?)');
        try {
            $stmt->execute(array($username, $hashed_password, $email, $full_name, $role));
            return (int)$db->lastInsertId();
        } catch (PDOException $e) {
            return null;
        }
    }
}
?>
