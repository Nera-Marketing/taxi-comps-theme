/* Banner carousel and its countdowns. Native swipe through scroll snap; arrows, dots and the timer only
   move the scroll position. Stops for good once someone touches it, holds on hover and focus, and never
   moves by itself for anyone who prefers reduced motion. Each clock counts to its data-end (GMT epoch ms). */
(function () {
  function two(n) { return (n < 10 ? '0' : '') + n; }

  function countdown(el) {
    var end = Number(el.getAttribute('data-end'));
    var cells = el.querySelectorAll('b');
    function render() {
      var s = Math.max(0, Math.floor((end - Date.now()) / 1000));
      var v = [Math.floor(s / 86400), Math.floor(s % 86400 / 3600), Math.floor(s % 3600 / 60), s % 60];
      for (var i = 0; i < cells.length; i++) cells[i].textContent = two(v[i]);
    }
    render();
    setInterval(render, 1000);
  }

  function carousel(bn) {
    var track = bn.querySelector('.tc-banner__track');
    var slides = bn.querySelectorAll('.tc-banner__slide');
    var dots = [].slice.call(bn.querySelectorAll('.tc-banner__dot'));
    if (!track || slides.length < 2) return;
    var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function at() { return Math.round(track.scrollLeft / track.clientWidth); }
    function mark(i) { dots.forEach(function (d, j) { d.setAttribute('aria-current', j === i ? 'true' : 'false'); }); }
    function go(i) {
      i = (i + slides.length) % slides.length;
      track.scrollTo({ left: i * track.clientWidth, behavior: still ? 'auto' : 'smooth' });
      mark(i);
    }
    var touched = false;
    var prev = bn.querySelector('.tc-banner__prev');
    var next = bn.querySelector('.tc-banner__next');
    if (prev) prev.addEventListener('click', function () { touched = true; go(at() - 1); });
    if (next) next.addEventListener('click', function () { touched = true; go(at() + 1); });
    dots.forEach(function (d, i) { d.addEventListener('click', function () { touched = true; go(i); }); });
    var settle;
    track.addEventListener('scroll', function () {
      clearTimeout(settle);
      settle = setTimeout(function () { mark(at()); }, 60);
    }, { passive: true });
    var secs = Number(bn.getAttribute('data-seconds')) || 0, hold = false;
    bn.addEventListener('mouseenter', function () { hold = true; });
    bn.addEventListener('mouseleave', function () { hold = false; });
    bn.addEventListener('focusin', function () { hold = true; });
    bn.addEventListener('focusout', function () { hold = false; });
    bn.addEventListener('touchstart', function () { touched = true; }, { passive: true });
    bn.addEventListener('pointerdown', function () { touched = true; });
    if (secs && !still) {
      setInterval(function () { if (!hold && !touched && !document.hidden) go(at() + 1); }, secs * 1000);
    }
  }

  function init() {
    document.querySelectorAll('[data-tc-countdown]').forEach(countdown);
    document.querySelectorAll('.tc-banner').forEach(carousel);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
