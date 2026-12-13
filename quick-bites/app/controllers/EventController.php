<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * * - Assistance with structuring event booking controller methods and handling request inputs.
 * * - Suggestions for date-availability checks, quote/deposit calculations, and validation errors.
 * * - Assistance with passing booking details and history data to the event views.
 *
 * Independently developed:
 * * - Defining catering request workflows across event types and standard, premium, and custom packages.
 * * - Determining event details, guest counts, menu servings, and discount/deposit rules.
 * * - Reviewing, integrating, and testing event booking functionality.
 */
<?php
declare(strict_types=1);

class EventController
{
    public function form(): void
    {
        $this->render(null, ['guests' => 50, 'event_type' => 'wedding', 'package' => 'custom',
                            'service' => 1, 'servings' => []]);
    }

    public function store(): void
    {
        require_login();
        csrf_verify();

        $products = $this->products();

        $servings = [];
        if (is_array($_POST['servings'] ?? null)) {
            foreach ($_POST['servings'] as $id => $n) {
                $id = (int) $id;
                $n  = (int) $n;
                if (isset($products[$id]) && $n > 0) {
                    $servings[$id] = min($n, EventBooking::MAX_SERVINGS);
                }
            }
        }

        $pkg  = $_POST['package'] ?? 'custom';
        $form = [
            'event_type' => (string) ($_POST['event_type'] ?? ''),
            'date'       => trim((string) ($_POST['date'] ?? '')),
            'time'       => trim((string) ($_POST['time'] ?? '')),
            'venue'      => trim((string) ($_POST['venue'] ?? '')),
            'guests'     => (int) ($_POST['guests'] ?? 0),
            'package'    => in_array($pkg, ['standard', 'premium'], true) ? $pkg : 'custom',
            'phone'      => trim((string) ($_POST['phone'] ?? '')),
            'notes'      => trim((string) ($_POST['notes'] ?? '')),
            'service'    => !empty($_POST['service']) ? 1 : 0,
            'servings'   => $servings,
        ];

        $error = $this->validate($form);
        if ($error !== null) {
            $this->render($error, $form, 400);
            return;
        }

        $quote = EventBooking::quote($products, $servings, $form['guests'], (bool) $form['service']);

        try {
            $id = EventBooking::create((int) current_user()['id'], [
                'event_type' => $form['event_type'], 'date' => $form['date'],
                'time' => $form['time'] . ':00', 'venue' => $form['venue'], 'guests' => $form['guests'],
                'package' => $form['package'], 'phone' => $form['phone'], 'notes' => $form['notes'],
            ], $quote);
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $this->render('Something went wrong. Please try again.', $form, 500);
            return;
        }

        flash('success', 'Booking request sent! We will contact you to confirm.');
        redirect('/booking?id=' . $id);
    }

    public function show(): void
    {
        require_login();
        $b = EventBooking::findForUser((int) ($_GET['id'] ?? 0), (int) current_user()['id']);
        if (!$b) {
            http_response_code(404);
            view('not_found', ['title' => 'Not found']);
            return;
        }
        view('booking', ['title' => 'Booking #' . $b['id'], 'b' => $b, 'items' => EventBooking::items((int) $b['id'])]);
    }

    public function history(): void
    {
        require_login();
        view('bookings', [
            'title'    => 'My bookings',
            'bookings' => EventBooking::forUser((int) current_user()['id']),
        ]);
    }

    // ---------- helpers ----------

    private function products(): array
    {
        $out = [];
        foreach (Product::allAvailable() as $p) {
            $out[(int) $p['id']] = $p;
        }
        return $out;
    }

    private function validate(array $f): ?string
    {
        if (!isset(EventBooking::TYPES[$f['event_type']])) {
            return 'Please choose an event type.';
        }

        $dt = DateTime::createFromFormat('!Y-m-d', $f['date']);
        $min = new DateTime('today +' . EventBooking::MIN_DAYS_AHEAD . ' days');
        $max = new DateTime('today +365 days');
        if (!$dt || $dt->format('Y-m-d') !== $f['date'] || $dt < $min || $dt > $max) {
            return 'Please pick an event date at least ' . EventBooking::MIN_DAYS_AHEAD
                . ' days from today (and within a year).';
        }
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $f['time'])) {
            return 'Please enter the time the food should be ready.';
        }
        if (mb_strlen($f['venue']) < 3 || mb_strlen($f['venue']) > 255) {
            return 'Please enter the venue (3 to 255 characters).';
        }
        if ($f['guests'] < EventBooking::MIN_GUESTS || $f['guests'] > EventBooking::MAX_GUESTS) {
            return 'Guest count must be between ' . EventBooking::MIN_GUESTS . ' and ' . EventBooking::MAX_GUESTS . '.';
        }
        if (!preg_match('/^[0-9+\s-]{9,15}$/', $f['phone'])) {
            return 'Please enter a valid phone number.';
        }
        if (mb_strlen($f['notes']) > 500) {
            return 'Notes must be 500 characters or fewer.';
        }
        if (!$f['servings']) {
            return 'Please choose at least one menu item for your package.';
        }
        if (EventBooking::dateIsFull($f['date'])) {
            return 'Sorry, we are fully booked on that date. Please choose another.';
        }
        return null;
    }

    private function render(?string $error, array $form, int $status = 200): void
    {
        if ($status !== 200) {
            http_response_code($status);
        }
        if (!isset($form['phone']) && current_user()) {
            $u = User::findById((int) current_user()['id']);
            $form['phone'] = $u['phone'] ?? '';
        }
        $products = $this->products();

        view('events', [
            'title'    => 'Event bookings',
            'products' => $products,
            'presets'  => EventBooking::presets($products),
            'form'     => $form,
            'error'    => $error,
            'minDate'  => date('Y-m-d', strtotime('+' . EventBooking::MIN_DAYS_AHEAD . ' days')),
            'maxDate'  => date('Y-m-d', strtotime('+365 days')),
        ]);
    }
}
