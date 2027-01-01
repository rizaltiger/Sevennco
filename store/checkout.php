<?php
require_once __DIR__ . '/config.php';

$productId = (int)($_GET['product'] ?? 0);
if (!$productId) {
    header('Location: ' . SITE_URL . '/');
    exit;
}

$pdo = getDB();
$product = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
$product->execute([$productId]);
$product = $product->fetch();

if (!$product) {
    header('Location: ' . SITE_URL . '/');
    exit;
}

$gradients = ['#667eea,#764ba2','#f093fb,#f5576c','#4facfe,#00f2fe','#43e97b,#38f9d7','#fa709a,#fee140','#a18cd1,#fbc2eb'];
$grad = $gradients[$product['id'] % count($gradients)];
$catEmoji = ['digital'=>'💻','service'=>'✨','physical'=>'📦'];
$emoji = $catEmoji[$product['category']] ?? '📦';

// Payment methods
$paymentMethods = [
    'QRIS'      => ['name'=>'QRIS',            'icon'=>'qr-code',       'desc'=>'Semua e-Wallet & m-Banking'],
    'BRIVA'     => ['name'=>'BRI Virtual Account','icon'=>'credit-card', 'desc'=>'Transfer via BRI'],
    'MANDIRIVA' => ['name'=>'Mandiri Virtual Account','icon'=>'credit-card','desc'=>'Transfer via Mandiri'],
    'BCAVA'     => ['name'=>'BCA Virtual Account','icon'=>'credit-card',  'desc'=>'Transfer via BCA'],
    'BNIVA'     => ['name'=>'BNI Virtual Account','icon'=>'credit-card',  'desc'=>'Transfer via BNI'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout — <?= htmlspecialchars($product['name']) ?> | Seven&amp;co</title>
<link rel="stylesheet" href="/store/assets/style.css">
<script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
<style>
  .checkout-wrap {
    max-width: 960px;
    margin: 0 auto;
    padding: 24px 1.5rem 60px;
  }

  .checkout-grid {
    display: grid;
    grid-template-columns: 1fr 1.4fr;
    gap: 24px;
    align-items: start;
  }

  @media (max-width: 720px) {
    .checkout-grid { grid-template-columns: 1fr; }
    .sticky-bottom { position: sticky; bottom: 0; background: var(--surface); border-top: 1px solid var(--border); padding: 16px; margin: 0 -1.5rem -60px; border-radius: 0; }
  }

  .checkout-card {
    background: var(--surface);
    border-radius: var(--radius-card);
    border: 1px solid var(--border);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }

  .checkout-card-header {
    padding: 18px 20px;
    border-bottom: 1px solid var(--border);
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-size: 15px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .checkout-card-body { padding: 20px; }

  .product-preview {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 16px;
  }

  .preview-img {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    object-fit: cover;
    flex-shrink: 0;
  }

  .preview-img-placeholder {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
  }

  .preview-name {
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 700;
    font-size: 15px;
    margin-bottom: 4px;
    line-height: 1.3;
  }

  .preview-cat { font-size: 12px; color: var(--muted); margin-bottom: 6px; }

  .qty-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 8px;
  }

  .qty-btn {
    width: 30px;
    height: 30px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: var(--bg);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary);
    font-size: 18px;
    line-height: 1;
    transition: all var(--transition);
  }

  .qty-btn:hover { border-color: var(--accent); color: var(--accent); }
  .qty-display { font-weight: 700; font-size: 16px; min-width: 28px; text-align: center; }

  .price-breakdown { margin-top: 14px; }
  .price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 6px 0;
    font-size: 14px;
  }

  .price-row.total {
    border-top: 1px solid var(--border);
    margin-top: 8px;
    padding-top: 12px;
    font-family: 'Plus Jakarta Sans', sans-serif;
    font-weight: 800;
    font-size: 18px;
  }

  .price-label { color: var(--muted); }
  .price-value { font-weight: 600; }
  .total .price-value {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-size: 20px;
  }

  /* Payment methods */
  .payment-methods { display: grid; gap: 10px; }

  .pm-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px;
    border: 2px solid var(--border);
    border-radius: 12px;
    cursor: pointer;
    transition: all var(--transition);
    position: relative;
  }

  .pm-card:hover { border-color: var(--accent); background: #F0F4FA; }
  .pm-card.selected { border-color: var(--accent); background: #E8EEF9; }

  .pm-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 20px;
  }

  .pm-info { flex: 1; }
  .pm-name { font-size: 14px; font-weight: 600; }
  .pm-desc { font-size: 12px; color: var(--muted); }

  .pm-radio {
    width: 18px;
    height: 18px;
    border: 2px solid var(--border);
    border-radius: 50%;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all var(--transition);
  }

  .pm-card.selected .pm-radio { border-color: var(--accent); }
  .pm-card.selected .pm-radio::after {
    content: '';
    width: 8px;
    height: 8px;
    background: var(--accent);
    border-radius: 50%;
  }

  /* Sticky bottom mobile */
  .btn-pay {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff;
    border: none;
    border-radius: var(--radius-btn);
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: all var(--transition);
    font-family: 'Plus Jakarta Sans', sans-serif;
    margin-top: 20px;
  }

  .btn-pay:hover { opacity: 0.9; transform: scale(1.01); box-shadow: 0 8px 30px rgba(26,68,138,0.35); }
  .btn-pay:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

  .btn-pay .spinner {
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255,255,255,0.4);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
  }

  @keyframes spin { to { transform: rotate(360deg); } }

  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  @media (max-width: 500px) { .form-row { grid-template-columns: 1fr; } }

  .section-label {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: var(--muted);
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .back-link {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--muted);
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    margin-bottom: 20px;
    transition: color var(--transition);
  }

  .back-link:hover { color: var(--primary); }

  .fee-note {
    font-size: 11px;
    color: var(--muted);
    text-align: right;
    margin-top: 4px;
  }

  /* Modern Form Styling */
  .form-group {
    margin-bottom: 16px;
    display: flex;
    flex-direction: column;
  }

  .form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--primary);
  }

  .form-label span {
    color: var(--danger);
  }

  .form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    background: #FFFFFF;
    color: var(--primary);
    transition: all var(--transition);
    outline: none;
    box-sizing: border-box;
    box-shadow: 0 1px 2px rgba(0,0,0,0.03);
  }

  .form-control:focus {
    border-color: var(--accent);
    background: #FFFFFF;
    box-shadow: 0 0 0 3px rgba(26,68,138,0.12);
  }

  .form-control::placeholder {
    color: #9CA3AF;
  }

  textarea.form-control {
    resize: vertical;
    min-height: 80px;
    line-height: 1.5;
  }

  .form-hint {
    font-size: 12px;
    color: var(--muted);
    margin-top: 5px;
    line-height: 1.4;
  }

  /* Make sure rows and columns are clean */
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    margin-bottom: 0;
  }

  @media (max-width: 600px) {
    .form-row {
      grid-template-columns: 1fr;
      gap: 0;
    }
  }

