(function () {
  'use strict';
  const HIDDEN_CLASS = 'nera-adminbar--hidden';
  // Tolerance, not a scroll distance: the bar is gone before the sticky header pins to the top.
  const TOP_THRESHOLD = 4;

  function init() {
    const bar = document.getElementById('wpadminbar');
    if (!bar) return;
    let ticking = false;
    function update() {
      ticking = false;
      bar.classList.toggle(HIDDEN_CLASS, window.scrollY >= TOP_THRESHOLD);
    }
    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      window.requestAnimationFrame(update);
    }, { passive: true });
    update();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
