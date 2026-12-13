<?php
declare(strict_types=1);

class AdminProductController
{
    public function index(): void
    {
        require_admin();
        view('admin/products', ['title' => 'Manage menu', 'products' => Product::allForAdmin()]);
    }

    public function showCreate(): void
    {
        require_admin();
        $this->form(null, null, ['is_available' => 1]);
    }

    public function store(): void
    {
        require_admin();
        csrf_verify();

        [$data, $error] = $this->collect();
        $image = null;

        if ($error === null) {
            try {
                $image = save_product_image($_FILES['image'] ?? null);
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }
        if ($error !== null) {
            $this->form(null, $error, $data, 400);
            return;
        }

        $data['image'] = $image;
        Product::create($data);
        flash('success', $data['name'] . ' added to the menu.');
        redirect('/admin/products');
    }

    public function showEdit(): void
    {
        require_admin();
        $product = Product::findById((int) ($_GET['id'] ?? 0));
        if (!$product) {
            $this->notFound();
        }
        $this->form($product, null, $product);
    }

    public function update(): void
    {
        require_admin();
        csrf_verify();

        $product = Product::findById((int) ($_POST['product_id'] ?? 0));
        if (!$product) {
            $this->notFound();
        }

        [$data, $error] = $this->collect();
        $newImage = null;

        if ($error === null) {
            try {
                $newImage = save_product_image($_FILES['image'] ?? null);
            } catch (RuntimeException $e) {
                $error = $e->getMessage();
            }
        }
        if ($error !== null) {
            $this->form($product, $error, $data, 400);
            return;
        }

        $data['image'] = $product['image'];
        if ($newImage !== null) {
            delete_product_image($product['image']);
            $data['image'] = $newImage;
        } elseif (!empty($_POST['remove_image'])) {
            delete_product_image($product['image']);
            $data['image'] = null;
        }

        Product::update((int) $product['id'], $data);
        flash('success', $data['name'] . ' updated.');
        redirect('/admin/products');
    }

    public function toggle(): void
    {
        require_admin();
        csrf_verify();
        Product::toggleAvailable((int) ($_POST['product_id'] ?? 0));
        redirect('/admin/products');
    }

    public function destroy(): void
    {
        require_admin();
        csrf_verify();

        $product = Product::findById((int) ($_POST['product_id'] ?? 0));
        if (!$product) {
            $this->notFound();
        }
        if (empty($_POST['confirm'])) {
            flash('error', 'Please tick the box to confirm deletion.');
            redirect('/admin/products/edit?id=' . (int) $product['id']);
        }

        try {
            Product::delete((int) $product['id']);
        } catch (PDOException $e) {
            // Foreign key: this item exists in past orders or in a combo
            flash('error', 'This item appears in past orders or in a combo, so it cannot be deleted. Mark it unavailable instead.');
            redirect('/admin/products');
        }

        delete_product_image($product['image']);
        flash('success', $product['name'] . ' deleted.');
        redirect('/admin/products');
    }

    // ---------- helpers ----------

    private function collect(): array
    {
        $price = $_POST['price'] ?? '';
        $data = [
            'name'         => trim($_POST['name'] ?? ''),
            'description'  => trim($_POST['description'] ?? ''),
            'price'        => is_numeric($price) ? round((float) $price, 2) : 0.0,
            'category'     => trim($_POST['category'] ?? ''),
            'is_available' => isset($_POST['is_available']) ? 1 : 0,
            'has_heat'     => isset($_POST['has_heat']) ? 1 : 0,
        ];

        $error = null;
        if ($data['name'] === '' || mb_strlen($data['name']) > 120) {
            $error = 'Please enter a name (up to 120 characters).';
        } elseif ($data['price'] <= 0 || $data['price'] > 10000) {
            $error = 'Please enter a valid price.';
        } elseif ($data['category'] === '' || mb_strlen($data['category']) > 50) {
            $error = 'Please enter a category (up to 50 characters).';
        } elseif (mb_strlen($data['description']) > 1000) {
            $error = 'Description must be 1000 characters or fewer.';
        }
        return [$data, $error];
    }

    private function form(?array $product, ?string $error, array $values, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        view('admin/product_form', [
            'title'      => $product ? 'Edit item' : 'Add item',
            'product'    => $product,
            'error'      => $error,
            'values'     => $values,
            'categories' => Product::allCategories(),
        ]);
    }

    private function notFound(): never
    {
        http_response_code(404);
        view('not_found', ['title' => 'Not found']);
        exit;
    }
}