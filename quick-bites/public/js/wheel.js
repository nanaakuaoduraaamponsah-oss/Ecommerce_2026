/*
 * AI Contribution: 40%
 * Independent Contribution: 60%
 *
 * AI-assisted sections:
 * - Assistance with implementing the interactive wheel behaviour.
 * - Suggestions for handling wheel interactions and selection logic.
 * - Assistance with structuring the JavaScript functionality.
 *
 * Independently developed:
 * - Determining the purpose and expected behaviour of the wheel.
 * - Defining how the wheel fits into the Quick Bites experience.
 * - Establishing the intended user interaction.
 * - Reviewing and testing the functionality.
 */
(() => {
const root = document.querySelector('[data-wheel]');
if (!root) return;

const disc  = root.querySelector('.wheel-disc');
const stage = root.querySelector('.wheel-stage');
const items = Array.from(root.querySelectorAll('.wheel-item'));
const pill  = root.querySelector('[data-pill]');
const nameEl  = root.querySelector('[data-wname]');
const priceEl = root.querySelector('[data-wprice]');
const n = items.length;
if (!n) return;

let active = 0;
let g = null;

function measure() {
    const W = stage.clientWidth;
    const H = stage.clientHeight;
    const small = W < 700;
    const R = H * (small ? 0.8 : 0.9);          // wheel radius
    const cx = W * (small ? 0.74 : 0.72) - R;  // wheel centre (left edge is cropped)
    const size = H * (small ? 0.22 : 0.3);      // plate size
    const step = Math.min((size * 1.55) / R, 0.6);
    g = { R, cx, cy: H / 2, size, step };

    disc.style.width = disc.style.height = (2 * R) + 'px';
    disc.style.left = (g.cx - R) + 'px';
    disc.style.top = (g.cy - R) + 'px';
    items.forEach((it) => {
    it.style.width = size + 'px';
    it.style.height = size + 'px';
    });
}

function layout() {
    items.forEach((it, i) => {
    let d = i - active;
    if (d > n / 2) d -= n;
    if (d < -n / 2) d += n;

      const th = d * g.step;
    const visible = Math.abs(th) < 1.25;
      const x = g.cx + g.R * Math.cos(th) - g.size / 2;
      const y = g.cy + g.R * Math.sin(th) - g.size / 2;
      const scale = d === 0 ? 1.4 : Math.max(0.6, 1 - Math.abs(d) * 0.12);

    it.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + scale + ')';
      it.style.opacity = visible ? (d === 0 ? 1 : Math.max(0.35, 1 - Math.abs(d) * 0.25)) : 0;
    it.style.pointerEvents = visible ? 'auto' : 'none';
    it.style.zIndex = String(20 - Math.abs(d));
    it.tabIndex = visible ? 0 : -1;
    it.classList.toggle('is-active', d === 0);
    it.setAttribute('aria-current', d === 0 ? 'true' : 'false');
    });

    const cur = items[active];
    nameEl.textContent = cur.dataset.name;
    priceEl.textContent = cur.dataset.price;
    pill.href = cur.dataset.url;
}

function go(i) {
    active = ((i % n) + n) % n;
    layout();
}

items.forEach((it, i) => it.addEventListener('click', () => go(i)));
root.querySelector('[data-prev]').addEventListener('click', () => go(active - 1));
root.querySelector('[data-next]').addEventListener('click', () => go(active + 1));
root.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowUp' || e.key === 'ArrowLeft') { e.preventDefault(); go(active - 1); }
    if (e.key === 'ArrowDown' || e.key === 'ArrowRight') { e.preventDefault(); go(active + 1); }
});

let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => { measure(); layout(); }, 100);
});

// Gentle auto-spin; pauses while the visitor is interacting
const auto   = parseInt(root.dataset.autoplay, 10) || 0;
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
let timer = null;
function stopSpin()  { if (timer) { clearInterval(timer); timer = null; } }
function startSpin() { if (auto && !reduce && !timer) timer = setInterval(() => go(active + 1), auto); }
['pointerenter', 'focusin', 'touchstart'].forEach((ev) => root.addEventListener(ev, stopSpin, { passive: true }));
['pointerleave', 'focusout'].forEach((ev) => root.addEventListener(ev, startSpin));
document.addEventListener('visibilitychange', () => (document.hidden ? stopSpin() : startSpin()));

measure();
layout();
root.classList.add('is-ready');
requestAnimationFrame(() => requestAnimationFrame(() => root.classList.remove('no-anim')));
startSpin();
})();
