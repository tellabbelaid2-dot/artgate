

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

function saveCart(cart) {
  localStorage.setItem('cartD', JSON.stringify(cart));
}

function parsePriceToNumber(priceText) {
  const n = Number(String(priceText || '').replace(/[^\d.]/g, ''));
  return Number.isFinite(n) ? n : 0;
}

function formatMoneyDA(value) {
  const n = Number.isFinite(value) ? Math.round(value) : 0;
  return `${n} EUR`;
}

let cart = loadCart();

const cartElements = document.querySelector('.cart-elements');
const cartPanel = document.querySelector('.cart');
const cartBtn = document.querySelector('.cart-btn');
const cartCount = document.querySelector('.cart-count');
const cartTotalAmount = document.querySelector('.cart-total-amount');
const checkoutLink = document.querySelector('.cart-checkout');

function getProductElem(id) {
  return document.querySelector(`.product[data-index="${id}"]`);
}

function getProductData(id) {
  const productElem = getProductElem(id);
  if (!productElem) return { title: `Produit ${id}`, imgSrc: '', price: 0 };

  const title = productElem.querySelector('h2')?.innerText ?? `Produit ${id}`;
  const imgSrc = productElem.querySelector('.product-image')?.getAttribute('src') ?? '';
  const priceText = productElem.querySelector('.painting-price')?.innerText ?? '';
  const price = parsePriceToNumber(priceText);
  return { title, imgSrc, price };
}


function saveCatalogSnapshot() {
  const snap = {};
  document.querySelectorAll('.product').forEach((p) => {
    const id = p.getAttribute('data-index');
    if (!id) return;
    const title = p.querySelector('h2')?.innerText ?? `Produit ${id}`;
    const imgSrc = p.querySelector('.product-image')?.getAttribute('src') ?? '';
    const priceText = p.querySelector('.painting-price')?.innerText ?? '';
    const price = parsePriceToNumber(priceText);
    snap[id] = { title, imgSrc, price };
  });
  try { localStorage.setItem('catalogSnapshot', JSON.stringify(snap)); } catch {}
}


function setCount() {
  const count = cart.reduce((acc, it) => acc + (it.qty || 0), 0);
  if (cartCount) cartCount.textContent = String(count);
}

function setTotal() {
  const total = cart.reduce((acc, it) => acc + getProductData(it.id).price * it.qty, 0);
  if (cartTotalAmount) cartTotalAmount.textContent = formatMoneyDA(total);
}

function syncOccupiedClasses() {
  document.querySelectorAll('.product').forEach((p) => p.classList.remove('occupied'));
  cart.forEach((it) => {
    const p = getProductElem(it.id);
    if (p) p.classList.add('occupied');
  });
}

function changeQty(id, delta) {
  const item = cart.find((x) => x.id === id);
  if (!item) return;

  item.qty = Math.max(0, (item.qty || 0) + delta);
  if (item.qty === 0) cart = cart.filter((x) => x.id !== id);

  saveCart(cart);
  renderCart();
}

function buildCartItem(item) {
  const { id, qty } = item;
  const { title, imgSrc, price } = getProductData(id);

  const elem = document.createElement('div');
  elem.classList.add('element');
  elem.dataset.index = id;
  elem.innerHTML = `
    <img class="cart-image" src="${imgSrc}" alt="${title}">
    <div class="cart-meta">
      <h3 class="cart-title">${title}</h3>
      <div class="cart-line">
        <span class="cart-price">${formatMoneyDA(price)}</span>
      </div>

      <div class="cart-qty">
        <button class="qty-btn qty-minus" type="button" aria-label="Diminuer la quantité">−</button>
        <span class="qty-value" aria-label="Quantité">${qty}</span>
        <button class="qty-btn qty-plus" type="button" aria-label="Augmenter la quantité">+</button>
      </div>
    </div>

    <button class="elem-remove" type="button" aria-label="Retirer du panier">
      <img src="..//image/trash.svg" alt="retirer">
    </button>
  `;

  elem.querySelector('.qty-minus')?.addEventListener('click', () => changeQty(id, -1));
  elem.querySelector('.qty-plus')?.addEventListener('click', () => changeQty(id, +1));
  elem.querySelector('.elem-remove')?.addEventListener('click', () => {
    cart = cart.filter((x) => x.id !== id);
    saveCart(cart);
    renderCart();
  });

  return elem;
}

function renderCart() {
  if (!cartElements) return;

  cartElements.innerHTML = '';

  if (cart.length === 0) {
    cartElements.innerHTML = `<p class="cart-empty">Ton panier est vide.</p>`;
  } else {
    cart.forEach((it) => {
      const el = buildCartItem(it);
      cartElements.appendChild(el);
    });
  }

  syncOccupiedClasses();
  setCount();
  setTotal();

  if (checkoutLink) {
    checkoutLink.setAttribute('aria-disabled', cart.length ? 'false' : 'true');
    checkoutLink.classList.toggle('disabled', cart.length === 0);
    if (cart.length === 0) checkoutLink.addEventListener('click', (e) => e.preventDefault(), { once: true });
  }
}


cartBtn?.addEventListener('click', () => {
  cartPanel?.classList.toggle('show');
  localStorage.setItem('cart-status', cartPanel?.classList.contains('show') ? '1' : '0');
});

if (localStorage.getItem('cart-status') === '1') {
  cartPanel?.classList.add('show');
}


const productForms = document.querySelectorAll('.product form');
productForms.forEach((form) => {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const id = form.closest('.product')?.getAttribute('data-index');
    if (!id) return;

    const existing = cart.find((x) => x.id === id);
    if (existing) existing.qty += 1;
    else cart.push({ id, qty: 1 });

    saveCart(cart);
    renderCart();
  });
});


const searchInput = document.getElementById('product-search');
searchInput?.addEventListener('input', () => {
  const q = (searchInput.value || '').trim().toLowerCase();
  document.querySelectorAll('.product').forEach((p) => {
    const name = (p.querySelector('h2')?.innerText || '').toLowerCase();
    const desc = (p.querySelector('.painting-description')?.innerText || '').toLowerCase();
    const show = q === '' || name.includes(q) || desc.includes(q);
    p.style.display = show ? '' : 'none';
  });
});


saveCatalogSnapshot();
renderCart();
