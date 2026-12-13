<?php
declare(strict_types=1);

class JuiceMix
{
    public const BASE_PRICE = 6.00;
    public const MAX_FRUITS = 3;
    public const MAX_FAVOURITES = 20;

    public const SIZES = [
        'regular' => ['label' => 'Regular', 'extra' => 0.00],
        'large'   => ['label' => 'Large',   'extra' => 5.00],
    ];
    public const SWEETNESS = ['none' => 'No sugar', 'less' => 'Less sweet', 'normal' => 'Normal', 'extra' => 'Extra sweet'];
    public const ICE = ['none' => 'No ice', 'light' => 'Light ice', 'regular' => 'Regular ice'];

    private const MIX_COLUMNS = '
        qb_mix_id AS id, qb_mix_user_id AS user_id, qb_mix_name AS name,
        qb_mix_fruit_ids AS fruit_ids, qb_mix_sweetness AS sweetness, qb_mix_ice AS ice,
        qb_mix_size AS size, qb_mix_is_featured AS featured';

    // ---------- Fruits & pricing ----------

    public static function fruits(): array
    {
        return Database::get()->query(
            'SELECT qb_fruit_id AS id, qb_fruit_name AS name, qb_fruit_price AS price, qb_fruit_color AS color
            FROM qb_fruits WHERE qb_fruit_is_available = 1 ORDER BY qb_fruit_name'
        )->fetchAll();
    }

    /** Available fruits keyed by id. */
    public static function fruitsByIds(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::get()->prepare(
            'SELECT qb_fruit_id AS id, qb_fruit_name AS name, qb_fruit_price AS price, qb_fruit_color AS color
            FROM qb_fruits WHERE qb_fruit_is_available = 1 AND qb_fruit_id IN (' . $in . ')'
        );
        $stmt->execute($ids);
        $out = [];
        foreach ($stmt->fetchAll() as $f) {
            $out[(int) $f['id']] = $f;
        }
        return $out;
    }

    public static function price(array $fruits, string $size): float
    {
        $total = self::BASE_PRICE + (self::SIZES[$size]['extra'] ?? 0.0);
        foreach ($fruits as $f) {
            $total += (float) $f['price'];
        }
        return round($total, 2);
    }

    public static function describe(array $fruits, string $sweet, string $ice, string $size): string
    {
        return implode(' + ', array_column($fruits, 'name')) . ' · '
            . (self::SWEETNESS[$sweet] ?? '') . ' · ' . (self::ICE[$ice] ?? '') . ' · '
            . (self::SIZES[$size]['label'] ?? '');
    }

    // ---------- Input handling ----------

    private static function pick(mixed $v, array $allowed, string $default): string
    {
        return is_string($v) && isset($allowed[$v]) ? $v : $default;
    }

    /** Turns raw form data into a safe selection (never fails; used to redisplay the form too). */
    public static function selection(array $in): array
    {
        $raw = is_array($in['fruits'] ?? null) ? $in['fruits'] : [];
        $fruits = array_values(array_unique(array_filter(array_map('intval', $raw), fn($v) => $v > 0)));
        sort($fruits);

        $name = trim((string) ($in['mix_name'] ?? $in['name'] ?? ''));

        return [
            'name'      => $name !== '' ? mb_substr($name, 0, 40) : 'My Blend',
            'fruits'    => $fruits,
            'sweetness' => self::pick($in['sweetness'] ?? null, self::SWEETNESS, 'normal'),
            'ice'       => self::pick($in['ice'] ?? null, self::ICE, 'regular'),
            'size'      => self::pick($in['size'] ?? null, self::SIZES, 'regular'),
        ];
    }

    /** @return string|null an error message, or null if the selection is valid */
    public static function validate(array $sel): ?string
    {
        if (!$sel['fruits']) {
            return 'Pick at least one fruit.';
        }
        if (count($sel['fruits']) > self::MAX_FRUITS) {
            return 'You can mix up to ' . self::MAX_FRUITS . ' fruits.';
        }
        if (count(self::fruitsByIds($sel['fruits'])) !== count($sel['fruits'])) {
            return 'One of those fruits is not available right now.';
        }
        return null;
    }

    // ---------- Saved mixes ----------

    private static function hydrate(array $m): array
    {
        $m['fruits'] = array_values(array_filter(array_map('intval', explode(',', (string) $m['fruit_ids']))));
        return $m;
    }

