<?php
class PetController
{
    public function index(): void
    {
        $types = array_column(Pet::types(), null, 'name');
        $selected = array_values(array_intersect((array) ($_GET['type'] ?? []), array_keys($types)));
        $max = isset($_GET['max']) ? max(0, min(Pet::PRICE_LIMIT, (int) $_GET['max'])) : Pet::PRICE_LIMIT;
        $query = trim($_GET['q'] ?? '');
        render('views/pets/index', [
            'pageTitle' => 'Pets for Sale',
            'activeNav' => 'pets',
            'listing' => [
                'page' => 'pets',
                'title' => 'Pets for Sale',
                'sub' => 'Meet our puppies, kittens, birds, fish and small animals.',
                'noun' => 'pets',
                'heading' => 'Pet type',
                'param' => 'type',
                'groups' => $types,
                'selected' => $selected,
                'max' => $max,
                'limit' => Pet::PRICE_LIMIT,
                'step' => Pet::PRICE_STEP,
                'query' => $query,
                'placeholder' => 'Search pets, e.g. puppy',
                'items' => Pet::all($selected, $max < Pet::PRICE_LIMIT ? $max : null, $query),
                'total' => Pet::count(),
            ],
        ]);
    }
}
