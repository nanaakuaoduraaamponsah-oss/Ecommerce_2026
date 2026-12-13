<?php
declare(strict_types=1);

class Cart
{
    private const MAX_QTY = 20;

// ---------- Adding ----------

    public static function addProduct(int $id, int $qty, ?string $heat): void
    {
        self::push('p' . $id . ($heat ? '-' . $heat : ''),
            ['type' => 'product', 'id' => $id, 'heat' => $heat], $qty);
    }

    public static function addCombo(int $id, int $qty): void
    {
        self::push('c' . $id, ['type' => 'combo', 'id' => $id], $qty);
    }

    /** $mix = a validated JuiceMix::selection() */
    public static function addJuice(array $mix, int $qty): void
    {
        $line = [
            'type' => 'juice', 'name' => $mix['name'], 'fruits' => $mix['fruits'],
            'sweetness' => $mix['sweetness'], 'ice' => $mix['ice'], 'size' => $mix['size'],
        ];
        self::push('j' . substr(md5(json_encode($line)), 0, 12), $line, $qty);
    }

    private static function push(string $key, array $line, int $qty): void
    {
        $current = $_SESSION['cart'][$key]['qty'] ?? 0;
        $line['qty'] = min($current + max(1, $qty), self::MAX_QTY);
        $_SESSION['cart'][$key] = $line;
    }

    // ---------- Changing ----------

    public static function set(string $key, int $qty): void
    {
        if (!isset($_SESSION['cart'][$key])) {
            return;
        }
        if ($qty <= 0) {
            self::remove($key);
            return;
        }
        $_SESSION['cart'][$key]['qty'] = min($qty, self::MAX_QTY);
    }

    public static function remove(string $key): void
    {
        unset($_SESSION['cart'][$key]);
    }

    public static function clear(): void
    {
        unset($_SESSION['cart']);
    }

    public static function count(): int
    {
        return (int) array_sum(array_column($_SESSION['cart'] ?? [], 'qty'));
    }

    // ---------- Reading ----------

    /**
     * Cart lines with live prices. Each item has:
     * key, type, product_id, name, details, price, quantity, subtotal
     */
    public static function items(): array
    {
        $productIds = $comboIds = $fruitIds = [];

        foreach ($_SESSION['cart'] ?? [] as $key => $line) {
            if (!is_array($line) || !isset($line['type'], $line['qty'])) {
                unset($_SESSION['cart'][$key]);   // old-format entry
                continue;
            }
            if ($line['type'] === 'product') {
                $productIds[] = (int) $line['id'];
            } elseif ($line['type'] === 'combo') {
                $comboIds[] = (int) $line['id'];
            } elseif ($line['type'] === 'juice') {
                $fruitIds = array_merge($fruitIds, array_map('intval', (array) $line['fruits']));
            }
        }

        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            return [];
        }

        $products = Product::findManyAvailable($productIds);
        $combos   = Combo::findManyOpenNow($comboIds);
        $fruits   = JuiceMix::fruitsByIds($fruitIds);

        $items   = [];
        $dropped = false;

        foreach ($cart as $key => $line) {
            $row = null;

            if ($line['type'] === 'product' && isset($products[(int) $line['id']])) {
                $p    = $products[(int) $line['id']];
                $heat = $line['heat'] ?? null;
                if ($heat !== null && (!(int) $p['has_heat'] || !isset(Product::HEAT_LEVELS[$heat]))) {
                    $heat = null;
                }
                $row = [
                    'product_id' => (int) $p['id'], 'name' => $p['name'],
                    'details'    => $heat ? 'Heat: ' . Product::HEAT_LEVELS[$heat] : null,
                    'price'      => (float) $p['price'],
                ];
            } elseif ($line['type'] === 'combo' && isset($combos[(int) $line['id']])) {
                $c   = $combos[(int) $line['id']];
                $row = [
                    'product_id' => null, 'name' => 'Combo: ' . $c['name'],
                    'details'    => implode(', ', $c['contents']), 'price' => (float) $c['price'],
                ];
            } elseif ($line['type'] === 'juice') {
                $fr = [];
                foreach ((array) $line['fruits'] as $fid) {
                    if (isset($fruits[(int) $fid])) {
                        $fr[] = $fruits[(int) $fid];
                    }
                }
                if ($fr && count($fr) === count((array) $line['fruits'])) {
                    $row = [
                        'product_id' => null, 'name' => 'Juice Mix: ' . $line['name'],
                        'details'    => JuiceMix::describe($fr, $line['sweetness'], $line['ice'], $line['size']),
                        'price'      => JuiceMix::price($fr, $line['size']),
                    ];
                }
            }

            if ($row === null) {
                unset($_SESSION['cart'][$key]);   // removed, sold out, or combo outside its time window
                $dropped = true;
                continue;
            }

            $qty = (int) $line['qty'];
            $items[] = $row + [
                'key' => (string) $key, 'type' => $line['type'],
                'quantity' => $qty, 'subtotal' => round($row['price'] * $qty, 2),
            ];
        }

        if ($dropped) {
            flash('error', 'Some items in your cart are no longer available and were removed.');
        }
        return $items;
    }

    public static function total(array $items): float
    {
        return round(array_sum(array_column($items, 'subtotal')), 2);
    }
}