<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * * - Assistance with structuring admin booking management methods and status update handlers.
 * * - Suggestions for validation checks and preparing booking records for admin views.
 *
 * Independently developed:
 * * - Enforcing administrator role access and booking review/confirmation rules.
 * * - Defining how booking statuses and deposit controls are managed.
 * * - Reviewing, integrating, and testing admin event booking workflows.
 */
<?php
declare(strict_types=1);

class AdminBookingController
{
    private const FILTERS = [
        'pending' => 'Pending', 'confirmed' => 'Confirmed',
        'completed' => 'Completed', 'cancelled' => 'Cancelled', 'all' => 'All',
    ];

    public function index(): void
    {
        require_admin();
        $filter = $_GET['filter'] ?? 'pending';
        if (!is_string($filter) || !isset(self::FILTERS[$filter])) {
            $filter = 'pending';
        }
        view('admin/bookings', [
            'title'    => 'Event bookings',
            'bookings' => EventBooking::allForAdmin($filter),
            'filters'  => self::FILTERS,
            'filter'   => $filter,
        ]);
    }

    public function show(): void
    {
        require_admin();
        $b = EventBooking::findById((int) ($_GET['id'] ?? 0));
        if (!$b) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }
        view('admin/booking', ['title' => 'Booking #' . $b['id'], 'b' => $b, 'items' => EventBooking::items((int) $b['id'])]);
    }

    public function updateStatus(): void
    {
        require_admin();
        csrf_verify();

        $id     = (int) ($_POST['booking_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $b      = EventBooking::findById($id);

        if (!$b) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }
        if (!is_string($status) || !isset(EventBooking::STATUS[$status])) {
            flash('error', 'Invalid status.');
            redirect('/admin/booking?id=' . $id);
        }
        if ($status === 'confirmed' && EventBooking::dateIsFull($b['event_date'], $id)) {
            flash('error', 'That date already has ' . EventBooking::MAX_PER_DAY . ' confirmed events.');
            redirect('/admin/booking?id=' . $id);
        }

        EventBooking::updateStatus($id, $status);
        // Later: send SMS / WhatsApp confirmation here
        flash('success', 'Booking #' . $id . ' is now: ' . EventBooking::STATUS[$status] . '.');
        redirect('/admin/booking?id=' . $id);
    }

    /** Manual until Paystack (Day 9) marks deposits automatically. */
    public function toggleDeposit(): void
    {
        require_admin();
        csrf_verify();

        $id = (int) ($_POST['booking_id'] ?? 0);
        $b  = EventBooking::findById($id);
        if ($b) {
            EventBooking::setDepositPaid($id, !(int) $b['deposit_paid']);
            flash('success', 'Deposit status updated.');
        }
        redirect('/admin/booking?id=' . $id);
    }
}
