<?php

namespace App\Repositories;

use PDO;

class HeroBannerRepository extends BaseRepository
{
    protected string $table = 'hero_banners';
    private static bool $schemaChecked = false;

    public function __construct()
    {
        $this->ensureSchemaColumns();
    }

    private function ensureSchemaColumns(): void
    {
        if (self::$schemaChecked) {
            return;
        }
        self::$schemaChecked = true;

        try {
            $driver = $this->db()->getAttribute(PDO::ATTR_DRIVER_NAME);
            if ($driver === 'sqlite') {
                $cols = $this->db()->query("PRAGMA table_info({$this->table})")->fetchAll(PDO::FETCH_COLUMN, 1);
                if (is_array($cols) && !in_array('content_json', $cols, true)) {
                    $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN content_json TEXT DEFAULT NULL");
                }
            } else {
                $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN IF NOT EXISTS content_json TEXT DEFAULT NULL");
            }
        } catch (\Throwable $ignored) {
        }
    }

    public function getActive(): array
    {
        $stmt = $this->db()->prepare("SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY display_order ASC, created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function paginate(int $page = 1, int $perPage = 15, ?string $search = null): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $where = [];
        $params = [];

        if (!empty($search)) {
            $where[] = "(title ILIKE :search OR subtitle ILIKE :search)";
            $params[':search'] = "%{$search}%";
        }

        $whereClause = !empty($where) ? 'WHERE ' . implode(' AND ', $where) : '';

        $countStmt = $this->db()->prepare("SELECT COUNT(*) FROM {$this->table} {$whereClause}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT * FROM {$this->table} {$whereClause} ORDER BY display_order ASC, created_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db()->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $items,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'last_page' => max(1, (int)ceil($total / $perPage)),
        ];
    }

    public function create(array $data): array
    {
        $sql = "INSERT INTO {$this->table} (title, subtitle, image_url, button_text, button_link, content_json, status, display_order, created_at, updated_at)
                VALUES (:title, :subtitle, :image_url, :button_text, :button_link, :content_json, :status, :display_order, NOW(), NOW())
                RETURNING *";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([
            ':title' => !empty($data['title']) ? $data['title'] : null,
            ':subtitle' => !empty($data['subtitle']) ? $data['subtitle'] : null,
            ':image_url' => $data['image_url'] ?? '',
            ':button_text' => !empty($data['button_text']) ? $data['button_text'] : null,
            ':button_link' => !empty($data['button_link']) ? $data['button_link'] : null,
            ':content_json' => !empty($data['content_json']) ? $data['content_json'] : null,
            ':status' => $data['status'] ?? 'active',
            ':display_order' => (int)($data['display_order'] ?? 0),
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $lastId = (int)$this->db()->lastInsertId();
            if ($lastId > 0) {
                $row = $this->find($lastId);
            }
        }
        return $row ?: [];
    }

    public function update(int $id, array $data): ?array
    {
        $fields = [];
        $params = [':id' => $id];

        foreach (['title', 'subtitle', 'image_url', 'button_text', 'button_link', 'content_json', 'status', 'display_order'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = ($data[$field] === '' && in_array($field, ['title', 'subtitle', 'button_text', 'button_link', 'content_json'], true)) ? null : $data[$field];
            }
        }

        if (empty($fields)) {
            return $this->find($id);
        }

        $fields[] = "updated_at = NOW()";
        $setClause = implode(', ', $fields);

        $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = :id RETURNING *";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            $row = $this->find($id);
        }
        return $row ?: null;
    }
}
