/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with JavaScript syntax and event handling.
 * - Suggestions for updating checkout information dynamically.
 *
 * Independently developed:
 * - Defining the checkout interactions.
 * - Determining when the delivery address should be displayed.
 * - Establishing how the order total should respond
 *   to the selected fulfilment method.
 * - Testing the interactions with the checkout form.
 */
(function () {
    var box = document.querySelector('.checkout');
    var form = document.querySelector('.checkout-form');
    if (!box || !form) { return; }

    var subtotal = parseFloat(box.getAttribute('data-subtotal')) || 0;
    var fee      = parseFloat(box.getAttribute('data-fee')) || 0;
    var wrap     = document.getElementById('address-wrap');
    var addr     = document.getElementById('address');
    var total    = document.getElementById('grand-total');
    var dLabel   = document.getElementById('delivery-label');

    function money(n) { return 'GH\u20B5 ' + n.toFixed(2); }

    function update() {
        var picked = form.querySelector('input[name="order_type"]:checked');
        var delivery = !!picked && picked.value === 'delivery';
        if (wrap) { wrap.hidden = !delivery; }
        if (addr) { addr.required = delivery; }
        if (dLabel) { dLabel.textContent = delivery ? money(fee) : 'Free (pickup)'; }
        if (total) { total.textContent = money(subtotal + (delivery ? fee : 0)); }
    }

    form.addEventListener('change', update);
    update();
})();
