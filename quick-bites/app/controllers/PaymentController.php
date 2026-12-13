<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * * - Assistance with structuring Paystack transaction initialisation, callback, and webhook handlers.
 * * - Suggestions for signature verification, status checks, and payment error handling.
 * * - Assistance with coordinating payment records and view responses.
 *
 * Independently developed:
 * * - Defining order payment and eligible confirmed event-booking deposit workflows.
 * * - Determining server-side verification requirements and payment state transitions.
 * * - Reviewing, integrating, and testing payment processing end to end.
 */
<?php
declare(strict_types=1);

class PaymentController
{
    /** "Pay now" button on an order. */
    public function payOrder(): void
    {
        require_login();
        csrf_verify();

        $order = Order::findForUser((int) ($_POST['order_id'] ?? 0), (int) current_user()['id']);
        if (!$order) {
            $this->notFound();
        }
        $back = '/order?id=' . (int) $order['id'];

        if ((int) $order['paid'] === 1) {
            flash('success', 'This order is already paid.');
            redirect($back);
        }
        if (in_array($order['status'], ['cancelled', 'completed'], true)) {
            flash('error', 'This order can no longer be paid online.');
            redirect($back);
        }
        $this->beginPayment('order', (int) $order['id'], (float) $order['total'], $back);
    }

    /** "Pay deposit" button on an event booking (after we confirm the date). */
    public function payBooking(): void
    {
        require_login();
        csrf_verify();

        $b = EventBooking::findForUser((int) ($_POST['booking_id'] ?? 0), (int) current_user()['id']);
        if (!$b) {
            $this->notFound();
        }
        $back = '/booking?id=' . (int) $b['id'];

        if ((int) $b['deposit_paid'] === 1) {
            flash('success', 'Your deposit is already paid.');
            redirect($back);
        }
        if ($b['status'] !== 'confirmed') {
            flash('error', 'You can pay the deposit once we have confirmed your date.');
            redirect($back);
        }
        $this->beginPayment('booking', (int) $b['id'], (float) $b['deposit'], $back);
    }

    /** Creates the payment record, then sends the customer to Paystack's secure page. */
    public function beginPayment(string $type, int $targetId, float $amount, string $backPath): never
    {
        if (!Paystack::enabled()) {
            flash('error', 'Online payment is not available right now. Please try again shortly.');
            redirect($backPath);
        }

        $uid  = (int) current_user()['id'];
        $user = User::findById($uid);

        try {
            $reference = Payment::start($uid, $type, $targetId, $amount);
            $data = Paystack::initialize(
                $user['email'], $amount, $reference, absolute_url('/pay/callback'),
                ['type' => $type, 'target_id' => $targetId]
            );
            $go = (string) ($data['authorization_url'] ?? '');
            if (!str_starts_with($go, 'https://')) {
                throw new RuntimeException('No payment link returned.');
            }
        } catch (Throwable $e) {
            error_log('Paystack start failed: ' . $e->getMessage());
            flash('error', 'We could not open the payment page. Your order is saved. Tap "Pay now" to try again.');
            redirect($backPath);
        }

        header('Location: ' . $go);
        exit;
    }

    /** Paystack sends the customer back here. We never trust the URL: we ask Paystack. */
    public function callback(): void
    {
        $ref = $_GET['reference'] ?? $_GET['trxref'] ?? '';
        if (!is_string($ref) || !preg_match('/^[A-Za-z0-9._=-]{6,64}$/', $ref) || !($p = Payment::find($ref))) {
            flash('error', 'We could not find that payment.');
            redirect('/');
        }

        try {
            $result = Payment::settle($ref);
        } catch (Throwable $e) {
            error_log('Paystack verify failed: ' . $e->getMessage());
            $result = 'pending';
        }

        $back = ($p['type'] === 'order' ? '/order?id=' : '/booking?id=') . (int) $p['target_id'];

        match ($result) {
            'success' => flash('success', 'Payment received. Thank you!'),
            'failed'  => flash('error', 'The payment did not go through. You can try again.'),
            default   => flash('error', 'We have not received your payment yet. If you approved it on your phone, refresh in a minute.'),
        };

        if (!current_user() || (int) current_user()['id'] !== (int) $p['user_id']) {
            remember_return($back);
            redirect('/login');
        }
        redirect($back);
    }

    /** Paystack calls this in the background. Backup for when the customer closes the page early. */
    public function webhook(): void
    {
        $raw = (string) file_get_contents('php://input');
        $sig = (string) ($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] ?? '');

        if (!Paystack::validSignature($raw, $sig)) {
            http_response_code(401);
            exit;
        }

        $event = json_decode($raw, true);
        $ref   = $event['data']['reference'] ?? '';
        if (($event['event'] ?? '') === 'charge.success' && is_string($ref) && preg_match('/^[A-Za-z0-9._=-]{6,64}$/', $ref)) {
            try {
                Payment::settle($ref);
            } catch (Throwable $e) {
                error_log('Webhook settle failed: ' . $e->getMessage());
                http_response_code(500);   // Paystack will retry
                exit;
            }
        }
        http_response_code(200);
        echo 'ok';
    }

    private function notFound(): never
    {
        http_response_code(404);
        view('not_found', ['title' => 'Not found']);
        exit;
    }
}
