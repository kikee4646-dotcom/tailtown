<?php
class Banner
{
    public static function slides(): array
    {
        return db_all('SELECT * FROM v_home_slides_today WHERE is_sponsored = 0 ORDER BY display_order');
    }
    public static function activeSponsors(): array
    {
        return db_all('SELECT * FROM v_home_slides_today WHERE is_sponsored = 1 ORDER BY display_order');
    }
    public static function all(): array
    {
        return db_all("SELECT * FROM v_sponsored_banners ORDER BY status = 'Active' DESC, end_date DESC");
    }
}