</style>
</head>
<body>

<!-- TOPBAR -->
<nav class="topbar">
  <a href="/store/" class="topbar-logo">
    <img src="/store/assets/logo.png" onerror="this.onerror=null; this.src='data:image/png;base64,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';" alt="Seven&co" style="height:32px;width:auto;object-fit:contain;display:block;">
    <span class="topbar-brand" style="font-weight:800;color:var(--primary);letter-spacing:-0.3px;">Creative Hub</span>
  </a>
  <div class="topbar-actions">
    <button class="icon-btn" id="darkToggle" aria-label="Toggle dark mode">
      <i data-lucide="moon" width="17" height="17"></i>
    </button>
  </div>
</nav>

<div class="checkout-wrap">
  <a href="/store/" class="back-link">
    <i data-lucide="arrow-left" width="16" height="16"></i> Kembali ke Toko
  </a>

  <div class="checkout-grid">

    <!-- LEFT: Order Summary -->
    <div>
      <div class="checkout-card">
        <div class="checkout-card-header">
          <i data-lucide="shopping-bag" width="16" height="16" style="color:var(--accent)"></i>
          Ringkasan Pesanan
        </div>
        <div class="checkout-card-body">
          <div class="product-preview">
            <?php if ($product['image_url']): ?>
              <img src="<?= htmlspecialchars($product['image_url']) ?>" class="preview-img" alt="">
            <?php else: ?>
              <div class="preview-img-placeholder" style="background:linear-gradient(135deg,<?= $grad ?>)">
                <?= $emoji ?>
              </div>
            <?php endif; ?>
            <div style="flex:1;min-width:0">
              <p class="preview-name"><?= htmlspecialchars($product['name']) ?></p>
              <p class="preview-cat"><?= ucfirst($product['category']) ?></p>
              <div class="qty-row">
                <button class="qty-btn" onclick="changeQty(-1)" aria-label="Kurang">−</button>
                <span class="qty-display" id="qtyDisplay">1</span>
                <button class="qty-btn" onclick="changeQty(1)" aria-label="Tambah">+</button>
                <span style="font-size:12px;color:var(--muted);margin-left:4px">
                  <?= $product['stock'] >= 0 ? "Stok: {$product['stock']}" : 'Unlimited' ?>
                </span>
              </div>
            </div>
          </div>

          <div class="price-breakdown">
            <div class="price-row">
              <span class="price-label">Subtotal</span>
              <span class="price-value" id="subtotalDisplay"><?= formatRupiah((int)$product['price']) ?></span>
            </div>
            <div class="price-row">
              <span class="price-label">Biaya layanan TriPay</span>
              <span class="price-value" id="feeDisplay">Rp 0</span>
            </div>
            <div class="price-row total">
              <span>Total Bayar</span>
              <span class="price-value" id="totalDisplay"><?= formatRupiah((int)$product['price']) ?></span>
            </div>
            <p class="fee-note">* Biaya layanan tergantung metode pembayaran</p>
          </div>
        </div>
      </div>

      <!-- Trust badge -->
      <div style="display:flex;gap:16px;margin-top:14px;justify-content:center;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted)">
          <i data-lucide="shield-check" width="14" height="14" style="color:var(--success)"></i> Transaksi Aman
        </div>
        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted)">
          <i data-lucide="lock" width="14" height="14" style="color:var(--accent)"></i> SSL Encrypted
        </div>
        <div style="display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted)">
          <i data-lucide="zap" width="14" height="14" style="color:var(--warning)"></i> Pembayaran Instan
        </div>
      </div>
    </div>

    <!-- RIGHT: Form -->
    <div>
      <div class="checkout-card">
        <div class="checkout-card-header">
          <i data-lucide="user" width="16" height="16" style="color:var(--accent)"></i>
          Informasi Pembeli
        </div>
        <div class="checkout-card-body">
          <form id="checkoutForm">
            <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
            <input type="hidden" name="qty" id="qtyInput" value="1">

            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Nama Lengkap <span>*</span></label>
                <input type="text" name="name" class="form-control" placeholder="John Doe" required>
              </div>
              <div class="form-group">
                <label class="form-label">Email <span>*</span></label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">No. WhatsApp <span>*</span></label>
              <input type="tel" name="phone" class="form-control" placeholder="08123456789" required
                     pattern="[0-9]{10,15}">
              <p class="form-hint">Untuk konfirmasi & pengiriman produk digital</p>
            </div>

            <div class="form-group">
              <label class="form-label">Catatan (opsional)</label>
              <textarea name="notes" class="form-control" placeholder="Permintaan khusus, referensi, dll..." rows="3"></textarea>
            </div>

            <div class="form-group" style="margin-top:4px">
              <div class="section-label">
                <i data-lucide="credit-card" width="13" height="13"></i>
                Metode Pembayaran <span style="color:var(--danger)">*</span>
              </div>
              <div class="payment-methods">
                <?php foreach ($paymentMethods as $code => $pm): ?>
                <label class="pm-card" onclick="selectPayment('<?= $code ?>', this)">
                  <input type="radio" name="payment_method" value="<?= $code ?>" style="display:none" required>
                  <div class="pm-icon" style="background:<?= in_array($code, ['QRIS','QRISC']) ? '#FFF7ED' : '#EFF6FF' ?>">
                    <?php
                    $icons = [
                      'QRIS'=>'📱', 'QRISC'=>'📱', 'BRIVA'=>'🏦', 'MANDIRIVA'=>'🏦', 'BCAVA'=>'🏦', 'BNIVA'=>'🏦', 'ALFAMART'=>'🏪', 'INDOMARET'=>'🏪'
                    ];
                    echo $icons[$code] ?? '💳';
                    ?>
                  </div>
                  <div class="pm-info">
                    <div class="pm-name"><?= $pm['name'] ?></div>
                    <div class="pm-desc"><?= $pm['desc'] ?></div>
                  </div>
                  <div class="pm-radio"></div>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <button type="submit" class="btn-pay" id="payBtn">
              <i data-lucide="lock" width="18" height="18"></i>
              Bayar Sekarang — <span id="btnTotal"><?= formatRupiah((int)$product['price']) ?></span>
            </button>

            <p style="text-align:center;font-size:12px;color:var(--muted);margin-top:12px">
              Dengan melanjutkan, kamu menyetujui syarat dan ketentuan kami
            </p>
          </form>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
