{{--
  Ganti seluruh blok <script> di welcome.blade.php dengan ini.
  Pastikan juga ada di dalam <head>:
  <meta name="csrf-token" content="{{ csrf_token() }}">
--}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

async function ajaxPost(url, data = {}) {
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': CSRF,
      'Accept': 'application/json',
    },
    body: JSON.stringify(data),
  });
  return res.json();
}

async function ajaxGet(url) {
  const res = await fetch(url, {
    headers: { 'Accept': 'application/json' },
  });
  return res.json();
}

let cart = [], cartOpen = false;

function toggleCart() {
  cartOpen = !cartOpen;
  document.getElementById('cartDrawer').classList.toggle('open', cartOpen);
  document.getElementById('cartOverlay').classList.toggle('open', cartOpen);
}

async function addToCart(btn, nama, harga, tipe, image) {
  btn.disabled = true;
  @if (Auth::check())
    const result = await ajaxPost('{{ route("cart.add") }}', { nama, harga, tipe, image });
    if (result.success) {
      cart = result.cart;
      updateBadge(result.totalQty);
      renderCart();
      toast(result.message);
      btn.classList.add('added');
      btn.innerHTML = '<i class="fas fa-check"></i> Added';
      setTimeout(() => {
        btn.classList.remove('added');
        btn.innerHTML = '<i class="fas fa-plus"></i> Cart';
        btn.disabled = false;
      }, 1600);
    } else {
      toast('Gagal menambahkan produk');
      btn.disabled = false;
    }
  @else
    window.location.href = '/login';
  @endif
}

async function removeItem(nama) {
  const result = await ajaxPost('{{ route("cart.remove") }}', { nama });
  if (result.success) {
    cart = result.cart;
    updateBadge(result.totalQty);
    renderCart();
    toast('Item dihapus');
  }
}

async function changeQty(nama, delta) {
  const item = cart.find(i => i.nama === nama);
  if (!item) return;
  const newQty = item.qty + delta;
  const result = await ajaxPost('{{ route("cart.update") }}', { nama, qty: newQty });
  if (result.success) {
    cart = result.cart;
    updateBadge(result.totalQty);
    renderCart();
  }
}

// ── CHECKOUT: cukup pakai window.location.href ke GET route ──
function checkout() {
  @if (Auth::check())
    if (cart.length === 0) {
      toast('Keranjang masih kosong!');
      return;
    }
    toast('Memproses checkout...');
    window.location.href = '{{ route("cart.checkout") }}';
  @else
    if (confirm('Anda perlu login terlebih dahulu.\nMau login sekarang?')) {
      window.location.href = '/login';
    }
  @endif
}

function updateBadge(count) {
  const badge = document.getElementById('cartBadge');
  badge.textContent = count;
  badge.classList.add('bump');
  setTimeout(() => badge.classList.remove('bump'), 400);
}

function renderCart() {
  const total = cart.reduce((s, i) => s + i.harga * i.qty, 0);
  const count = cart.reduce((s, i) => s + i.qty, 0);

  document.getElementById('drawerSub').textContent = `${count} item dipilih`;
  document.getElementById('totalVal').textContent  = 'Rp ' + total.toLocaleString('id-ID');

  const body  = document.getElementById('cartBody');
  const empty = document.getElementById('cartEmpty');
  const foot  = document.getElementById('cartFoot');

  if (!cart.length) {
    body.innerHTML = '';
    body.appendChild(empty);
    empty.style.display = 'flex';
    foot.style.display  = 'none';
    return;
  }

  empty.style.display = 'none';
  foot.style.display  = 'block';

  body.innerHTML = '';
  cart.forEach((item) => {
    const el = document.createElement('div');
    el.className = 'cart-item';
    el.innerHTML = `
      ${item.image
        ? `<img class="ci-img" src="${item.image}" alt="${item.nama}">`
        : `<div class="ci-img-ph"><i class="fas fa-wrench"></i></div>`}
      <div class="ci-info">
        <div class="ci-name" title="${item.nama}">${item.nama}</div>
        <div class="ci-type">${item.tipe}</div>
        <div class="ci-controls">
          <button class="qty-btn" onclick="changeQty('${item.nama}', -1)">−</button>
          <span class="qty-val">${item.qty}</span>
          <button class="qty-btn" onclick="changeQty('${item.nama}', +1)">+</button>
        </div>
      </div>
      <div class="ci-right">
        <div class="ci-price">Rp ${(item.harga * item.qty).toLocaleString('id-ID')}</div>
        <button class="ci-remove" onclick="removeItem('${item.nama}')" title="Hapus">✕</button>
      </div>`;
    body.appendChild(el);
  });
}

async function loadCartFromSession() {
  @if (Auth::check())
    try {
      const result = await ajaxGet('{{ route("cart.get") }}');
      if (result.success) {
        cart = result.cart;
        updateBadge(result.totalQty);
        renderCart();
      }
    } catch (e) {
      renderCart();
    }
  @else
    renderCart();
  @endif
}

function toast(msg) {
  document.getElementById('toastTxt').textContent = msg;
  const t = document.getElementById('toastEl');
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 2600);
}

function toggleDd() {
  const dd = document.getElementById('userDd');
  const ch = document.getElementById('ddChevron');
  if (dd) {
    dd.classList.toggle('show');
    if (ch) ch.style.transform = dd.classList.contains('show') ? 'rotate(180deg)' : '';
  }
}
document.addEventListener('click', e => {
  const m = document.querySelector('.user-menu');
  if (m && !m.contains(e.target)) {
    document.getElementById('userDd')?.classList.remove('show');
    const ch = document.getElementById('ddChevron');
    if (ch) ch.style.transform = '';
  }
});

document.querySelectorAll('.filter-pill').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.filter-pill').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  });
});

document.addEventListener('keydown', e => { if (e.key === 'Escape' && cartOpen) toggleCart(); });

loadCartFromSession();
</script>
