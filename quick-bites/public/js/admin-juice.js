// Paints the little colour dots in the admin Juice Studio pages.
// (Inline style attributes are blocked by the server's CSP; setting them from a script is allowed.)
(function () {
    var dots = document.querySelectorAll('.swatch[data-bg]');
    for (var i = 0; i < dots.length; i++) {
        dots[i].style.background = dots[i].getAttribute('data-bg');
    }
})();
