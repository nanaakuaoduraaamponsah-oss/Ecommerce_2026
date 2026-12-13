<?php
declare(strict_types=1);

/** Thin wrapper around the Paystack API. The secret key never leaves the server. */
class Paystack
{
    private const API = 'https://api.paystack.co';

    public static function enabled(): bool
    {
        return str_starts_with((string) config('paystack_secret'), 'sk_') && function_exists('curl_init');
    }

    /** @return array Paystack "data": authorization_url, access_code, reference */
    public static function initialize(string $email, float $amount, string $reference, string $callback, array $meta): array
    {
        return self::request('POST', '/transaction/initialize', [
            'email'        => $email,
            'amount'       => (int) round($amount * 100),   // pesewas
            'currency'     => 'GHS',
            'reference'    => $reference,
            'callback_url' => $callback,
            'metadata'     => $meta,
        ]);
    }

    /** @return array Paystack "data": status, amount, currency, channel, ... */
    public static function verify(string $reference): array
    {
        return self::request('GET', '/transaction/verify/' . rawurlencode($reference));
    }

    /** Checks the x-paystack-signature header of a webhook call. */
    public static function validSignature(string $rawBody, string $signature): bool
    {
        $calc = hash_hmac('sha512', $rawBody, (string) config('paystack_secret'));
        return $signature !== '' && hash_equals($calc, $signature);
    }

    private static function request(string $method, string $path, ?array $body = null): array
    {
        $ch = curl_init(self::API . $path);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 25,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . config('paystack_secret'),
                'Content-Type: application/json',
            ],
        ]);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $raw = curl_exec($ch);
        if ($raw === false) {
            throw new RuntimeException('Could not reach Paystack: ' . curl_error($ch));
        }

        $json = json_decode((string) $raw, true);
        if (!is_array($json) || empty($json['status'])) {
            throw new RuntimeException('Paystack error: ' . (is_array($json) ? ($json['message'] ?? 'unknown') : 'bad response'));
        }
        return is_array($json['data'] ?? null) ? $json['data'] : [];
    }
}
