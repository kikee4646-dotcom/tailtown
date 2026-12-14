<?php
class CartController
{
    public function index(): void
    {
        $lines = Cart::lines();
        render('views/cart/index', [
            'pageTitle' => 'Shopping Cart',
            'lines' => $lines,
            'total' => array_sum(array_column($lines, 'subtotal')),
        ]);
    }
    public function add(): void
    {
        if (!is_post()) {
            redirect('cart');
        }
        verify_csrf();
        $item = StoreItem::find((int) ($_POST['item_id'] ?? 0));
        if (!$item) {
            $this->reply(false, 'This item could not be found');
        }
        if (!StoreItem::isAvailable($item)) {
            $this->reply(false, $item['item_kind'] === 'pet' ? 'Pet not available' : 'Out of stock');
        }
        Cart::add($item, (int) ($_POST['quantity'] ?? 1));
        $this->reply(true, 'Added to cart');
    }
    public function update(): void
    {
        if (is_post()) {
            verify_csrf();
            Cart::setQuantity((int) ($_POST['cart_item_id'] ?? 0), (int) ($_POST['quantity'] ?? 1));
        }
        redirect('cart');
    }
    public function remove(): void
    {
        if (is_post()) {
            verify_csrf();
            Cart::remove((int) ($_POST['cart_item_id'] ?? 0));
            flash('info', 'Item removed from cart');
        }
        redirect('cart');
    }
    private function reply(bool $ok, string $message): never
    {
        if (wants_json()) {
            json_response(['ok' => $ok, 'message' => $message, 'count' => Cart::count()], $ok ? 200 : 422);
        }
        flash($ok ? 'success' : 'error', $message);
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('cart')));
        exit;
    }
}
