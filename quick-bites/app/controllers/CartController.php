<?php
declare(strict_types=1);

class CartController
{
    public function index(): void
    {
        require_login_to_order('/cart');
        $items = Cart::items();
        view('cart', ['title' => 'Your cart', 'items' => $items, 'total' => Cart::total($items)]);
    }

    public function add(): void
    {
        require_login_to_order();
        csrf_verify();

        $id  = (int) ($_POST['product_id'] ?? 0);
        $qty = (int) ($_POST['quantity'] ?? 1);
        $product = $id > 0 ? Product::findById($id) : null;

        if (!$product || !(int) $product['is_available']) {
            flash('error', 'Sorry, that item is not available.');
            redirect('/menu');
        }

        $heat = null;
        if ((int) $product['has_heat']) {
            $h    = $_POST['heat'] ?? 'medium';
            $heat = is_string($h) && isset(Product::HEAT_LEVELS[$h]) ? $h : 'medium';
        }

        Cart::addProduct($id, $qty, $heat);
        flash('success', $product['name'] . ' added to your cart.');
        redirect('/menu');
    }

    public function addCombo(): void
    {
        require_login_to_order();
        csrf_verify();

        $combo = Combo::find((int) ($_POST['combo_id'] ?? 0));
        if (!$combo || !$combo['open']) {
            flash('error', 'That combo is not available right now.');
            redirect('/menu');
        }

        Cart::addCombo((int) $combo['id'], 1);
        flash('success', $combo['name'] . ' added to your cart.');
        redirect('/menu');
    }

    public function update(): void
    {
        require_login_to_order();
        csrf_verify();
        $key = $_POST['line_key'] ?? '';
        if (is_string($key)) {
            Cart::set($key, (int) ($_POST['quantity'] ?? 0));
        }
        redirect('/cart');
    }

    public function remove(): void
    {
        require_login_to_order();
        csrf_verify();
        $key = $_POST['line_key'] ?? '';
        if (is_string($key)) {
            Cart::remove($key);
        }
        flash('success', 'Item removed from your cart.');
        redirect('/cart');
    }
}