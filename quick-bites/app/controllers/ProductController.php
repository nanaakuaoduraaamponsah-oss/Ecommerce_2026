<?php
declare(strict_types=1);

class ProductController
{
        public function index(): void
    {
        $categories = Product::categories();
        $selected = $_GET['category'] ?? '';
        if (!is_string($selected) || !in_array($selected, $categories, true)) {
            $selected = '';
        }

        view('menu', [
            'title'      => 'Menu',
            'products'   => Product::allAvailable($selected ?: null),
            'categories' => $categories,
            'selected'   => $selected,
            'combos'     => $selected === '' ? Combo::active() : [],
        ]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $id > 0 ? Product::findById($id) : null;

        if (!$product || !(int) $product['is_available']) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }

        view('product', ['title' => $product['name'], 'product' => $product]);
    }
}