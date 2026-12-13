/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with implementing event form interactions.
 * - Suggestions for dynamically calculating catering quotations.
 * - Assistance with updating menu selections and serving information.
 * - Suggestions for handling form validation and user feedback.
 *
 * Independently developed:
 * - Defining the event booking requirements.
 * - Determining the information used in catering calculations.
 * - Establishing the expected behaviour of the event booking form.
 * - Reviewing and testing the interactive functionality.
 */
(function () {
var form = document.getElementById('event-form');
if (!form) return;

var serviceFee = parseFloat(form.getAttribute('data-service-fee')) || 0;
var depositRate = parseFloat(form.getAttribute('data-deposit-rate')) || 0;
var tiers = JSON.parse(form.getAttribute('data-tiers') || '[]');

var selects = Array.prototype.slice.call(form.querySelectorAll('select.serv'));
var guestsEl = document.getElementById('guests');
var serviceEl = document.getElementById('service');
var pkgEl = document.getElementById('package');

function money(n) { return n.toFixed(2); }
function set(id, text) { document.getElementById(id).textContent = text; }

function update() {
    var guests = parseInt(guestsEl.value, 10) || 0;
    var perHead = 0;
    selects.forEach(function (s) {
      perHead += (parseFloat(s.getAttribute('data-price')) || 0) * (parseInt(s.value, 10) || 0);
    });

    var rate = 0;
    for (var i = 0; i < tiers.length; i++) {
    if (guests >= tiers[i][0]) { rate = tiers[i][1]; break; }
    }

    var food = perHead * guests;
    var discount = Math.round(food * rate * 100) / 100;
    var service = serviceEl.checked ? serviceFee : 0;
    var total = food - discount + service;

    set('q-perhead', money(perHead));
    set('q-guests', String(guests));
    set('q-food', money(food));
    set('q-pct', rate > 0 ? '(' + Math.round(rate * 100) + '%)' : '');
    set('q-discount', money(discount));
    set('q-service', money(service));
    set('q-total', money(total));
    set('q-deposit', money(total * depositRate));
}

  // Manual changes make it a custom package
selects.forEach(function (s) {
    s.addEventListener('change', function () { pkgEl.value = 'custom'; update(); });
});
guestsEl.addEventListener('input', update);
serviceEl.addEventListener('change', update);

  // Preset buttons (Standard / Premium)
form.querySelectorAll('[data-preset]').forEach(function (btn) {
    btn.addEventListener('click', function () {
    var items = JSON.parse(btn.getAttribute('data-items') || '{}');
    selects.forEach(function (s) { s.value = items[s.getAttribute('data-id')] || 0; });
    pkgEl.value = btn.getAttribute('data-preset');
    update();
    });
});

update();
})();
