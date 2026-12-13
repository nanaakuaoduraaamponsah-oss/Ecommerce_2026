/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with implementing interactive fruit selection.
 * - Suggestions for handling fruit selection limits.
 * - Assistance with dynamically calculating juice prices.
 * - Suggestions for updating the interface based on selected options.
 *
 * Independently developed:
 * - Conceptualising the customised juice ordering feature.
 * - Determining the fruit selection and preparation options.
 * - Defining the expected pricing and customisation behaviour.
 * - Reviewing and testing the juice customisation functionality.
 */
(function () {
  // Apply swatch colours (inline style attributes are blocked by our CSP; this is allowed)
  document.querySelectorAll('[data-bg]').forEach(function (el) {
    el.style.background = el.getAttribute('data-bg');
  });

  var form = document.getElementById('juice-form');
  if (!form) return;

  var MAX = 3;
  var base = parseFloat(form.getAttribute('data-base')) || 0;
  var fruits = Array.prototype.slice.call(form.querySelectorAll('input[name="fruits[]"]'));
  var sizes = Array.prototype.slice.call(form.querySelectorAll('input[name="size"]'));
  var nameInput = document.getElementById('mix-name');
  var fill = document.getElementById('glass-fill');
  var priceEl = document.getElementById('mix-price');
  var nameEl = document.getElementById('preview-name');
  var hint = document.getElementById('fruit-hint');

  function update() {
    var chosen = fruits.filter(function (i) { return i.checked; });

    var total = base;
    chosen.forEach(function (i) { total += parseFloat(i.getAttribute('data-price')) || 0; });
    sizes.forEach(function (s) { if (s.checked) total += parseFloat(s.getAttribute('data-extra')) || 0; });
    priceEl.textContent = total.toFixed(2);

    // Lock the other fruits once 3 are picked
    fruits.forEach(function (i) {
      var lock = !i.checked && chosen.length >= MAX;
      i.disabled = lock;
      i.parentNode.classList.toggle('locked', lock);
    });
    hint.textContent = '(' + chosen.length + ' of ' + MAX + ')';

    // Live colour preview
    var colors = chosen.map(function (i) { return i.getAttribute('data-color'); });
    if (colors.length === 0) {
      fill.style.background = 'transparent';
      fill.style.height = '0';
    } else {
      fill.style.background = colors.length === 1
        ? colors[0]
        : 'linear-gradient(to top, ' + colors.join(', ') + ')';
      fill.style.height = '85%';
    }

    nameEl.textContent = nameInput.value.trim() || 'My Blend';
  }

  form.addEventListener('change', update);
  nameInput.addEventListener('input', update);
  update();
})();
