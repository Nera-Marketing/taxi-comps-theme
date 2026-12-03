// The postal entry dialog closes by flipping an Alpine store flag, which leaves focus on the
// hidden close button or the page body. Hand it back to the button that opened the dialog.
(() => {
  const dialog = document.querySelector('[data-post-modal]');

  if (dialog) {
    let opener = null;

    document.addEventListener('click', (event) => {
      const button = event.target instanceof Element ? event.target.closest('button') : null;
      if (button && (button.getAttribute('@click') || '').includes('postDialog.show = true')) {
        opener = button;
      }
    }, true);

    new MutationObserver(() => {
      if (opener && dialog.style.display === 'none') {
        opener.focus();
        opener = null;
      }
    }).observe(dialog, { attributes: true, attributeFilter: ['style'] });
  }
})();
