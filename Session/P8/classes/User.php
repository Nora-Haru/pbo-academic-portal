<?php
class User 
{
    private PDO $conn;
    private string $table_name = "users";

    public function __construct(PDO $db) 
    {
        $this->conn = $db;
    }

    public function register(string $username, string $password): bool 
    {
        $query = "INSERT INTO " . $this->table_name . " SET username=:username, password=:password";
        $stmt = $this->conn->prepare($query);

        // Hashing password mutlak diperlukan untuk keamanan
        $password_hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":password", $password_hash);

        return $stmt->execute();
    }

    public function login(string $username, string $password): bool 
    {
        $query = "SELECT id, username, password FROM " . $this->table_name . " WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                return true;
            }
        }
        return false;
    }

    public function isLoggedIn(): bool 
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['user_id']);
    }

    public function logout(): void 
    {
        session_start();
        session_unset();
        session_destroy();
    }
}
?>