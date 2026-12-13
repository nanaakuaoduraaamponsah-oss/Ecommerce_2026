<?php
declare(strict_types=1);

class Combo
{
    private const COLUMNS = '
        qb_combo_id AS id, qb_combo_name AS name, qb_combo_description AS description,
        qb_combo_price AS price, qb_combo_available_from AS available_from,
        qb_combo_available_until AS available_until, qb_combo_is_active AS is_active';

    /** All active combos (including ones outside their time window, shown as unavailable). */
    public static function active(): array
    {
        $rows = Database::get()->query(
            'SELECT ' . self::COLUMNS . ' FROM qb_combos WHERE qb_combo_is_active = 1 ORDER BY qb_combo_price'
        )->fetchAll();
        return array_map([self::class, 'decorate'], $rows);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT ' . self::COLUMNS . ' FROM qb_combos WHERE qb_combo_id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? self::decorate($row) : null;
    }

    /** Combos that can be bought right now, keyed by id. */
    public static function findManyOpenNow(array $ids): array
    {
        $out = [];
        foreach (array_unique(array_map('intval', $ids)) as $id) {
            $c = self::find($id);
            if ($c && $c['open']) {
                $out[$id] = $c;
            }
        }
        return $out;
    }

    // ---------- Admin ----------

    /** Every combo, including hidden ones. */
    public static function allForAdmin(): array
    {
        $rows = Database::get()->query(
            'SELECT ' . self::COLUMNS . ' FROM qb_combos ORDER BY qb_combo_name'
        )->fetchAll();
        return array_map([self::class, 'decorate'], $rows);
    }

    /** @return array<int,int> product_id => quantity */
    public static function items(int $comboId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT qb_citem_product_id, qb_citem_quantity FROM qb_combo_items
            WHERE qb_citem_combo_id = ? ORDER BY qb_citem_id'
        );
        $stmt->execute([$comboId]);
        $out = [];
        foreach ($stmt->fetchAll() as $r) {
            $out[(int) $r['qb_citem_product_id']] = (int) $r['qb_citem_quantity'];
        }
        return $out;
    }

    /** @param array<int,int> $items product_id => quantity */
    public static function create(array $d, array $items): int
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO qb_combos
                (qb_combo_name, qb_combo_description, qb_combo_price,
                qb_combo_available_from, qb_combo_available_until, qb_combo_is_active)
                VALUES (?, ?, ?, ?, ?, ?)'
            )->execute([$d['name'], $d['description'], $d['price'], $d['from'], $d['until'], $d['active']]);
            $id = (int) $pdo->lastInsertId();
            self::writeItems($id, $items);
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** @param array<int,int> $items product_id => quantity */
    public static function update(int $id, array $d, array $items): void
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE qb_combos SET qb_combo_name = ?, qb_combo_description = ?, qb_combo_price = ?,
                qb_combo_available_from = ?, qb_combo_available_until = ?, qb_combo_is_active = ?
                WHERE qb_combo_id = ?'
            )->execute([$d['name'], $d['description'], $d['price'], $d['from'], $d['until'], $d['active'], $id]);
            $pdo->prepare('DELETE FROM qb_combo_items WHERE qb_citem_combo_id = ?')->execute([$id]);
            self::writeItems($id, $items);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function toggleActive(int $id): void
    {
        Database::get()->prepare(
            'UPDATE qb_combos SET qb_combo_is_active = 1 - qb_combo_is_active WHERE qb_combo_id = ?'
        )->execute([$id]);
    }

    public static function delete(int $id): void
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('DELETE FROM qb_combo_items WHERE qb_citem_combo_id = ?')->execute([$id]);
            $pdo->prepare('DELETE FROM qb_combos WHERE qb_combo_id = ?')->execute([$id]);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    private static function writeItems(int $comboId, array $items): void
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO qb_combo_items (qb_citem_combo_id, qb_citem_product_id, qb_citem_quantity) VALUES (?, ?, ?)'
        );
        foreach ($items as $productId => $qty) {
            $stmt->execute([$comboId, (int) $productId, (int) $qty]);
        }
    }

    private static function decorate(array $c): array
    {
        $stmt = Database::get()->prepare(
            'SELECT p.qb_product_name AS name, p.qb_product_price AS price,
                    p.qb_product_is_available AS available, ci.qb_citem_quantity AS quantity
            FROM qb_combo_items ci JOIN qb_products p ON p.qb_product_id = ci.qb_citem_product_id
            WHERE ci.qb_citem_combo_id = ? ORDER BY ci.qb_citem_id'
        );
        $stmt->execute([$c['id']]);

        $regular = 0.0;
        $inStock = true;
        $names   = [];
        foreach ($stmt->fetchAll() as $r) {
            $regular += (float) $r['price'] * (int) $r['quantity'];
            $inStock = $inStock && (int) $r['available'] === 1;
            $names[] = ((int) $r['quantity'] > 1 ? $r['quantity'] . ' × ' : '') . $r['name'];
        }

        $c['contents']      = $names;
        $c['regular_price'] = round($regular, 2);
        $c['savings']       = max(0.0, round($regular - (float) $c['price'], 2));
        $c['window']        = self::windowLabel($c);
        $c['open']          = (int) $c['is_active'] === 1 && $names && $inStock && self::inWindow($c);
        return $c;
    }

    private static function inWindow(array $c): bool
    {
        $from  = $c['available_from'];
        $until = $c['available_until'];
        if ($from === null || $until === null) {
            return true;
        }
        $now = date('H:i:s');   // Africa/Accra, set in index.php
        return $from <= $until
            ? ($now >= $from && $now <= $until)
            : ($now >= $from || $now <= $until);   // window crossing midnight
    }

    private static function windowLabel(array $c): string
    {
        if ($c['available_from'] === null || $c['available_until'] === null) {
            return 'Available all day';
        }
        return 'Daily ' . date('g:i A', strtotime($c['available_from']))
            . ' – ' . date('g:i A', strtotime($c['available_until']));
    }
}