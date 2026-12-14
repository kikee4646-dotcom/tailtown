<?php
class Offer
{
    public static function all(): array
    {
        return db_all("SELECT o.offer_id, o.title, o.discount_percent, o.start_date, o.end_date, si.item_id, si.name, si.price,
            ROUND(si.price * (100 - o.discount_percent) / 100, 0) AS offer_price,
            CASE WHEN CURDATE() < o.start_date THEN 'Upcoming' WHEN CURDATE() > o.end_date THEN 'Ended' ELSE 'Active' END AS status
            FROM special_offers o JOIN store_items si ON si.item_id = o.item_id ORDER BY o.end_date DESC, o.offer_id");
    }
    public static function activeCount(): int
    {
        return (int) db_one('SELECT COUNT(*) AS n FROM v_active_offers')['n'];
    }
    public static function bestDiscount(): ?int
    {
        $row = db_one('SELECT MAX(discount_percent) AS best FROM v_active_offers');
        return $row['best'] === null ? null : (int) $row['best'];
    }
}
