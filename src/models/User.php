<?php
class User
{
    public static function findByEmail(string $email): ?array
    {
        return db_one('SELECT * FROM users WHERE email = ?', 's', [$email]);
    }
    public static function emailExists(string $email): bool
    {
        return self::findByEmail($email) !== null;
    }
    public static function createCustomer(array $data): int
    {
        $db = db();
        $db->begin_transaction();
        try {
            $id = db_run("INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, 'customer')",
                'sss', [$data['name'], $data['email'], password_hash($data['password'], PASSWORD_DEFAULT)]);
            db_run('INSERT INTO customers (user_id, phone, address) VALUES (?, ?, ?)', 'iss', [$id, $data['phone'], $data['address']]);
            $db->commit();
            return $id;
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }
    public static function recordAdminLogin(int $userId): void
    {
        db_run('UPDATE admins SET last_login = NOW() WHERE user_id = ?', 'i', [$userId]);
    }
}
