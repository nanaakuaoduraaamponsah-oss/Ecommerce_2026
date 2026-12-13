<?php
declare(strict_types=1);

class EventBooking
{
    public const TYPES = [
        'wedding' => 'Wedding', 'funeral' => 'Funeral', 'school' => 'School event',
        'corporate' => 'Corporate function', 'birthday' => 'Birthday / party', 'other' => 'Other',
    ];
    public const STATUS = [
        'pending' => 'Pending confirmation', 'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled', 'completed' => 'Completed',
    ];

    // Placeholders: confirm with Quick Bites
    public const MIN_GUESTS     = 20;
    public const MAX_GUESTS     = 2000;
    public const MIN_DAYS_AHEAD = 3;
    public const MAX_PER_DAY    = 2;        // confirmed events per date
    public const MAX_SERVINGS   = 3;        // per guest, per item
    public const SERVICE_FEE    = 150.00;   // setup + serving staff
    public const DEPOSIT_RATE   = 0.30;
    public const TIERS          = [[200, 0.10], [100, 0.07], [50, 0.05]];   // [min guests, discount]

    private const COLUMNS = '
        qb_booking_id AS id, qb_booking_user_id AS user_id, qb_booking_event_type AS event_type,
        qb_booking_date AS event_date, qb_booking_time AS event_time, qb_booking_venue AS venue,
        qb_booking_guests AS guests, qb_booking_package AS package, qb_booking_phone AS phone,
        qb_booking_notes AS notes, qb_booking_service_fee AS service_fee,
        qb_booking_discount AS discount, qb_booking_total AS total, qb_booking_deposit AS deposit,
        qb_booking_deposit_paid AS deposit_paid, qb_booking_status AS status,
        qb_booking_created_at AS created_at';

    // ---------- Quote ----------

    public static function discountRate(int $guests): float
    {
        foreach (self::TIERS as [$min, $rate]) {
            if ($guests >= $min) {
                return $rate;
            }
        }
        return 0.0;
    }

    /**
     * @param array $products  available products keyed by id
     * @param array $servings  product id => servings per guest
     */
    public static function quote(array $products, array $servings, int $guests, bool $service): array
    {
        $lines   = [];
        $perHead = 0.0;
        foreach ($servings as $id => $n) {
            if (!isset($products[$id]) || $n < 1) {
                continue;
            }
            $price    = (float) $products[$id]['price'];
            $perHead += $price * $n;
            $lines[]  = ['id' => (int) $id, 'name' => $products[$id]['name'], 'price' => $price, 'servings' => (int) $n];
        }

        $food     = round($perHead * $guests, 2);
        $discount = round($food * self::discountRate($guests), 2);
        $fee      = $service ? self::SERVICE_FEE : 0.0;
        $total    = round($food - $discount + $fee, 2);

        return [
            'lines' => $lines, 'per_head' => round($perHead, 2), 'food' => $food,
            'discount' => $discount, 'service_fee' => $fee, 'total' => $total,
            'deposit' => round($total * self::DEPOSIT_RATE, 2),
        ];
    }

    /** Preset packages mapped to real product ids (names that don't exist are skipped). */
    public static function presets(array $products): array
    {
        $byName = [];
        foreach ($products as $p) {
            $byName[$p['name']] = (int) $p['id'];
        }
        $defs = [
            'standard' => ['Kelewele' => 1, 'Corn Dog' => 1, 'Fresh Fruit Juice' => 1],
            'premium'  => ['Kelewele' => 1, 'Kosua ne Meko' => 1, 'Corn Dog' => 1,
                        'Sausage Kebab' => 1, 'Fresh Fruit Juice' => 2],
        ];
        $out = [];
        foreach ($defs as $key => $names) {
            $out[$key] = [];
            foreach ($names as $name => $n) {
                if (isset($byName[$name])) {
                    $out[$key][$byName[$name]] = $n;
                }
            }
        }
        return $out;
    }

    // ---------- Data ----------

    public static function dateIsFull(string $date, int $excludeId = 0): bool
    {
        $stmt = Database::get()->prepare(
            "SELECT COUNT(*) FROM qb_event_bookings
            WHERE qb_booking_date = ? AND qb_booking_status = 'confirmed' AND qb_booking_id <> ?"
        );
        $stmt->execute([$date, $excludeId]);
        return (int) $stmt->fetchColumn() >= self::MAX_PER_DAY;
    }

    public static function create(int $userId, array $d, array $quote): int
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'INSERT INTO qb_event_bookings
                (qb_booking_user_id, qb_booking_event_type, qb_booking_date, qb_booking_time,
                qb_booking_venue, qb_booking_guests, qb_booking_package, qb_booking_phone,
                qb_booking_notes, qb_booking_service_fee, qb_booking_discount,
                qb_booking_total, qb_booking_deposit)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([
                $userId, $d['event_type'], $d['date'], $d['time'], $d['venue'], $d['guests'],
                $d['package'], $d['phone'], $d['notes'] !== '' ? $d['notes'] : null,
                $quote['service_fee'], $quote['discount'], $quote['total'], $quote['deposit'],
            ]);
            $id = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO qb_booking_items
                (qb_bitem_booking_id, qb_bitem_product_id, qb_bitem_name, qb_bitem_price, qb_bitem_servings)
                VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($quote['lines'] as $l) {
                $stmt->execute([$id, $l['id'], $l['name'], $l['price'], $l['servings']]);
            }
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findForUser(int $id, int $userId): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_event_bookings
            WHERE qb_booking_id = ? AND qb_booking_user_id = ?'
        );
        $stmt->execute([$id, $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_event_bookings
            WHERE qb_booking_user_id = ? ORDER BY qb_booking_id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function items(int $id): array
    {
        $stmt = Database::get()->prepare(
            'SELECT qb_bitem_name AS name, qb_bitem_price AS price, qb_bitem_servings AS servings
            FROM qb_booking_items WHERE qb_bitem_booking_id = ? ORDER BY qb_bitem_id'
        );
        $stmt->execute([$id]);
        return $stmt->fetchAll();
    }

    // ---------- Admin ----------

    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ', qb_user_name AS customer_name, qb_user_email AS customer_email
            FROM qb_event_bookings JOIN qb_users ON qb_user_id = qb_booking_user_id
            WHERE qb_booking_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function allForAdmin(string $filter = 'pending'): array
    {
        $where = isset(self::STATUS[$filter]) ? 'qb_booking_status = ' . Database::get()->quote($filter) : '1 = 1';
        $dir   = in_array($filter, ['pending', 'confirmed'], true) ? 'ASC' : 'DESC';

        return Database::get()->query(
            'SELECT ' . self::COLUMNS . ', qb_user_name AS customer_name
            FROM qb_event_bookings JOIN qb_users ON qb_user_id = qb_booking_user_id
            WHERE ' . $where . ' ORDER BY qb_booking_date ' . $dir . ', qb_booking_id ' . $dir . ' LIMIT 200'
        )->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::get()->prepare('UPDATE qb_event_bookings SET qb_booking_status = ? WHERE qb_booking_id = ?')
            ->execute([$status, $id]);
    }

    public static function setDepositPaid(int $id, bool $paid): void
    {
        Database::get()->prepare('UPDATE qb_event_bookings SET qb_booking_deposit_paid = ? WHERE qb_booking_id = ?')
            ->execute([$paid ? 1 : 0, $id]);
    }
}