<?php
/**
 * Base model.
 *
 * Menyediakan operasi CRUD generik. Model turunan wajib mengisi
 * $table dan $primaryKey.
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

abstract class Model
{
    protected PDO $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? db();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(?string $orderBy = null): array
    {
        $sql = "SELECT * FROM {$this->table}";

        // Catatan: $orderBy hanya untuk nilai internal/whitelist,
        // jangan pernah memasukkan input user langsung ke sini.
        if ($orderBy !== null && $orderBy !== '') {
            $sql .= " ORDER BY {$orderBy}";
        }

        return $this->db->query($sql)->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
    }
}
