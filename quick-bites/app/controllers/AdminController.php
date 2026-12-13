<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * * - Assistance with structuring admin order listing, detail retrieval, and status update methods.
 * * - Suggestions for input validation, error handling, and view data preparation.
 *
 * Independently developed:
 * * - Enforcing administrator role access and fulfilment status rules for pickup and delivery orders.
 * * - Defining order review workflows and how order details are presented to administrators.
 * * - Reviewing, integrating, and testing admin order management functionality.
 */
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
