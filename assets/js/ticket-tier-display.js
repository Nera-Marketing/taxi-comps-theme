/**
 * Taxi Comps — ticket bundle tiers on the product page (display only).
 *
 * The server already bills the highest bundle at or below the quantity (parent ADR-0011) and the
 * parent sends the tiers as window.neraBundleTiers. On the page, though, two things lag behind:
 *  1. between bundles (e.g. 40 tickets) the purchase card's own script writes the plain unit price back
 *     over the tier price, so the card shows more than the cart will charge;
 *  2. the "Save N%" chip beside the ticket count only appears on an exact bundle quantity.
 *
 * This runs after both and, for the current quantity, shows:
 *  - the tier unit price and total (matching the cart);
 *  - "486 (£29.16 £17.50)": normal price struck through, tier price after it, no chip, the bundle boxes already carry the %;
 *  - the highest reached bundle box in gold (data-tier-active). Display only: the real selection,
 *    the hidden bundle inputs and the cart payload are never touched.
 */
(function () {
  'use strict';

  var cfg = window.neraBundleTiers;
  if (!cfg || !cfg.tiers || !cfg.tiers.length) {
    return;
  }

  var tiers = cfg.tiers.slice().sort(function (a, b) { return b.qty - a.qty; }); // highest first
  var lowest = tiers[tiers.length - 1].qty;

  function tier(qty) {
    for (var i = 0; i < tiers.length; i++) {
      if (qty >= tiers[i].qty) {
        return { qty: tiers[i].qty, rate: Math.min(tiers[i].per, cfg.basePrice) };
      }
    }
    return null;
  }

  function money(amount) {
    var c = cfg.currency || {};
    var decimals = typeof c.decimals === 'number' ? c.decimals : 2;
    // Round half up like WooCommerce (toFixed would turn 63.325 into 63.32 and miss the basket by 1p).
    var factor = Math.pow(10, decimals);
    var parts = (Math.round((Math.abs(amount) + 1e-9) * factor) / factor).toFixed(decimals).split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, c.thousandSep || ',');
    var number = parts.join(c.decimalSep || '.');
    return (c.format || '%1$s%2$s').replace('%1$s', c.symbol || '').replace('%2$s', number);
  }

  function qtyInput() { return document.querySelector('[data-quantity-input]'); }

  function currentQty() {
    var input = qtyInput();
    var qty = input ? parseInt(input.value, 10) : NaN;
    return isNaN(qty) || qty < 1 ? 1 : qty;
  }

  var liveObserved = false;

  function render() {
    var qty = currentQty();
    var hit = tier(qty);
    var rate = hit ? hit.rate : cfg.basePrice;

    // 1. Unit price + total, as the cart will bill them.
    var block = document.querySelector('[data-ticket-price]');
    if (block) {
      var unit = block.querySelector('[data-ticket-price-unit]');
      if (unit) { unit.textContent = money(rate); }
      var row = block.querySelector('[data-ticket-price-total-row]');
      var total = block.querySelector('[data-ticket-price-total]');
      if (row && total) {
        if (qty > 1) {
          total.textContent = money(rate * qty);
          row.hidden = false;
        } else {
          row.hidden = true;
        }
      }
    }

    // 2. "(£29.16 £17.50)" beside the ticket count: both prices from the first bundle up, one price below it.
    var live = document.querySelector('[data-quantity-discount-live]');
    if (live) {
      var was = cfg.basePrice * qty;
      var now = rate * qty;
      var html = '';
      if (hit && was - now > 0.004) {
        html =
          '<span class="tc-tier__sr">Normal price ' + money(was) + ', your price ' + money(now) + '. </span>' +
          '<span class="tc-tier" aria-hidden="true">(<del class="tc-tier__was">' + money(was) + '</del> ' +
          '<ins class="tc-tier__now">' + money(now) + '</ins>)</span>';
      } else {
        html = '<span class="tc-tier">(<ins class="tc-tier__now">' + money(now) + '</ins>)</span>';
      }
      // Only write when it differs, so the observer below settles instead of looping.
      if (live.innerHTML !== html) { live.innerHTML = html; }
      if (live.hidden) { live.hidden = false; }
      live.classList.add('ncs-quantity-slider__live-discount--visible');
      if (!liveObserved && window.MutationObserver) {
        liveObserved = true;
        // The parent's own script rewrites this chip on an exact bundle quantity; take it back.
        new MutationObserver(schedule).observe(live, { childList: true, characterData: true, subtree: true, attributes: true, attributeFilter: ['hidden'] });
      }
    }

    // 3. Highest reached bundle box (visual only).
    var reached = hit ? hit.qty : null;
    document.querySelectorAll('.ncs-ticket-bundles__button').forEach(function (btn) {
      var on = reached !== null && parseInt(btn.dataset.ticketQuantity, 10) === reached;
      if (on) { btn.setAttribute('data-tier-active', 'true'); } else { btn.removeAttribute('data-tier-active'); }
    });
  }

  // Wait for the other scripts' handlers on the same event, then have the last word.
  var pending = null;
  function schedule() {
    if (pending) { return; }
    pending = window.setTimeout(function () {
      pending = null;
      render();
    }, 30);
  }

  function bind() {
    var input = qtyInput();
    if (!input) { return; }
    ['input', 'change'].forEach(function (evt) { input.addEventListener(evt, schedule); });
    document.addEventListener('nera:quantity:change', schedule);
    document.addEventListener('click', function (e) {
      if (e.target && e.target.closest && e.target.closest('[data-quantity-control], [data-ticket-bundles]')) {
        schedule();
      }
    });
    if (window.MutationObserver) {
      new MutationObserver(schedule).observe(input, { attributes: true, attributeFilter: ['value'] });
    }
    schedule();
  }

  if ('loading' === document.readyState) {
    document.addEventListener('DOMContentLoaded', bind);
  } else {
    bind();
  }
})();
