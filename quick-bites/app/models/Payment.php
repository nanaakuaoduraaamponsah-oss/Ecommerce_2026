<?php
declare(strict_types=1);

class Payment
{
    private const COLUMNS = '
        qb_payment_id AS id, qb_payment_user_id AS user_id, qb_payment_type AS type,
        qb_payment_target_id AS target_id, qb_payment_reference AS reference,
        qb_payment_amount AS amount, qb_payment_status AS status';

    /** Records a pending payment and returns its unique reference. */
    public static function start(int $userId, string $type, int $targetId, float $amount): string
    {
        $reference = 'QB' . strtoupper($type[0]) . $targetId . '-' . bin2hex(random_bytes(6));
        Database::get()->prepare(
            'INSERT INTO qb_payments
             (qb_payment_user_id, qb_payment_type, qb_payment_target_id, qb_payment_reference, qb_payment_amount)
             VALUES (?, ?, ?, ?, ?)'
        )->execute([$userId, $type, $targetId, $reference, $amount]);
        return $reference;
    }

    public static function find(string $reference): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_payments WHERE qb_payment_reference = ?'
        );
        $stmt->execute([$reference]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Asks Paystack for the real result and applies it. Safe to call many times
     * (the callback page and the webhook can both call it).
     * @return string success | failed | pending | unknown
     */
    public static function settle(string $reference): string
    {
        $p = self::find($reference);
        if (!$p) {
            return 'unknown';
        }
        if ($p['status'] === 'success') {
            return 'success';
        }

        $data   = Paystack::verify($reference);
        $status = (string) ($data['status'] ?? '');

        if ($status === 'success') {
            $expected = (int) round((float) $p['amount'] * 100);
            if ((int) ($data['amount'] ?? 0) !== $expected || ($data['currency'] ?? '') !== 'GHS') {
                error_log("Paystack amount mismatch for {$reference}: got " . json_encode($data));
                return 'failed';   // never give value for a wrong amount
            }
            self::apply($p, isset($data['channel']) ? (string) $data['channel'] : null);
            return 'success';
        }

        if ($status === 'failed' || $status === 'reversed') {
            Database::get()->prepare(
                "UPDATE qb_payments SET qb_payment_status = 'failed'
                 WHERE qb_payment_reference = ? AND qb_payment_status = 'pending'"
            )->execute([$reference]);
            return 'failed';
        }
        return 'pending';   // abandoned, ongoing, or waiting for the phone prompt
    }

    private static function apply(array $p, ?string $channel): void
    {
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT qb_payment_status FROM qb_payments WHERE qb_payment_id = ? FOR UPDATE');
            $lock->execute([$p['id']]);
            if ($lock->fetchColumn() === 'success') {   // the other request got here first
                $pdo->commit();
                return;
            }

            $pdo->prepare(
                "UPDATE qb_payments SET qb_payment_status = 'success', qb_payment_channel = ?, qb_payment_paid_at = NOW()
                 WHERE qb_payment_id = ?"
            )->execute([$channel, $p['id']]);

            if ($p['type'] === 'order') {
                $pdo->prepare(
                    "UPDATE qb_orders SET qb_order_paid = 1, qb_order_payment_method = 'online' WHERE qb_order_id = ?"
                )->execute([$p['target_id']]);
            } else {
                $pdo->prepare(
                    'UPDATE qb_event_bookings SET qb_booking_deposit_paid = 1 WHERE qb_booking_id = ?'
                )->execute([$p['target_id']]);
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
