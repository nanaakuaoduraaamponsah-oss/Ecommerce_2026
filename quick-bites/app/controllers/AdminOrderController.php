<?php
declare(strict_types=1);

class AdminOrderController
{
    private const FILTERS = [
        'active' => 'Active', 'completed' => 'Completed',
        'cancelled' => 'Cancelled', 'all' => 'All',
    ];

    public function index(): void
    {
        require_admin();
        $filter = $_GET['filter'] ?? 'active';
        if (!is_string($filter) || !isset(self::FILTERS[$filter])) {
            $filter = 'active';
        }

        view('admin/orders', [
            'title'   => 'Manage orders',
            'orders'  => Order::allForAdmin($filter),
            'filters' => self::FILTERS,
            'filter'  => $filter,
            'refresh' => $filter === 'active' ? 60 : 0,  // new orders appear on their own
        ]);
    }

    public function show(): void
    {
        require_admin();
        $order = Order::findById((int) ($_GET['id'] ?? 0));
        if (!$order) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }

        $steps = Order::steps($order['type']);
        $idx   = array_search($order['status'], $steps, true);
        $next  = ($idx !== false && isset($steps[$idx + 1])) ? $steps[$idx + 1] : null;

        view('admin/order', [
            'title'   => 'Order #' . $order['id'],
            'order'   => $order,
            'items'   => Order::items((int) $order['id']),
            'next'    => $next,
            'allowed' => array_merge($steps, ['cancelled']),
        ]);
    }

    public function updateStatus(): void
    {
        require_admin();
        csrf_verify();

        $id     = (int) ($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $order  = Order::findById($id);

        if (!$order) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }

        // Only statuses that make sense for this order type (pickup has no "on the way")
        $allowed = array_merge(Order::steps($order['type']), ['cancelled']);
        if (!is_string($status) || !in_array($status, $allowed, true)) {
            flash('error', 'That status is not valid for this order.');
            redirect('/admin/order?id=' . $id);
        }

        Order::updateStatus($id, $status);

        // this is where SMS / WhatsApp notifications will be sent.

        flash('success', 'Order #' . $id . ' is now: ' . Order::LABELS[$status] . '.');
        redirect('/admin/order?id=' . $id);
    }
}