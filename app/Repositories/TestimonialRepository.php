<?php

namespace App\Repositories;

use PDO;

class TestimonialRepository extends BaseRepository
{
    protected string $table = 'testimonials';
    private static bool $seededChecked = false;

    public function __construct()
    {
        $this->seedDefaultTestimonialsIfUnused();
    }

    private function seedDefaultTestimonialsIfUnused(): void
    {
        if (self::$seededChecked) {
            return;
        }
        self::$seededChecked = true;

        try {
            $marker = dirname(__DIR__, 2) . '/storage/.testimonials_seeded';
            if (file_exists($marker)) {
                return;
            }

            $db = $this->db();
            $count = (int)$db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
            if ($count > 0) {
                @file_put_contents($marker, '1');
                return;
            }

            $defaults = [
                [
                    'student_name' => 'Karthik Subramanian',
                    'course' => 'Digital Marketing',
                    'testimonial' => 'Hands-on training on SEO, Google Ads, and Meta Ads helped me run live campaigns with confidence and land a Performance Marketing role.',
                    'rating' => 5,
                    'display_order' => 1,
                ],
                [
                    'student_name' => 'Priya Dharshini',
                    'course' => 'Performance Marketing & SEO',
                    'testimonial' => 'Instead of just theory, we built WordPress websites, tracked GA4 conversions, and presented real agency-style campaign reports.',
                    'rating' => 5,
                    'display_order' => 2,
                ],
                [
                    'student_name' => 'Arjun Venkatesh',
                    'course' => 'AI-Integrated Digital Marketing',
                    'testimonial' => 'The mentors reviewed every ad copy, reel, and keyword strategy we created. I started freelancing for two local brands before completing the internship.',
                    'rating' => 5,
                    'display_order' => 3,
                ],
            ];

            $stmt = $db->prepare("INSERT INTO {$this->table} (student_name, course, testimonial, rating, status, display_order, created_at, updated_at) VALUES (?, ?, ?, ?, 'active', ?, NOW(), NOW())");
            foreach ($defaults as $row) {
                $stmt->execute([
                    $row['student_name'],
                    $row['course'],
                    $row['testimonial'],
                    $row['rating'],
                    $row['display_order'],
                ]);
            }
            @file_put_contents($marker, '1');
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
            $where[] = "(student_name ILIKE :search OR course ILIKE :search OR testimonial ILIKE :search)";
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
        $sql = "INSERT INTO {$this->table} (student_name, student_image, course, testimonial, rating, video_url, status, display_order, created_at, updated_at)
                VALUES (:student_name, :student_image, :course, :testimonial, :rating, :video_url, :status, :display_order, NOW(), NOW())
                RETURNING *";
        $stmt = $this->db()->prepare($sql);
        $stmt->execute([
            ':student_name' => $data['student_name'],
            ':student_image' => $data['student_image'] ?? null,
            ':course' => $data['course'],
            ':testimonial' => $data['testimonial'],
            ':rating' => (int)($data['rating'] ?? 5),
            ':video_url' => $data['video_url'] ?? null,
            ':status' => $data['status'] ?? 'active',
            ':display_order' => (int)($data['display_order'] ?? 0),
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update(int $id, array $data): ?array
    {
        $fields = [];
        $params = [':id' => $id];

        foreach (['student_name', 'student_image', 'course', 'testimonial', 'rating', 'video_url', 'status', 'display_order'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = :{$field}";
                $params[":{$field}"] = $data[$field];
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
        return $row ?: null;
    }
}
