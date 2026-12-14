<?php
class HomeController
{
    private const FEATURED_PETS = [2, 3, 4, 9];
    private const POPULAR_PRODUCTS = [11, 14, 17, 18];
    public function index(): void
    {
        render('views/home/index', [
            'activeNav' => 'home',
            'slides' => Banner::slides(),
            'sponsors' => Banner::activeSponsors(),
            'featuredPets' => StoreItem::byIds(self::FEATURED_PETS),
            'popularProducts' => StoreItem::byIds(self::POPULAR_PRODUCTS),
            'bestDiscount' => Offer::bestDiscount(),
        ]);
    }
    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');
        render('views/home/search', [
            'pageTitle' => $query === '' ? 'All pets and products' : 'Search results for “' . $query . '”',
            'query' => $query,
            'items' => StoreItem::search($query),
        ]);
    }
    public function offers(): void
    {
        render('views/offers/index', [
            'pageTitle' => 'Special Offers',
            'activeNav' => 'offers',
            'items' => StoreItem::onOffer(),
        ]);
    }
}
