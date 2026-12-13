/*
 * AI Contribution: 30%
 * Independent Contribution: 70%
 *
 * AI-assisted sections:
 * - Assistance with JavaScript event handling.
 * - Suggestions for implementing interactive juice management controls.
 * - Assistance with updating form elements dynamically.
 *
 * Independently developed:
 * - Determining the administrative juice management requirements.
 * - Defining the expected behaviour of the management interface.
 * - Establishing the interactions required by administrators.
 * - Testing the functionality within the admin section.
 */
// Paints the little colour dots in the admin Juice Studio pages.
// (Inline style attributes are blocked by the server's CSP; setting them from a script is allowed.)
(function () {
    var dots = document.querySelectorAll('.swatch[data-bg]');
    for (var i = 0; i < dots.length; i++) {
        dots[i].style.background = dots[i].getAttribute('data-bg');
    }
})();
