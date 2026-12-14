<?php
require_once __DIR__ . '/StoreItem.php';
class Product extends StoreItem
{
    public const PRICE_LIMIT = 150000;
    public const PRICE_STEP = 5000;
    public static function all(array $categories = [], ?int $max = null, string $query = ''): array
    {
        return self::filtered('product', 'c.category_name', $categories, $max, $query);
    }
    public static function categories(): array
    {
        return db_all('SELECT c.category_id, c.category_name AS name, COUNT(pr.item_id) AS total
            FROM categories c LEFT JOIN products pr ON pr.category_id = c.category_id
            GROUP BY c.category_id ORDER BY c.category_id');
    }
    public static function count(): int
    {
        return (int) db_one('SELECT COUNT(*) AS n FROM products')['n'];
    }
}
