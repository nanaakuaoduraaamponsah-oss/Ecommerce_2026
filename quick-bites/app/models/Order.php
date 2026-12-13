<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with structuring SQL queries and database methods.
 * - Suggestions for retrieving and organising order records.
 * - Assistance with implementing database transactions
 *   and handling order items.
 *
 * Independently developed:
 * - Defining the required order data and database operations.
 * - Determining the relationship between orders and order items.
 * - Establishing the order creation and retrieval requirements.
 * - Reviewing and testing database operations.
 */

declare(strict_types=1);

class Order
{
    public const DELIVERY_FEE = 45.00;

    public const LABELS = [
        'received'   => 'Order received',
        'preparing'  => 'Preparing',
        'ready'      => 'Ready for pickup',
        'on_the_way' => 'On the way',
        'completed'  => 'Completed',
        'cancelled'  => 'Cancelled',
    ];


    private const COLUMNS = '
        qb_order_id AS id, qb_order_user_id AS user_id, qb_order_type AS type,
        qb_order_status AS status, qb_order_phone AS phone,
        qb_order_delivery_address AS address, qb_order_notes AS notes,
        qb_order_delivery_fee AS delivery_fee, qb_order_discount AS discount,
        qb_order_points_used AS points_used, qb_order_total AS total,
        qb_order_payment_method AS payment_method, qb_order_paid AS paid,
        qb_order_created_at AS created_at';

    /** Short payment description for views: [label, css status class] */
    public static function paymentInfo(array $o): array
    {
        if ((int) $o['paid'] === 1) {
            return ['Paid online', 'status-completed'];
        }
        if ($o['payment_method'] === 'online') {
            return ['Awaiting payment', 'status-pending'];
        }
        return ['Cash on ' . ($o['type'] === 'delivery' ? 'delivery' : 'pickup'), 'status-off'];
    }

    /** The stages an order moves through, depending on its type. */
    public static function steps(string $type): array
    {
        return $type === 'delivery'
            ? ['received', 'preparing', 'on_the_way', 'completed']
            : ['received', 'preparing', 'ready', 'completed'];
    }

    public static function create(
        int $userId, string $type, string $phone, ?string $address, ?string $notes,
        array $items, string $paymentMethod = 'online'
    ): int {
        $pdo      = Database::get();
        $fee      = $type === 'delivery' ? self::DELIVERY_FEE : 0.00;
        $subtotal = Cart::total($items);

        $pdo->beginTransaction();
        try {
            $discount = 0.00;   // no discounts at the moment
            $points   = 0;      // column kept for old orders
            $total    = round($subtotal - $discount + $fee, 2);

            $pdo->prepare(
                'INSERT INTO qb_orders
                (qb_order_user_id, qb_order_type, qb_order_phone, qb_order_delivery_address,
                qb_order_notes, qb_order_delivery_fee, qb_order_discount, qb_order_points_used, qb_order_total,
                qb_order_payment_method)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            )->execute([$userId, $type, $phone, $address, $notes, $fee, $discount, $points, $total,
                        $paymentMethod === 'online' ? 'online' : 'cash']);
            $orderId = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                'INSERT INTO qb_order_items
                (qb_item_order_id, qb_item_product_id, qb_item_type, qb_item_name, qb_item_details,
                qb_item_price, qb_item_quantity, qb_item_subtotal)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($items as $i) {
                $stmt->execute([$orderId, $i['product_id'], $i['type'], $i['name'], $i['details'],
                                $i['price'], $i['quantity'], $i['subtotal']]);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Only returns the order if it belongs to this user. */
    public static function findForUser(int $orderId, int $userId): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_orders WHERE qb_order_id = ? AND qb_order_user_id = ?'
        );
        $stmt->execute([$orderId, $userId]);
        return $stmt->fetch() ?: null;
    }

    public static function forUser(int $userId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_orders
            WHERE qb_order_user_id = ? ORDER BY qb_order_id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function items(int $orderId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT qb_item_name AS name, qb_item_details AS details, qb_item_type AS type,
                    qb_item_price AS price, qb_item_quantity AS quantity, qb_item_subtotal AS subtotal
            FROM qb_order_items WHERE qb_item_order_id = ? ORDER BY qb_item_id'
        );
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }

    // ---------- Admin ----------

    /** Single order with customer details (not restricted to one user). */
    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ',
                    qb_user_name AS customer_name, qb_user_email AS customer_email
             FROM qb_orders JOIN qb_users ON qb_user_id = qb_order_user_id
             WHERE qb_order_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** $filter: active | completed | cancelled | all */
    public static function allForAdmin(string $filter = 'active'): array
    {
        $where = match ($filter) {
            'active'    => "qb_order_status NOT IN ('completed','cancelled')",
            'completed' => "qb_order_status = 'completed'",
            'cancelled' => "qb_order_status = 'cancelled'",
            default     => '1 = 1',
        };
        $dir = $filter === 'active' ? 'ASC' : 'DESC';

        return Database::get()->query(
            'SELECT ' . self::COLUMNS . ',
                    qb_user_name AS customer_name, qb_user_email AS customer_email
             FROM qb_orders JOIN qb_users ON qb_user_id = qb_order_user_id
             WHERE ' . $where . ' ORDER BY qb_order_id ' . $dir . ' LIMIT 200'
        )->fetchAll();
    }

    public static function updateStatus(int $id, string $status): void
    {
        Database::get()->prepare(
            'UPDATE qb_orders SET qb_order_status = ? WHERE qb_order_id = ?'
        )->execute([$status, $id]);
    }

    public static function stats(): array
    {
        $pdo = Database::get();
        $active = (int) $pdo->query(
            "SELECT COUNT(*) FROM qb_orders WHERE qb_order_status NOT IN ('completed','cancelled')"
        )->fetchColumn();

        $stmt = $pdo->prepare(
            "SELECT COUNT(*), COALESCE(SUM(qb_order_total), 0) FROM qb_orders
             WHERE DATE(qb_order_created_at) = ? AND qb_order_status <> 'cancelled'"
        );
        $stmt->execute([date('Y-m-d')]);
        [$todayCount, $todaySales] = $stmt->fetch(PDO::FETCH_NUM);

        return [
            'active'      => $active,
            'today_count' => (int) $todayCount,
            'today_sales' => (float) $todaySales,
        ];
    }
}
