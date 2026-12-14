<?php
class Cart
{
    public static function id(bool $create = false): ?int
    {
        $user = $_SESSION['user'] ?? null;
        if ($user && $user['role'] === 'customer') {
            $row = db_one('SELECT cart_id FROM shopping_carts WHERE customer_id = ?', 'i', [$user['user_id']]);
            if ($row) {
                return (int) $row['cart_id'];
            }
            return $create ? db_run('INSERT INTO shopping_carts (customer_id, session_id) VALUES (?, ?)', 'is', [$user['user_id'], 'customer-' . $user['user_id']]) : null;
        }
        $row = db_one('SELECT cart_id FROM shopping_carts WHERE session_id = ? AND customer_id IS NULL', 's', [session_id()]);
        if ($row) {
            return (int) $row['cart_id'];
        }
        return $create ? db_run('INSERT INTO shopping_carts (session_id) VALUES (?)', 's', [session_id()]) : null;
    }
    public static function lines(): array
    {
        $cartId = self::id();
        if (!$cartId) {
            return [];
        }
        return db_all("SELECT l.*, si.image_path, si.item_kind, COALESCE(c.category_name, pt.type_name) AS group_name, pr.stock_quantity
            FROM v_cart_lines l JOIN store_items si ON si.item_id = l.item_id
            LEFT JOIN products pr ON pr.item_id = si.item_id LEFT JOIN categories c ON c.category_id = pr.category_id
            LEFT JOIN pet_types pt ON pt.type_id = si.type_id
            WHERE l.cart_id = ? ORDER BY l.cart_item_id", 'i', [$cartId]);
    }
    public static function count(): int
    {
        $cartId = self::id();
        return $cartId ? (int) db_one('SELECT COUNT(*) AS n FROM cart_items WHERE cart_id = ?', 'i', [$cartId])['n'] : 0;
    }
    public static function add(array $item, int $quantity): void
    {
        $cartId = self::id(true);
        $limit = $item['item_kind'] === 'product' ? min(99, (int) $item['stock_quantity']) : 99;
        $quantity = max(1, min($limit, $quantity));
        db_run('INSERT INTO cart_items (cart_id, item_id, quantity, unit_price) VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE quantity = LEAST(quantity + VALUES(quantity), ?)',
            'iiidi', [$cartId, $item['item_id'], $quantity, $item['current_price'], $limit]);
    }
    public static function setQuantity(int $cartItemId, int $quantity): void
    {
        $cartId = self::id();
        if ($cartId) {
            db_run('UPDATE cart_items ci LEFT JOIN products pr ON pr.item_id = ci.item_id
                SET ci.quantity = LEAST(GREATEST(?, 1), 99, COALESCE(pr.stock_quantity, 99))
                WHERE ci.cart_item_id = ? AND ci.cart_id = ?', 'iii', [$quantity, $cartItemId, $cartId]);
        }
    }
    public static function remove(int $cartItemId): void
    {
        $cartId = self::id();
        if ($cartId) {
            db_run('DELETE FROM cart_items WHERE cart_item_id = ? AND cart_id = ?', 'ii', [$cartItemId, $cartId]);
        }
    }
    public static function mergeGuestCart(int $customerId): void
    {
        $guest = db_one('SELECT cart_id FROM shopping_carts WHERE session_id = ? AND customer_id IS NULL', 's', [session_id()]);
        if (!$guest) {
            return;
        }
        $own = db_one('SELECT cart_id FROM shopping_carts WHERE customer_id = ?', 'i', [$customerId]);
        if (!$own) {
            db_run('UPDATE shopping_carts SET customer_id = ?, session_id = ? WHERE cart_id = ?', 'isi', [$customerId, 'customer-' . $customerId, $guest['cart_id']]);
            return;
        }
        db_run('INSERT INTO cart_items (cart_id, item_id, quantity, unit_price)
            SELECT ?, item_id, quantity, unit_price FROM cart_items WHERE cart_id = ?
            ON DUPLICATE KEY UPDATE quantity = LEAST(cart_items.quantity + VALUES(quantity), 99)', 'ii', [$own['cart_id'], $guest['cart_id']]);
        db_run('DELETE FROM shopping_carts WHERE cart_id = ?', 'i', [$guest['cart_id']]);
    }
}