const PRODUCT_PRICE = <?= (int)$product['price'] ?>;
const MAX_STOCK = <?= $product['stock'] >= 0 ? $product['stock'] : 999 ?>;
let qty = 1;
let selectedPayment = null;

// Dark mode
const html = document.documentElement;
if (localStorage.getItem('theme') === 'dark') html.setAttribute('data-theme','dark');
document.getElementById('darkToggle').addEventListener('click', () => {
  const isDark = html.getAttribute('data-theme') === 'dark';
  html.setAttribute('data-theme', isDark ? 'light' : 'dark');
  localStorage.setItem('theme', isDark ? 'light' : 'dark');
  lucide.createIcons();
});

function formatRupiah(n) {
  return 'Rp ' + parseInt(n).toLocaleString('id-ID');
}

// Fee map (approximate)
const feeMap = {
  'QRIS':      0.007,
  'QRISC':     0.007,
  'BRIVA':     0.004,
  'MANDIRIVA': 0.004,
  'BCAVA':     0.004,
  'BNIVA':     0.004,
};

function updatePrices() {
  const subtotal = PRODUCT_PRICE * qty;
  const feeRate  = selectedPayment ? (feeMap[selectedPayment] || 0) : 0;
  const fee      = Math.ceil(subtotal * feeRate);
  const total    = subtotal + fee;

  document.getElementById('qtyDisplay').textContent = qty;
  document.getElementById('qtyInput').value = qty;
  document.getElementById('subtotalDisplay').textContent = formatRupiah(subtotal);
  document.getElementById('feeDisplay').textContent = formatRupiah(fee);
  document.getElementById('totalDisplay').textContent = formatRupiah(total);
  document.getElementById('btnTotal').textContent = formatRupiah(total);
}

