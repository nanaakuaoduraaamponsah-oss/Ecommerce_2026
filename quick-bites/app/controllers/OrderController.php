<?php

/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with structuring controller methods and handling
 *   request data.
 * - Suggestions for input validation and error handling.
 * - Assistance with coordinating database operations and
 *   preparing data for the relevant views.
 *
 * Independently developed:
 * - Defining the order processing requirements and workflow.
 * - Determining the information required during checkout.
 * - Deciding how pickup and delivery orders should be handled.
 * - Reviewing, integrating and testing the controller functionality.
 */

declare(strict_types=1);

class OrderController
{
    public function checkout(): void
    {
        require_login();
        $items = Cart::items();
        if (!$items) {
            flash('error', 'Your cart is empty.');
            redirect('/cart');
        }

        $user = User::findById((int) current_user()['id']);
        $this->renderCheckout(
            $items,
            Paystack::enabled() ? null : 'Online payment is temporarily unavailable, so we cannot take orders right now. Please try again shortly.',
            ['phone' => $user['phone'] ?? '', 'type' => 'pickup']
        );
    }

    public function place(): void
    {
        require_login();
        csrf_verify();

        $items = Cart::items();
        if (!$items) {
            flash('error', 'Your cart is empty.');
            redirect('/cart');
        }

        $uid     = (int) current_user()['id'];
        $type    = $_POST['order_type'] ?? 'pickup';
        $phone   = trim($_POST['phone'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $notes   = trim($_POST['notes'] ?? '');
        $form = ['type' => $type, 'phone' => $phone, 'address' => $address, 'notes' => $notes];

        $error = null;
        if (!Paystack::enabled()) {
            // Every order is paid through Paystack, so do not create an order we cannot collect for.
            http_response_code(503);
            $this->renderCheckout($items, 'Online payment is temporarily unavailable, so we cannot take orders right now. Please try again shortly.', $form);
            return;
        }
        if (!in_array($type, ['pickup', 'delivery'], true)) {
            $error = 'Please choose pickup or delivery.';
        } elseif (!preg_match('/^[0-9+\s-]{9,15}$/', $phone)) {
            $error = 'Please enter a valid phone number so we can reach you.';
        } elseif ($type === 'delivery' && mb_strlen($address) < 5) {
            $error = 'Please enter your delivery address.';
        } elseif (mb_strlen($address) > 255 || mb_strlen($notes) > 255) {
            $error = 'Address and notes must be 255 characters or fewer.';
        }

        if ($error !== null) {
            http_response_code(400);
            $this->renderCheckout($items, $error, $form);
            return;
        }

        try {
            $orderId = Order::create(
                $uid, $type, $phone,
                $type === 'delivery' ? $address : null,
                $notes !== '' ? $notes : null,
                $items, 'online'
            );
        } catch (Throwable $e) {
            error_log($e->getMessage());
            http_response_code(500);
            $this->renderCheckout($items, 'Something went wrong placing your order. Please try again.', $form);
            return;
        }

        Cart::clear();

        // Straight to Paystack. If that fails, the customer lands on the order page with a "Pay now" button.
        $order = Order::findForUser($orderId, $uid);
        (new PaymentController())->beginPayment('order', $orderId, (float) $order['total'], '/order?id=' . $orderId);
    }

    public function show(): void
    {
        require_login();
        $order = Order::findForUser((int) ($_GET['id'] ?? 0), (int) current_user()['id']);

        if (!$order) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }

        $active = !in_array($order['status'], ['completed', 'cancelled'], true);

        view('order', [
            'title'   => 'Order #' . $order['id'],
            'order'   => $order,
            'items'   => Order::items((int) $order['id']),
            'steps'   => Order::steps($order['type']),
            'refresh' => $active ? 30 : 0,
        ]);
    }

    public function history(): void
    {
        require_login();
        view('orders', [
            'title'  => 'My orders',
            'orders' => Order::forUser((int) current_user()['id']),
        ]);
    }

    private function renderCheckout(array $items, ?string $error, array $form): void
    {
        view('checkout', [
            'title'    => 'Checkout',
            'items'    => $items,
            'subtotal' => Cart::total($items),
            'fee'      => Order::DELIVERY_FEE,
            'error'    => $error,
            'form'     => $form,
            'payReady' => Paystack::enabled(),
        ]);
    }
}
