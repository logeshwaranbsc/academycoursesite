<?php

namespace App\Repositories;

use PDO;

class SettingsRepository extends BaseRepository
{
    protected string $table = 'site_settings';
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
                if (is_array($cols) && !in_array('trust_strip_json', $cols, true)) {
                    $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN trust_strip_json TEXT DEFAULT NULL");
                }
                if (is_array($cols) && !in_array('reviews_summary_json', $cols, true)) {
                    $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN reviews_summary_json TEXT DEFAULT NULL");
                }
                if (is_array($cols) && !in_array('founder_json', $cols, true)) {
                    $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN founder_json TEXT DEFAULT NULL");
                }
            } else {
                $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN IF NOT EXISTS trust_strip_json TEXT DEFAULT NULL");
                $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN IF NOT EXISTS reviews_summary_json TEXT DEFAULT NULL");
                $this->db()->exec("ALTER TABLE {$this->table} ADD COLUMN IF NOT EXISTS founder_json TEXT DEFAULT NULL");
            }
        } catch (\Throwable $ignored) {
        }
    }

    public static function defaultTrustStrip(): array
    {
        return [
            'enabled' => true,
            'cards' => [
                ['show_stars' => true, 'title' => '4.9 / 5', 'subtitle' => '150+ Google reviews'],
                ['show_stars' => false, 'title' => '1,200+', 'subtitle' => 'learners trained in Coimbatore'],
                ['show_stars' => false, 'title' => '85+', 'subtitle' => 'companies hired our learners'],
                ['show_stars' => false, 'title' => 'Since 2018', 'subtitle' => 'training in Coimbatore'],
                ['show_stars' => false, 'title' => 'Udyam / MSME reg.', 'subtitle' => 'registered institute'],
            ],
        ];
    }

    public static function defaultReviewsSummary(): array
    {
        return [
            'eyebrow' => 'REVIEWS',
            'heading' => 'What learners say on Google',
            'rating' => '4.9',
            'review_count_text' => 'Based on 150+ reviews',
            'google_url' => '',
        ];
    }

    public static function defaultFounder(): array
    {
        return [
            'enabled' => true,
            'eyebrow' => 'A NOTE FROM OUR FOUNDER',
            'name' => 'Founder Name',
            'role' => 'Founder & Lead Trainer · 8+ years in digital marketing · Worked with growth agencies & D2C brands',
            'image_url' => '',
            'quote' => 'Digital Teenz exists to replace outdated slides with the exact workflows real agencies use every day—so every learner graduates with real campaigns, real metrics, and real confidence.',
            'email' => 'founder@digitalteenzacademy.com',
            'linkedin_url' => '',
            'talk_url' => '',
            'bio' => '',
        ];
    }

    public function get(): array
    {
        $stmt = $this->db()->query("SELECT * FROM {$this->table} WHERE id = 1 LIMIT 1");
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$settings) {
            return [
                'id' => 1,
                'academy_name' => 'Digital Teenz Academy',
                'logo_url' => null,
                'email' => 'info@Digital Teenz Academyacademy.com',
                'phone' => '+91 98765 43210',
                'whatsapp' => '+91 98765 43210',
                'address' => '123, Education Hub, Koramangala, Bangalore – 560 095',
                'facebook_url' => null,
                'instagram_url' => null,
                'linkedin_url' => null,
                'youtube_url' => null,
            ];
        }

        return $settings;
    }

    public function update(array $data): array
    {
        // Ensure record 1 exists
        $current = $this->get();

        $fields = [];
        $params = [':id' => 1];

        $allowed = [
            'academy_name', 'logo_url', 'email', 'phone', 'whatsapp', 'address',
            'facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url', 'trust_strip_json', 'reviews_summary_json', 'founder_json'
        ];

        foreach ($allowed as $f) {
            if (array_key_exists($f, $data)) {
                $fields[] = "{$f} = :{$f}";
                $params[":{$f}"] = $data[$f];
            }
        }

        if (empty($fields)) {
            return $current;
        }

        $fields[] = "updated_at = NOW()";
        $setClause = implode(', ', $fields);

        // Check if row 1 exists in DB
        $check = $this->db()->query("SELECT id FROM {$this->table} WHERE id = 1")->fetch();
        if ($check) {
            $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = :id RETURNING *";
            $stmt = $this->db()->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            // Insert initial row
            $sql = "INSERT INTO {$this->table} (id, academy_name, email, phone, whatsapp, address, trust_strip_json, reviews_summary_json, founder_json, created_at, updated_at)
                    VALUES (1, :academy_name, :email, :phone, :whatsapp, :address, :trust_strip_json, :reviews_summary_json, :founder_json, NOW(), NOW())
                    RETURNING *";
            $stmt = $this->db()->prepare($sql);
            $stmt->execute([
                ':academy_name' => $data['academy_name'] ?? 'Digital Teenz Academy',
                ':email' => $data['email'] ?? 'info@digitalteenzacademy.com',
                ':phone' => $data['phone'] ?? null,
                ':whatsapp' => $data['whatsapp'] ?? null,
                ':address' => $data['address'] ?? null,
                ':trust_strip_json' => $data['trust_strip_json'] ?? null,
                ':reviews_summary_json' => $data['reviews_summary_json'] ?? null,
                ':founder_json' => $data['founder_json'] ?? null,
            ]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }
}
