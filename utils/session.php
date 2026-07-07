<?php
declare(strict_types=1);

// [CHINOOK] Class skeleton, constructor, and core session methods (getId, setId, setName, logout)
//           taken from chinook-master/utils/session.php and adapted (renamed methods, changed session keys).
class Session {
    private array $messages;

    // [CHINOOK] Constructor structure taken from chinook
    public function __construct() {
        session_start();

        $this->messages = isset($_SESSION['messages']) ? $_SESSION['messages'] : [];
        unset($_SESSION['messages']);
    }

    // [CHINOOK] Renamed from isLoggedIn(); session key changed from 'id' to 'user_id'
    public function logged_in(): bool {
        return isset($_SESSION['user_id']);
    }

    // [CHINOOK] Taken directly from chinook
    public function logout(){
        session_destroy();
    }

    // [CHINOOK] Taken from chinook; session key changed from 'id' to 'user_id'
    public function getId() : ?int {
        return isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    }

    // [CHINOOK] Renamed from getName(); session key changed from 'name' to 'full_name'
    public function get_name() : ?string {
        return isset($_SESSION['full_name']) ? $_SESSION['full_name'] : null;
    }

    public function get_role() : ?string {
        return isset($_SESSION['role']) ? $_SESSION['role'] : null;
    }

    // [CHINOOK] Taken from chinook; session key changed from 'id' to 'user_id'
    public function setId(int $id) {
        $_SESSION['user_id'] = $id;
    }

    // [CHINOOK] Taken from chinook; session key changed from 'name' to 'full_name'
    public function setName(string $name) {
        $_SESSION['full_name'] = $name;
    }

    public function setRole(string $role) {
        $_SESSION['role'] = $role;
    }

    // [CHINOOK] Renamed from addMessage(); message key changed from 'text' to 'message'
    public function add_message(string $type, string $message) {
       $_SESSION['messages'][] = array('type' => $type, 'message' => $message);
    }

    // [CHINOOK] Renamed from getMessages()
    public function get_messages() : array {
        return $this->messages;
    }

    public function is_admin() : bool {
        return $this->get_role() === 'admin';
    }

    public function isTrainer() : bool {
        return $this->get_role() === 'trainer';
    }

    public function isMember() : bool {
        return $this->get_role() === 'member';
    }
}
?>
