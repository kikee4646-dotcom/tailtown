<?php
class ProductController
{
    public function index(): void
    {
        $categories = array_column(Product::categories(), null, 'name');
        $selected = array_values(array_intersect((array) ($_GET['category'] ?? []), array_keys($categories)));
        $max = isset($_GET['max']) ? max(0, min(Product::PRICE_LIMIT, (int) $_GET['max'])) : Product::PRICE_LIMIT;
        $query = trim($_GET['q'] ?? '');
        render('views/products/index', [
            'pageTitle' => 'Pet Products',
            'activeNav' => 'products',
            'listing' => [
                'page' => 'products',
                'title' => 'Pet Products',
                'sub' => 'Food, toys, cages, collars and accessories for every pet.',
                'noun' => 'products',
                'heading' => 'Category',
                'param' => 'category',
                'groups' => $categories,
                'selected' => $selected,
                'max' => $max,
                'limit' => Product::PRICE_LIMIT,
                'step' => Product::PRICE_STEP,
                'query' => $query,
                'placeholder' => 'Search products, e.g. food',
                'items' => Product::all($selected, $max < Product::PRICE_LIMIT ? $max : null, $query),
                'total' => Product::count(),
            ],
        ]);
    }
    public function show(): void
    {
        $item = StoreItem::find((int) ($_GET['id'] ?? 0));
        if (!$item) {
            http_response_code(404);
            render('views/home/not-found', ['pageTitle' => 'Item not found']);
            return;
        }
        render('views/items/show', [
            'pageTitle' => $item['name'],
            'activeNav' => $item['item_kind'] === 'pet' ? 'pets' : 'products',
            'item' => $item,
            'related' => StoreItem::related($item),
        ]);
    }
}