    /** Adds price, summary and validity using one fruit lookup. */
    private static function decorate(array $mixes): array
    {
        $ids = [];
        foreach ($mixes as $m) {
            $ids = array_merge($ids, $m['fruits']);
        }
        $all = self::fruitsByIds($ids);

        foreach ($mixes as &$m) {
            $fr = [];
            $m['valid'] = true;
            foreach ($m['fruits'] as $id) {
                if (isset($all[$id])) {
                    $fr[] = $all[$id];
                } else {
                    $m['valid'] = false;
                }
            }
            $m['price']   = self::price($fr, $m['size']);
            $m['summary'] = self::describe($fr, $m['sweetness'], $m['ice'], $m['size']);
        }
        return $mixes;
    }

    public static function favouritesForUser(int $userId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::MIX_COLUMNS . ' FROM qb_juice_mixes
            WHERE qb_mix_user_id = ? ORDER BY qb_mix_id DESC'
        );
        $stmt->execute([$userId]);
        return self::decorate(array_map([self::class, 'hydrate'], $stmt->fetchAll()));
    }

    public static function featured(): array
    {
        $rows = Database::get()->query(
            'SELECT ' . self::MIX_COLUMNS . ' FROM qb_juice_mixes
            WHERE qb_mix_is_featured = 1 ORDER BY qb_mix_id'
        )->fetchAll();
        return self::decorate(array_map([self::class, 'hydrate'], $rows));
    }

    /** A mix is visible if it is featured or belongs to this user. */
    public static function find(int $id, int $userId): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::MIX_COLUMNS . ' FROM qb_juice_mixes
            WHERE qb_mix_id = ? AND (qb_mix_is_featured = 1 OR qb_mix_user_id = ?)'
        );
        $stmt->execute([$id, $userId]);
        $row = $stmt->fetch();
        return $row ? self::decorate([self::hydrate($row)])[0] : null;
    }

    public static function countForUser(int $userId): int
    {
        $stmt = Database::get()->prepare('SELECT COUNT(*) FROM qb_juice_mixes WHERE qb_mix_user_id = ?');
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }

    public static function save(int $userId, array $sel): void
    {
        Database::get()->prepare(
            'INSERT INTO qb_juice_mixes
            (qb_mix_user_id, qb_mix_name, qb_mix_fruit_ids, qb_mix_sweetness, qb_mix_ice, qb_mix_size)
            VALUES (?, ?, ?, ?, ?, ?)'
        )->execute([$userId, $sel['name'], implode(',', $sel['fruits']),
                    $sel['sweetness'], $sel['ice'], $sel['size']]);
    }

    public static function deleteOwn(int $id, int $userId): void
    {
        Database::get()->prepare(
            'DELETE FROM qb_juice_mixes WHERE qb_mix_id = ? AND qb_mix_user_id = ?'
        )->execute([$id, $userId]);
    }

    // ---------- Admin: featured ("Community Blends of the Week") ----------

    public static function findFeatured(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::MIX_COLUMNS . ' FROM qb_juice_mixes WHERE qb_mix_id = ? AND qb_mix_is_featured = 1'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? self::decorate([self::hydrate($row)])[0] : null;
    }

    public static function createFeatured(int $adminId, array $sel): void
    {
        Database::get()->prepare(
            'INSERT INTO qb_juice_mixes
            (qb_mix_user_id, qb_mix_name, qb_mix_fruit_ids, qb_mix_sweetness, qb_mix_ice, qb_mix_size, qb_mix_is_featured)
            VALUES (?, ?, ?, ?, ?, ?, 1)'
        )->execute([$adminId, $sel['name'], implode(',', $sel['fruits']),
                    $sel['sweetness'], $sel['ice'], $sel['size']]);
    }

    public static function updateFeatured(int $id, array $sel): void
    {
        Database::get()->prepare(
            'UPDATE qb_juice_mixes SET qb_mix_name = ?, qb_mix_fruit_ids = ?, qb_mix_sweetness = ?,
            qb_mix_ice = ?, qb_mix_size = ? WHERE qb_mix_id = ? AND qb_mix_is_featured = 1'
        )->execute([$sel['name'], implode(',', $sel['fruits']), $sel['sweetness'], $sel['ice'], $sel['size'], $id]);
    }

    public static function deleteFeatured(int $id): void
    {
        Database::get()->prepare(
            'DELETE FROM qb_juice_mixes WHERE qb_mix_id = ? AND qb_mix_is_featured = 1'
        )->execute([$id]);
    }
}
