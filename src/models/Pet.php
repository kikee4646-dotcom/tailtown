<?php
require_once __DIR__ . '/StoreItem.php';
class Pet extends StoreItem
{
    public const PRICE_LIMIT = 2000000;
    public const PRICE_STEP = 50000;
    public static function all(array $types = [], ?int $max = null, string $query = ''): array
    {
        return self::filtered('pet', 'pt.type_name', $types, $max, $query);
    }
    public static function types(): array
    {
        return db_all("SELECT pt.type_id, pt.type_name AS name, COUNT(si.item_id) AS total
            FROM pet_types pt LEFT JOIN store_items si ON si.type_id = pt.type_id AND si.item_kind = 'pet'
            GROUP BY pt.type_id ORDER BY pt.type_id");
    }
    public static function count(): int
    {
        return (int) db_one('SELECT COUNT(*) AS n FROM pets')['n'];
    }
    public static function create(array $data): int
    {
        $db = db();
        $db->begin_transaction();
        try {
            $id = db_run("INSERT INTO store_items (item_kind, type_id, name, price, description, image_path, is_available) VALUES ('pet', ?, ?, ?, ?, ?, ?)",
                'isdssi', [$data['type_id'], $data['name'], $data['price'], $data['description'], $data['image_path'], $data['is_available']]);
            db_run('INSERT INTO pets (item_id, breed, age_months, gender) VALUES (?, ?, ?, ?)',
                'isis', [$id, $data['breed'], $data['age_months'], $data['gender']]);
            $db->commit();
            return $id;
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }
    public static function update(int $id, array $data): void
    {
        $db = db();
        $db->begin_transaction();
        try {
            db_run('UPDATE store_items SET type_id = ?, name = ?, price = ?, description = ?, image_path = ?, is_available = ? WHERE item_id = ?',
                'isdssii', [$data['type_id'], $data['name'], $data['price'], $data['description'], $data['image_path'], $data['is_available'], $id]);
            db_run('UPDATE pets SET breed = ?, age_months = ?, gender = ? WHERE item_id = ?',
                'sisi', [$data['breed'], $data['age_months'], $data['gender'], $id]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollback();
            throw $e;
        }
    }
    public static function delete(int $id): void
    {
        db_run("DELETE FROM store_items WHERE item_id = ? AND item_kind = 'pet'", 'i', [$id]);
    }
}
