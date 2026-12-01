<?php
/** AUTHENTICATION: memeriksa siapa pengguna (login, logout, status login). */
class Auth
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::koneksi();
    }

    public function login(string $username, string $password): bool
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([trim($username)]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id'   => (int) $user['id'],
            'nama' => $user['nama'],
            'role' => $user['role'],
        ];
        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public function getNama(): string
    {
        return $_SESSION['user']['nama'] ?? '';
    }

    public function getRole(): string
    {
        return $_SESSION['user']['role'] ?? '';
    }

    /** Alihkan ke halaman login jika belum login. */
    public function wajibLogin(): void
    {
        if (!$this->check()) {
            header('Location: login.php');
            exit;
        }
    }
}