function changeQty(delta) {
  qty = Math.max(1, Math.min(MAX_STOCK, qty + delta));
  updatePrices();
}

function selectPayment(code, el) {
  document.querySelectorAll('.pm-card').forEach(c => c.classList.remove('selected'));
  el.classList.add('selected');
  el.querySelector('input[type=radio]').checked = true;
  selectedPayment = code;
  updatePrices();
}

// Checkout form submit
document.getElementById('checkoutForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  if (!selectedPayment) {
    showToast('Pilih metode pembayaran terlebih dahulu', 'error');
    return;
  }

  const btn = document.getElementById('payBtn');
  btn.disabled = true;
  btn.innerHTML = '<div class="spinner"></div> Memproses...';

  const fd = new FormData(e.target);
  fd.set('payment_method', selectedPayment);
  fd.set('qty', qty);

  try {
    const resp = await fetch('/store/api/create_payment.php', { method: 'POST', body: fd });
    const data = await resp.json();

    if (data.success && data.payment_url) {
      window.location.href = data.payment_url;
    } else {
      showToast(data.message || 'Gagal membuat transaksi. Coba lagi.', 'error');
      btn.disabled = false;
      btn.innerHTML = '<i data-lucide="lock" width="18" height="18"></i> Bayar Sekarang — <span id="btnTotal">' + formatRupiah(PRODUCT_PRICE * qty) + '</span>';
      lucide.createIcons();
    }
  } catch (err) {
    showToast('Terjadi kesalahan koneksi. Coba lagi.', 'error');
    btn.disabled = false;
    btn.innerHTML = '<i data-lucide="lock" width="18" height="18"></i> Bayar Sekarang';
    lucide.createIcons();
  }
});

function showToast(msg, type='success') {
  const c = document.getElementById('toastContainer');
  const t = document.createElement('div');
  t.className = `toast ${type}`;
  t.innerHTML = `<i data-lucide="${type==='success'?'check-circle':'alert-circle'}" width="16" height="16"></i> ${msg}`;
  c.appendChild(t);
  lucide.createIcons();
  requestAnimationFrame(() => t.classList.add('show'));
  setTimeout(() => { t.classList.remove('show'); setTimeout(() => t.remove(), 400); }, 4000);
}

lucide.createIcons();
updatePrices();
</script>
</body>
</html>
