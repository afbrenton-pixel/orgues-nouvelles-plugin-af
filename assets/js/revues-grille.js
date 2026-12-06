/* Choix d'achat des revues : choix exclusifs papier / numérique, total, ajout au panier.
   Fonctionne avec les éléments « Choix d'achat du numéro » et « Total du choix » et
   un bouton Elementor portant la classe « on-revues-add ». Écoute le document entier :
   rien à relancer quand la grille se recharge. */
(function () {
  function cfg() {
    var t = document.querySelector('.on-revues-total');
    return t ? t.dataset : {};
  }

  /* Montant dans la langue de la page : « 22,50 € » en français, « €22.50 » en anglais.
     Sans devise connue ou si le navigateur ne sait pas formater, on garde l'ancien affichage. */
  function money(total, c) {
    var rounded = Math.round(total * 100) / 100;
    try {
      if (c.currencyCode) {
        var whole = rounded === Math.floor(rounded);
        return rounded.toLocaleString(document.documentElement.lang || undefined, {
          style: 'currency',
          currency: c.currencyCode,
          minimumFractionDigits: whole ? 0 : 2,
          maximumFractionDigits: 2
        });
      }
    } catch (e) { /* langue ou devise inconnue */ }
    return rounded + ' ' + (c.currency || '€');
  }

  function update() {
    var c = cfg();
    var on = document.querySelectorAll('.on-revues-choice input:checked');
    var total = 0;
    Array.prototype.forEach.call(on, function (i) { total += Number(i.dataset.p) || 0; });
    var text = on.length
      ? on.length + ' ' + (on.length > 1 ? c.many : c.one) + ' · ' + money(total, c)
      : (c.empty || '');
    Array.prototype.forEach.call(document.querySelectorAll('.on-revues-total'), function (t) {
      t.querySelector('.on-revues-rec').textContent = text;
      t.querySelector('.on-revues-msg').textContent = '';
    });
  }

  function message(text) {
    Array.prototype.forEach.call(document.querySelectorAll('.on-revues-total .on-revues-msg'), function (m) { m.textContent = text; });
  }

  document.addEventListener('change', function (e) {
    var input = e.target;
    if (!input.matches || !input.matches('.on-revues-choice input')) { return; }
    if (input.checked) {
      var k = input.dataset.k;
      var other = k === 'pn' ? 'n' : (k === 'n' ? 'pn' : null);
      if (other) {
        var x = document.querySelector('.on-revues-choice input[data-g="' + input.dataset.g + '"][data-k="' + other + '"]');
        if (x) { x.checked = false; }
      }
    }
    update();
  });

  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('.on-revues-add') : null;
    if (!btn) { return; }
    e.preventDefault();
    var c = cfg();
    var on = Array.prototype.slice.call(document.querySelectorAll('.on-revues-choice input:checked'))
      .filter(function (i) { return Number(i.dataset.id) > 0; });
    if (!on.length) { message(c.choose || ''); return; }
    btn.classList.add('on-revues-busy');
    var chain = Promise.resolve();
    var added = 0;
    on.forEach(function (i) {
      chain = chain.then(function () {
        var f = new FormData();
        f.append('product_id', i.dataset.id);
        f.append('quantity', '1');
        return fetch(c.ajax || '/?wc-ajax=add_to_cart', { method: 'POST', body: f, credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (j) { if (!j || j.error) { throw new Error('add'); } added++; });
      });
    });
    chain.then(function () { window.location.href = c.cart || '/'; })
      .catch(function () { btn.classList.remove('on-revues-busy'); message(added > 0 ? (c.partial || c.error || '') : (c.error || '')); });
  });
})();
