
<?php
/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with structuring the event catering request form.
 * - Suggestions for presenting event types and booking information.
 * - Assistance with organising menu and serving selections.
 * - Suggestions for displaying quotation and pricing information.
 *
 * Independently developed:
 * - Defining the event catering booking requirements.
 * - Determining the information customers provide about their events.
 * - Establishing the menu selection and guest information requirements.
 * - Deciding how customers review their catering requests.
 * - Integrating the page with the event booking process.
 */
?>

<h1>Event bookings</h1>
<p class="muted-text">Weddings, funerals, school events, corporate functions and parties.
Build your package, see your estimate instantly, then request your date.</p>

<?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>

<form method="POST" action="<?= url('/events') ?>" id="event-form" class="event-layout"
    -service-fee="<?= e(number_format(EventBooking::SERVICE_FEE, 2, '.', '')) ?>"
    data-deposit-rate="<?= EventBooking::DEPOSIT_RATE ?>"
    data-tiers="<?= e(json_encode(EventBooking::TIERS)) ?>">
<?= csrf_field() ?>
<input type="hidden" name="package" id="package" value="<?= e($form['package'] ?? 'custom') ?>">

<div class="event-main">
    <section class="panel">
    <h2>1. Your event</h2>
    <div class="two-col">
        <label>Event type
        <select name="event_type" class="select-full">
            <?php foreach (EventBooking::TYPES as $k => $label): ?>
            <option value="<?= e($k) ?>"<?= ($form['event_type'] ?? '') === $k ? ' selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        </label>
        <label>Number of guests
        <input type="number" name="guests" id="guests" min="<?= EventBooking::MIN_GUESTS ?>"
                max="<?= EventBooking::MAX_GUESTS ?>" value="<?= (int) ($form['guests'] ?? 50) ?>" required>
        </label>
        <label>Date
        <input type="date" name="date" min="<?= e($minDate) ?>" max="<?= e($maxDate) ?>"
                value="<?= e($form['date'] ?? '') ?>" required>
        </label>
        <label>Food ready by
        <input type="time" name="time" value="<?= e($form['time'] ?? '') ?>" required>
        </label>
    </div>
    <label>Venue
        <input type="text" name="venue" maxlength="255" value="<?= e($form['venue'] ?? '') ?>"
            placeholder="Venue name, area, landmark" required>
    </label>
    </section>

    <section class="panel">
    <h2>2. Build your package</h2>
    <div class="preset-row">
        <button type="button" class="btn btn-small btn-light" data-preset="standard"
                data-items="<?= e(json_encode($presets['standard'] ?? [])) ?>">Standard</button>
        <button type="button" class="btn btn-small btn-light" data-preset="premium"
                data-items="<?= e(json_encode($presets['premium'] ?? [])) ?>">Premium</button>
        <span class="muted-text">or choose your own below</span>
    </div>

    <?php foreach ($products as $p): $cur = (int) ($form['servings'][$p['id']] ?? 0); ?>
        <div class="item-row">
        <span><strong><?= e($p['name']) ?></strong><small>GH₵ <?= number_format((float) $p['price'], 2) ?> per serving</small></span>
        <select name="servings[<?= (int) $p['id'] ?>]" class="serv" data-id="<?= (int) $p['id'] ?>"
                data-price="<?= e(number_format((float) $p['price'], 2, '.', '')) ?>" aria-label="Servings per guest of <?= e($p['name']) ?>">
            <?php for ($n = 0; $n <= EventBooking::MAX_SERVINGS; $n++): ?>
            <option value="<?= $n ?>"<?= $cur === $n ? ' selected' : '' ?>><?= $n === 0 ? 'None' : $n . ' per guest' ?></option>
            <?php endfor; ?>
        </select>
        </div>
    <?php endforeach; ?>

    <label class="check">
        <input type="checkbox" name="service" id="service" value="1" <?= !empty($form['service']) ? 'checked' : '' ?>>
        Setup and serving staff (+ GH₵ <?= number_format(EventBooking::SERVICE_FEE, 2) ?>)
    </label>
    </section>

    <section class="panel">
    <h2>3. Contact</h2>
    <label>Phone number
        <input type="tel" name="phone" value="<?= e($form['phone'] ?? '') ?>" required>
    </label>
    <label>Notes <small>(optional)</small>
        <textarea name="notes" rows="3" maxlength="500" placeholder="Dietary needs, setup details, anything we should know"><?= e($form['notes'] ?? '') ?></textarea>
    </label>
    </section>
</div>

<aside class="quote">
    <h2>Your estimate</h2>
    <div class="summary-row"><span>Per guest</span><span>GH₵ <b id="q-perhead">0.00</b></span></div>
    <div class="summary-row"><span>Food (<span id="q-guests">0</span> guests)</span><span>GH₵ <b id="q-food">0.00</b></span></div>
    <div class="summary-row muted"><span>Group discount <span id="q-pct"></span></span><span>− GH₵ <b id="q-discount">0.00</b></span></div>
    <div class="summary-row muted"><span>Service staff</span><span>GH₵ <b id="q-service">0.00</b></span></div>
    <div class="cart-total"><span>Estimated total</span><strong>GH₵ <span id="q-total">0.00</span></strong></div>
    <div class="summary-row"><span>Deposit to secure the date (<?= (int) (EventBooking::DEPOSIT_RATE * 100) ?>%)</span><span>GH₵ <b id="q-deposit">0.00</b></span></div>
    <p class="muted-text">Discounts: <?php foreach (EventBooking::TIERS as [$min, $rate]): ?><?= $min ?>+ guests save <?= (int) ($rate * 100) ?>%. <?php endforeach; ?>
    This is an estimate. We confirm availability and the final price with you.</p>

    <?php if (current_user()): ?>
    <button type="submit" class="btn btn-block">Request this booking</button>
    <?php else: ?>
    <a href="<?= url('/login') ?>" class="btn btn-block center">Log in to request a booking</a>
    <?php endif; ?>
</aside>
</form>

<script src="<?= url('/js/events.js') ?>" defer></script>
