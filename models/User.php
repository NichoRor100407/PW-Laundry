<?php
declare(strict_types=1);

require_once __DIR__ . '/Model.php';

class User extends Model
{
    protected string $table = 'users';
    protected string $primaryKey = 'id_user';

    /**
     * @return array<string, mixed>|null
     */
    public function findByUsername(string $username): ?array
    {
        $sql = 'SELECT * FROM users WHERE username = :username LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => mb_strtolower(trim($username))]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /**
     * Verifikasi username + password. Mengembalikan data user bila cocok.
     *
     * @return array<string, mixed>|null
     */
    public function verifikasi(string $username, string $password): ?array
    {
        $user = $this->findByUsername($username);

        if ($user === null || !password_verify($password, (string) ($user['password_hash'] ?? ''))) {
            return null;
        }

        return $user;
    }

    public function ubahPassword(int $id, string $password): bool
    {
        $sql = 'UPDATE users SET password_hash = :password_hash WHERE id_user = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id'            => $id,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }
}
