<?php
class StoreItem
{
    protected const SELECT = "SELECT si.item_id, si.item_kind, si.type_id, si.name, si.price, si.description, si.image_path, si.is_available,
        COALESCE(c.category_name, pt.type_name) AS group_name, pt.type_name, p.breed, p.age_months, p.gender,
        pr.category_id, pr.stock_quantity, pr.weight, pr.brand,
        o.offer_price, o.discount_percent, o.offer_end, COALESCE(o.offer_price, si.price) AS current_price
        FROM store_items si
        LEFT JOIN pets p ON p.item_id = si.item_id
        LEFT JOIN products pr ON pr.item_id = si.item_id
        LEFT JOIN pet_types pt ON pt.type_id = si.type_id
        LEFT JOIN categories c ON c.category_id = pr.category_id
        LEFT JOIN (SELECT item_id, MIN(offer_price) AS offer_price, MAX(discount_percent) AS discount_percent, MIN(end_date) AS offer_end
            FROM v_active_offers GROUP BY item_id) o ON o.item_id = si.item_id";
    public static function find(int $id): ?array
    {
        return db_one(self::SELECT . ' WHERE si.item_id = ?', 'i', [$id]);
    }
    public static function search(string $query): array
    {
        $like = '%' . $query . '%';
        return db_all(self::SELECT . " WHERE si.name LIKE ? OR p.breed LIKE ? OR pt.type_name LIKE ? OR c.category_name LIKE ?
            ORDER BY si.item_kind, si.item_id", 'ssss', [$like, $like, $like, $like]);
    }
    public static function byIds(array $ids): array
    {
        if (!$ids) {
            return [];
        }
        $marks = implode(',', array_fill(0, count($ids), '?'));
        return db_all(self::SELECT . " WHERE si.item_id IN ($marks) ORDER BY FIELD(si.item_id, $marks)", str_repeat('i', count($ids) * 2), [...$ids, ...$ids]);
    }
    public static function onOffer(): array
    {
        return db_all(self::SELECT . ' WHERE o.offer_price IS NOT NULL ORDER BY o.offer_end, si.item_id');
    }
    public static function related(array $item, int $limit = 3): array
    {
        return db_all(self::SELECT . ' WHERE si.item_kind = ? AND si.item_id <> ?
            ORDER BY (COALESCE(c.category_name, pt.type_name) = ?) DESC, si.item_id LIMIT ?', 'sisi',
            [$item['item_kind'], $item['item_id'], $item['group_name'], $limit]);
    }
    public static function isAvailable(array $item): bool
    {
        return (bool) $item['is_available'] && ($item['item_kind'] === 'pet' || (int) $item['stock_quantity'] > 0);
    }
    protected static function filtered(string $kind, string $groupColumn, array $groups, ?int $max, string $query): array
    {
        $sql = self::SELECT . ' WHERE si.item_kind = ?';
        $types = 's';
        $params = [$kind];
        if ($groups) {
            $sql .= " AND $groupColumn IN (" . implode(',', array_fill(0, count($groups), '?')) . ')';
            $types .= str_repeat('s', count($groups));
            array_push($params, ...$groups);
        }
        if ($max !== null) {
            $sql .= ' AND COALESCE(o.offer_price, si.price) <= ?';
            $types .= 'i';
            $params[] = $max;
        }
        if ($query !== '') {
            $sql .= ' AND (si.name LIKE ? OR p.breed LIKE ? OR pt.type_name LIKE ? OR c.category_name LIKE ?)';
            $types .= 'ssss';
            array_push($params, ...array_fill(0, 4, '%' . $query . '%'));
        }
        return db_all($sql . ' ORDER BY si.item_id', $types, $params);
    }
}
