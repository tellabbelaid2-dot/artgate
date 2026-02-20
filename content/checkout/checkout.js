// Checkout multi-étapes (données en localStorage - démo)

function normalizeCart(raw) {
  if (!Array.isArray(raw)) return [];
  const items = [];
  raw.forEach((it) => {
    if (typeof it === 'string' || typeof it === 'number') {
      const id = String(it);
      const found = items.find((x) => x.id === id);
      if (found) found.qty += 1;
      else items.push({ id, qty: 1 });
      return;
    }
    if (it && typeof it === 'object') {
      const id = String(it.id ?? it.index ?? '');
      const qty = Number(it.qty ?? 1);
      if (!id) return;
      const q = Number.isFinite(qty) && qty > 0 ? Math.floor(qty) : 1;
      const found = items.find((x) => x.id === id);
      if (found) found.qty += q;
      else items.push({ id, qty: q });
    }
  });
  return items;
}

function loadCart() {
  const raw = localStorage.getItem('cartD');
  try {
    const parsed = raw ? JSON.parse(raw) : [];
    return normalizeCart(parsed);
  } catch {
    return [];
  }
}

function parsePriceToNumber(priceText) {
  const n = Number(String(priceText || '').replace(/[^\d.]/g, ''));
  return Number.isFinite(n) ? n : 0;
}

function formatMoneyDA(value) {
  const n = Number.isFinite(value) ? Math.round(value) : 0;
  return `${n} DA`;
}

function loadCatalogSnapshot() {
  try {
    const raw = localStorage.getItem('catalogSnapshot');
    const parsed = raw ? JSON.parse(raw) : null;
    if (parsed && typeof parsed === 'object') return parsed;
  } catch {}
  return null;
}

function getProductData(id) {
  const snap = loadCatalogSnapshot();
  if (snap && snap[id]) return snap[id];
  return { title: `Produit ${id}`, imgSrc: '../produit/images/artgate.png', price: 0 };
}

function calcTotal(cart) {
  return cart.reduce((acc, it) => acc + (getProductData(it.id).price || 0) * it.qty, 0);
}

const panels = Array.from(document.querySelectorAll('.panel'));
const steps = Array.from(document.querySelectorAll('.step'));
const cartBox = document.querySelector('.checkout-cart');
const totalEl = document.querySelector('.checkout-total-amount');

const shipForm = document.getElementById('shipping-form');
const payForm = document.getElementById('payment-form');

let current = 1;
let cart = loadCart();

function setStep(n) {
  current = n;
  panels.forEach((p) => {
    const pn = Number(p.dataset.panel);
    p.hidden = pn !== n;
  });
  steps.forEach((s) => s.classList.toggle('active', Number(s.dataset.step) === n));
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function renderCart() {
  if (!cartBox) return;
  cartBox.innerHTML = '';

  if (!cart.length) {
    cartBox.innerHTML = `<p>Ton panier est vide. Retourne aux produits.</p>`;
    document.querySelector('[data-next]')?.setAttribute('disabled', 'disabled');
  }

  cart.forEach((it) => {
    const data = getProductData(it.id);
    const row = document.createElement('div');
    row.className = 'checkout-item';
    row.innerHTML = `
      <img src="${data.imgSrc || '../produit/images/artgate.png'}" alt="">
      <div class="meta">
        <h3>${data.title || ('Produit ' + it.id)}</h3>
        <p>${formatMoneyDA(data.price || 0)} • x <span class="qty">${it.qty}</span></p>
      </div>
      <div class="right">
        <div><strong>${formatMoneyDA((data.price || 0) * it.qty)}</strong></div>
      </div>
    `;
    cartBox.appendChild(row);
  });

  const total = calcTotal(cart);
  if (totalEl) totalEl.textContent = formatMoneyDA(total);
}

function validateStep2() {
  return shipForm ? shipForm.reportValidity() : true;
}

function validateStep3() {
  return payForm ? payForm.reportValidity() : true;
}

function buildOrder() {
  const fdShip = shipForm ? new FormData(shipForm) : new FormData();
  const fdPay = payForm ? new FormData(payForm) : new FormData();

  const livraison = String(fdShip.get('livraison') || 'standard');
  const paiement = String(fdPay.get('paiement') || 'livraison');

  const total = calcTotal(cart);
  return {
    id: `AG-${Date.now().toString(36).toUpperCase()}`,
    cart,
    shipping: Object.fromEntries(fdShip.entries()),
    payment: { paiement },
    total,
    createdAt: new Date().toISOString(),
    livraison,
  };
}

function showConfirmation(order) {
  document.querySelector('.order-id').textContent = order.id;
  document.querySelector('.order-total').textContent = formatMoneyDA(order.total);
  document.querySelector('.order-ship').textContent = order.livraison === 'express' ? 'Express (24h)' : 'Standard (48-72h)';
}

function prefillUser() {
  const u = window.__ARTGATE_USER__;
  if (!u || !shipForm) return;
  if (u.prenom) shipForm.querySelector('input[name="prenom"]')?.setAttribute('value', u.prenom);
  if (u.email) shipForm.querySelector('input[name="email"]')?.setAttribute('value', u.email);
}

function handleCardFields() {
  const method = payForm?.querySelector('select[name="paiement"]')?.value || 'livraison';
  const cardRows = document.querySelectorAll('.card-row');
  const show = method === 'carte';
  cardRows.forEach((r) => (r.hidden = !show));
  payForm?.querySelector('input[name="card_number"]')?.toggleAttribute('required', show);
  payForm?.querySelector('input[name="card_exp"]')?.toggleAttribute('required', show);
  payForm?.querySelector('input[name="card_cvv"]')?.toggleAttribute('required', show);
}

document.addEventListener('click', (e) => {
  const next = e.target.closest('[data-next]');
  const prev = e.target.closest('[data-prev]');

  if (prev) {
    setStep(Math.max(1, current - 1));
    return;
  }

  if (next) {
    if (current === 1) {
      if (!cart.length) return;
      setStep(2);
      return;
    }
    if (current === 2) {
      if (!validateStep2()) return;
      setStep(3);
      return;
    }
    if (current === 3) {
      handleCardFields();
      if (!validateStep3()) return;

      const order = buildOrder();
      localStorage.setItem('lastOrder', JSON.stringify(order));

      // (Démo) vide le panier après confirmation
      localStorage.setItem('cartD', JSON.stringify([]));
      cart = [];

      showConfirmation(order);
      setStep(4);
    }
  }
});

payForm?.querySelector('select[name="paiement"]')?.addEventListener('change', handleCardFields);

prefillUser();
handleCardFields();
renderCart();
setStep(1);
