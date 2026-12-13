<?php
declare(strict_types=1);

/** Fruits used by the Juice Studio. Managed by the admin. */
class Fruit
{
    private const COLUMNS = '
        qb_fruit_id AS id, qb_fruit_name AS name, qb_fruit_price AS price,
        qb_fruit_color AS color, qb_fruit_is_available AS available';

    public static function all(): array
    {
        return Database::get()->query(
            'SELECT ' . self::COLUMNS . ' FROM qb_fruits ORDER BY qb_fruit_name'
        )->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT ' . self::COLUMNS . ' FROM qb_fruits WHERE qb_fruit_id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function nameTaken(string $name, ?int $exceptId = null): bool
    {
        $stmt = Database::get()->prepare('SELECT qb_fruit_id FROM qb_fruits WHERE LOWER(qb_fruit_name) = LOWER(?)');
        $stmt->execute([$name]);
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $id) {
            if ($exceptId === null || (int) $id !== $exceptId) {
                return true;
            }
        }
        return false;
    }

    public static function create(string $name, float $price, string $color): void
    {
        Database::get()->prepare(
            'INSERT INTO qb_fruits (qb_fruit_name, qb_fruit_price, qb_fruit_color, qb_fruit_is_available)
            VALUES (?, ?, ?, 1)'
        )->execute([$name, $price, $color]);
    }

    public static function update(int $id, string $name, float $price, string $color): void
    {
        Database::get()->prepare(
            'UPDATE qb_fruits SET qb_fruit_name = ?, qb_fruit_price = ?, qb_fruit_color = ? WHERE qb_fruit_id = ?'
        )->execute([$name, $price, $color, $id]);
    }

    public static function toggle(int $id): void
    {
        Database::get()->prepare(
            'UPDATE qb_fruits SET qb_fruit_is_available = 1 - qb_fruit_is_available WHERE qb_fruit_id = ?'
        )->execute([$id]);
    }

    /** How many saved mixes (featured or customers' favourites) contain this fruit. */
    public static function mixesUsing(int $id): int
    {
        $n = 0;
        foreach (Database::get()->query('SELECT qb_mix_fruit_ids FROM qb_juice_mixes')->fetchAll(PDO::FETCH_COLUMN) as $csv) {
            if (in_array($id, array_map('intval', explode(',', (string) $csv)), true)) {
                $n++;
            }
        }
        return $n;
    }

    public static function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM qb_fruits WHERE qb_fruit_id = ?')->execute([$id]);
    }
}
