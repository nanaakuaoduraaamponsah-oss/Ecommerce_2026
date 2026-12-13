<?php
declare(strict_types=1);

class AdminController
{
    public function dashboard(): void
    {
        require_admin();
        $stats = Order::stats();
        $stats['products'] = Product::countAll();

        view('admin/dashboard', [
            'title'  => 'Admin',
            'stats'  => $stats,
            'orders' => array_slice(Order::allForAdmin('active'), 0, 8),
        ]);
    }
}