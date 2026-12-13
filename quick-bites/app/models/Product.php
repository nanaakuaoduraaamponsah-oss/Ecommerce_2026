<?php
declare(strict_types=1);

class Product
{
    public const HEAT_LEVELS = ['mild' => 'Mild', 'medium' => 'Medium', 'hot' => 'Hot', 'brave' => 'Brave'];

    private const COLUMNS = '
        qb_product_id AS id, qb_product_name AS name,
        qb_product_description AS description, qb_product_price AS price,
        qb_product_category AS category, qb_product_is_available AS is_available,
        qb_product_image AS image, qb_product_has_heat AS has_heat';

    // ---------- Customer side ----------

    public static function allAvailable(?string $category = null): array
    {
        $sql = 'SELECT ' . self::COLUMNS . ' FROM qb_products WHERE qb_product_is_available = 1';
        $params = [];
        if ($category !== null && $category !== '') {
            $sql .= ' AND qb_product_category = ?';
            $params[] = $category;
        }
        $sql .= ' ORDER BY qb_product_category, qb_product_name';

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function featured(int $limit = 3): array
    {
        return Database::get()->query(
            'SELECT ' . self::COLUMNS . ' FROM qb_products
            WHERE qb_product_is_available = 1
            ORDER BY qb_product_id LIMIT ' . (int) $limit
        )->fetchAll();
    }

    public static function categories(): array
    {
        return Database::get()->query(
            'SELECT DISTINCT qb_product_category FROM qb_products
            WHERE qb_product_is_available = 1 ORDER BY qb_product_category'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_products WHERE qb_product_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Returns available products keyed by id. */
    public static function findManyAvailable(array $ids): array
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_products
            WHERE qb_product_is_available = 1 AND qb_product_id IN (' . $in . ')'
        );
        $stmt->execute($ids);

        $out = [];
        foreach ($stmt->fetchAll() as $row) {
            $out[(int) $row['id']] = $row;
        }
        return $out;
    }

    // ---------- Admin side ----------

    public static function allForAdmin(): array
    {
        return Database::get()->query(
            'SELECT ' . self::COLUMNS . ' FROM qb_products ORDER BY qb_product_category, qb_product_name'
        )->fetchAll();
    }

    public static function allCategories(): array
    {
        return Database::get()->query(
            'SELECT DISTINCT qb_product_category FROM qb_products ORDER BY qb_product_category'
        )->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function countAll(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM qb_products')->fetchColumn();
    }

    public static function create(array $d): int
    {
        Database::get()->prepare(
            'INSERT INTO qb_products
            (qb_product_name, qb_product_description, qb_product_price,
            qb_product_category, qb_product_is_available, qb_product_image, qb_product_has_heat)
            VALUES (?, ?, ?, ?, ?, ?, ?)'
        )->execute([
            $d['name'], $d['description'] !== '' ? $d['description'] : null,
            $d['price'], $d['category'], $d['is_available'], $d['image'], $d['has_heat'],
        ]);
        return (int) Database::get()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        Database::get()->prepare(
            'UPDATE qb_products SET
                qb_product_name = ?, qb_product_description = ?, qb_product_price = ?,
                qb_product_category = ?, qb_product_is_available = ?, qb_product_image = ?,
                qb_product_has_heat = ?
            WHERE qb_product_id = ?'
        )->execute([
            $d['name'], $d['description'] !== '' ? $d['description'] : null,
            $d['price'], $d['category'], $d['is_available'], $d['image'], $d['has_heat'], $id,
        ]);
    }

    public static function toggleAvailable(int $id): void
    {
        Database::get()->prepare(
            'UPDATE qb_products SET qb_product_is_available = 1 - qb_product_is_available
            WHERE qb_product_id = ?'
        )->execute([$id]);
    }

    /** Throws PDOException if the product appears in past orders. */
    public static function delete(int $id): void
    {
        Database::get()->prepare('DELETE FROM qb_products WHERE qb_product_id = ?')->execute([$id]);
    }
}