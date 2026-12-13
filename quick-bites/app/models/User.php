<?php
declare(strict_types=1);

class User
{
    private const COLUMNS = '
        qb_user_id AS id, qb_user_name AS name, qb_user_email AS email,
        qb_user_phone AS phone, qb_user_password_hash AS password_hash,
        qb_user_role AS role';

    public static function findByEmail(string $email): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_users WHERE qb_user_email = ?'
        );
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public static function create(string $name, string $email, string $phone, string $password): int
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = Database::get()->prepare(
            'INSERT INTO qb_users (qb_user_name, qb_user_email, qb_user_phone, qb_user_password_hash)
            VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$name, $email, $phone !== '' ? $phone : null, $hash]);
        return (int) Database::get()->lastInsertId();
    }

    public static function verifyLogin(string $email, string $password): ?array
    {
        $user = self::findByEmail($email);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return null;
        }
        return $user;
    }
    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT ' . self::COLUMNS . ' FROM qb_users WHERE qb_user_id = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}