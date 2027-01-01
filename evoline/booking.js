/* ==========================================================================
   Evoline Event Supplies — Mobile Customer Booking Logic
   ========================================================================== */

let appState = window.EvolineStore.loadLocalState();
let selectedCat = 'all';
let searchQuery = '';
let viewMode = 'list'; // 'list' | 'icon'
const cart = {}; // { itemId: qty }
const balonOptions = { mmt: false, crew: false };
let lastCreatedBooking = null;

// Calendar State
const initialDate = new Date();
initialDate.setDate(initialDate.getDate() + 1);
let selectedDateStr = initialDate.toISOString().split('T')[0];
let calYear = initialDate.getFullYear();
let calMonth = initialDate.getMonth();

const MONTH_NAMES = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

function formatRp(n) {
  return 'Rp ' + Math.round(Number(n) || 0).toLocaleString('id-ID');
}

function formatDateIndo(dateStr) {
  const [y, m, d] = dateStr.split('-').map(Number);
  return `${d} ${MONTH_NAMES[m - 1]} ${y}`;
}

function toastMobile(msg) {
  const el = document.createElement('div');
  el.className = 'toast-m';
  el.textContent = msg;
  document.body.appendChild(el);
  setTimeout(() => el.remove(), 3000);
}

/* ==================== SVG THUMBNAIL ILLUSTRATIONS ==================== */
function getItemThumbnailSvg(item) {
  const id = item.id || '';
  const cat = item.category || '';
  if (id.includes('confetti')) {
    return `<svg viewBox="0 0 48 48" fill="none"><path d="M12 36L20 14L34 28L12 36Z" fill="#FACC15" stroke="#111827" stroke-width="2.5"/><circle cx="30" cy="12" r="2.5" fill="#EA580C"/><circle cx="38" cy="18" r="2.5" fill="#111827"/><circle cx="24" cy="8" r="2" fill="#F59E0B"/></svg>`;
  }
  if (id.includes('sparkular')) {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="14" y="26" width="20" height="14" rx="3" fill="#111827"/><path d="M24 24V10M24 24L16 14M24 24L32 14" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round"/><circle cx="24" cy="8" r="2.5" fill="#FACC15"/></svg>`;
  }
  if (id.includes('co2') || id.includes('hazer')) {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="13" y="14" width="12" height="24" rx="4" fill="#111827"/><path d="M25 20H35C38 20 40 22 40 25C40 28 38 30 35 30H28" stroke="#FACC15" stroke-width="3" stroke-linecap="round"/></svg>`;
  }
  if (id === 'sfx_bundle') {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="8" y="14" width="32" height="22" rx="6" fill="#111827"/><path d="M24 18L26.5 23H31.5L27.5 26L29 31L24 28L19 31L20.5 26L16.5 23H21.5L24 18Z" fill="#FACC15"/></svg>`;
  }
  if (id === 'dec_balon_gate') {
    return `<svg viewBox="0 0 48 48" fill="none"><path d="M10 38V22C10 14.268 16.268 8 24 8C31.732 8 38 14.268 38 22V38" stroke="#DC2626" stroke-width="7" stroke-linecap="round"/><path d="M10 38V22C10 14.268 16.268 8 24 8" stroke="#111827" stroke-width="2" stroke-dasharray="4 4"/></svg>`;
  }
  if (id.startsWith('dec_pb')) {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="10" y="12" width="28" height="24" rx="4" fill="#111827"/><circle cx="24" cy="24" r="6" fill="#FACC15"/><circle cx="33" cy="17" r="2" fill="#FFFFFF"/></svg>`;
  }
  if (cat === 'sound') {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="14" y="10" width="20" height="28" rx="4" fill="#111827"/><circle cx="24" cy="28" r="6" fill="#FACC15"/><circle cx="24" cy="16" r="2.5" fill="#FFFFFF"/></svg>`;
  }
  if (cat === 'lighting') {
    return `<svg viewBox="0 0 48 48" fill="none"><path d="M16 14H32L36 28H12L16 14Z" fill="#111827"/><circle cx="24" cy="21" r="4" fill="#FACC15"/><path d="M18 32L14 38M24 32V39M30 32L34 38" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round"/></svg>`;
  }
  if (cat === 'rigging') {
    return `<svg viewBox="0 0 48 48" fill="none"><path d="M10 36V14H38V36M10 14L18 22M38 14L30 22M18 14L24 20L30 14" stroke="#111827" stroke-width="2.5" stroke-linecap="round"/></svg>`;
  }
  if (cat === 'tenda') {
    return `<svg viewBox="0 0 48 48" fill="none"><path d="M24 10L8 24H40L24 10Z" fill="#FACC15" stroke="#111827" stroke-width="2.2"/><path d="M12 24V38M36 24V38M24 24V38" stroke="#111827" stroke-width="2.5" stroke-linecap="round"/></svg>`;
  }
  if (cat === 'multimedia') {
    return `<svg viewBox="0 0 48 48" fill="none"><rect x="8" y="12" width="32" height="20" rx="3" fill="#111827"/><rect x="11" y="15" width="26" height="14" fill="#FACC15"/><path d="M20 36H28M24 32V36" stroke="#111827" stroke-width="2.5" stroke-linecap="round"/></svg>`;
  }
  return `<svg viewBox="0 0 48 48" fill="none"><rect x="10" y="12" width="28" height="24" rx="5" fill="#111827"/><circle cx="24" cy="24" r="5" fill="#FACC15"/></svg>`;
}

/* ==================== AVAILABILITY & 1-MONTH CALENDAR ==================== */
function getBookedCountOnDate(dateStr, itemId) {
  let count = 0;
  appState.bookings
    .filter((b) => b.date === dateStr)
    .forEach((b) => {
      (b.items || []).forEach((it) => {
        if (it.id === itemId) count += Number(it.qty) || 0;
        if (it.id === 'sfx_bundle' && ['sfx_confetti', 'sfx_sparkular', 'sfx_co2'].includes(itemId)) count += Number(it.qty) || 0;
        if (itemId === 'sfx_bundle' && ['sfx_confetti', 'sfx_sparkular', 'sfx_co2'].includes(it.id)) count += Number(it.qty) || 0;
      });
    });
  return count;
}

function getSoldOutItemsOnDate(dateStr) {
  return appState.pricelist.filter((p) => {
    const used = getBookedCountOnDate(dateStr, p.id);
    return (p.stock || 1) - used <= 0;
  });
}

function renderCalendar() {
  document.getElementById('cal-selected-label').textContent = formatDateIndo(selectedDateStr);
  document.getElementById('cal-month-title').textContent = `${MONTH_NAMES[calMonth]} ${calYear}`;

  const firstDay = new Date(calYear, calMonth, 1).getDay();
  const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
  const todayStr = new Date().toISOString().split('T')[0];

  let html = '';
  for (let i = 0; i < firstDay; i++) {
    html += `<div></div>`;
  }
  for (let d = 1; d <= daysInMonth; d++) {
    const mStr = String(calMonth + 1).padStart(2, '0');
    const dStr = String(d).padStart(2, '0');
    const fullDate = `${calYear}-${mStr}-${dStr}`;
    const isPast = fullDate < todayStr;
    const isSel = fullDate === selectedDateStr;
    const hasSoldOut = getSoldOutItemsOnDate(fullDate).length > 0;
    html += `
      <button type="button" class="cal-day ${isSel ? 'selected' : ''} ${hasSoldOut ? 'has-soldout' : ''}" ${isPast ? 'disabled' : ''} onclick="selectDate('${fullDate}')">
        ${d}
      </button>
    `;
  }
  document.getElementById('cal-days').innerHTML = html;
}

window.selectDate = function (dateStr) {
  selectedDateStr = dateStr;
  document.getElementById('cal-box').classList.add('hidden');
  renderCalendar();
  renderSoldOutSummary();
  renderItemList();
};

document.getElementById('cal-trigger-btn').addEventListener('click', () => {
  document.getElementById('cal-box').classList.toggle('hidden');
  renderCalendar();
});

document.getElementById('cal-prev-month').addEventListener('click', () => {
  calMonth -= 1;
  if (calMonth < 0) {
    calMonth = 11;
    calYear -= 1;
  }
  renderCalendar();
});

document.getElementById('cal-next-month').addEventListener('click', () => {
  calMonth += 1;
  if (calMonth > 11) {
    calMonth = 0;
    calYear += 1;
  }
  renderCalendar();
});

function renderSoldOutSummary() {
  const soldOut = getSoldOutItemsOnDate(selectedDateStr);
  const box = document.getElementById('soldout-summary');

  const soldOutHtml =
    soldOut.length > 0
      ? `<div style="margin-bottom:4px;"><strong>Jadwal Terisi (${formatDateIndo(selectedDateStr)}):</strong></div>
         <div>${soldOut.map((s) => `<span class="soldout-pill">${s.name} — Slot sudah terisi</span>`).join('')}</div>`
      : `<div style="font-weight:600; color:#15803d;">Semua unit tersedia pada tanggal ${formatDateIndo(selectedDateStr)}.</div>`;

  box.innerHTML = `
    ${soldOutHtml}
    <div class="admin-schedule-note">
      <span>Hubungi admin untuk ketersediaan jadwal.</span>
      <a href="https://wa.me/6285641402440" target="_blank" rel="noopener">Chat Admin</a>
    </div>
  `;
}

/* ==================== CATALOG, VIEW MODE, BALON GATE & PHOTOBOOTH ==================== */
function renderCategoryPills() {
  document.getElementById('cat-pills').innerHTML = window.EVOLINE_CATEGORIES.map(
    (c) => `
    <button type="button" class="cat-pill ${selectedCat === c.id ? 'active' : ''}" onclick="setCategory('${c.id}')">
      ${c.label}
    </button>`
  ).join('');
}

window.setCategory = function (catId) {
  selectedCat = catId;
  renderCategoryPills();
  renderItemList();
};

document.getElementById('btn-view-list').addEventListener('click', () => {
  viewMode = 'list';
  document.getElementById('btn-view-list').classList.add('active');
  document.getElementById('btn-view-icon').classList.remove('active');
  renderItemList();
});

document.getElementById('btn-view-icon').addEventListener('click', () => {
  viewMode = 'icon';
  document.getElementById('btn-view-icon').classList.add('active');
  document.getElementById('btn-view-list').classList.remove('active');
  renderItemList();
});

function getCatalogDisplayItems() {
  const q = searchQuery.trim().toLowerCase();
  const list = [];
  let photoboothAdded = false;

  appState.pricelist.forEach((p) => {
    const matchCat = selectedCat === 'all' || p.category === selectedCat;
    if (!matchCat) return;

    if (p.id.startsWith('dec_pb_')) {
      if (photoboothAdded) return;
      if (q && !'photobooth backdrop rangka cetak'.includes(q)) return;
      photoboothAdded = true;
      list.push({
        id: 'photobooth_group',
        category: 'decor',
        name: 'Photobooth',
        unit: 'paket',
        desc: 'Klik untuk pilih ukuran (1.22 x 2.44 m s/d 7.22 x 2.44 m)',
        price: 500000,
        isPhotoboothGroup: true,
      });
      return;
    }

    const matchQ = !q || p.name.toLowerCase().includes(q) || (p.desc || '').toLowerCase().includes(q);
    if (matchQ) list.push(p);
  });

  return list;
}

function getPhotoboothTotalQty() {
  return Object.entries(cart)
    .filter(([id]) => id.startsWith('dec_pb_'))
    .reduce((s, [, qty]) => s + qty, 0);
}

function renderItemList() {
  const items = getCatalogDisplayItems();
  const listEl = document.getElementById('item-list');
  listEl.className = viewMode === 'icon' ? 'item-list grid-mode' : 'item-list';

  if (items.length === 0) {
    listEl.innerHTML = `<div class="m-card" style="text-align:center; color:var(--ink-muted); font-size:13px; grid-column:span 2;">Item tidak ditemukan.</div>`;
    return;
  }

  listEl.innerHTML = items
    .map((item) => {
      const thumbHtml = item.customImage
        ? `<div class="item-thumb" style="padding:0; background:#fff;"><img src="${item.customImage}" alt="${item.name}" style="width:100%; height:100%; object-fit:cover;" /></div>`
        : `<div class="item-thumb">${getItemThumbnailSvg(item)}</div>`;

      if (item.isPhotoboothGroup) {
        const pbQty = getPhotoboothTotalQty();
        return `
          <div class="item-card ${pbQty > 0 ? 'in-cart' : ''}" onclick="openPhotoboothSheet()" style="cursor:pointer;">
            <div class="item-main-row">
              ${thumbHtml}
              <div class="item-top">
                <div>
                  <div class="item-name">Photobooth</div>
                  <div class="item-desc">${item.desc}</div>
                </div>
              </div>
            </div>
            <div class="item-bottom">
              <div>
                <span class="item-unit">Start from </span>
                <span class="item-price">Rp 500.000</span>
              </div>
              <button type="button" class="qty-btn plus" style="width:auto; padding:0 10px; font-size:12px;">
                ${pbQty > 0 ? `${pbQty} dipilih` : 'Pilih Ukuran'}
              </button>
            </div>
          </div>
        `;
      }

      const qty = cart[item.id] || 0;
      const used = getBookedCountOnDate(selectedDateStr, item.id);
      const isSoldOut = (item.stock || 1) - used <= 0;
      const isBalonGate = item.id === 'dec_balon_gate';

      return `
        <div class="item-card ${qty > 0 ? 'in-cart' : ''}">
          <div class="item-main-row">
            ${thumbHtml}
            <div class="item-top">
              <div>
                <div class="item-name">${item.name}</div>
                <div class="item-desc">${item.desc || ''}</div>
              </div>
              ${isSoldOut ? `<span class="item-soldout-badge">Slot sudah terisi</span>` : ''}
            </div>
          </div>

          ${
            isBalonGate && qty > 0
              ? `<div class="inline-options">
                  <div style="font-size:11px; font-weight:800; color:#92400e;">Opsi Tambahan Balon Gate:</div>
                  <label>
                    <input type="checkbox" ${balonOptions.mmt ? 'checked' : ''} onchange="toggleBalonOpt('mmt', this.checked)" />
                    <span>+ Rp 300.000 MMT Branding (Atas & Kanan Kiri)</span>
                  </label>
                  <label>
                    <input type="checkbox" ${balonOptions.crew ? 'checked' : ''} onchange="toggleBalonOpt('crew', this.checked)" />
                    <span>+ Rp 150.000 Crew Standby</span>
                  </label>
                </div>`
              : ''
          }

          <div class="item-bottom">
            <div>
              <span class="item-price">${formatRp(item.price)}</span>
              <span class="item-unit">/ ${item.unit}</span>
            </div>
            <div class="qty-stepper">
              <button type="button" class="qty-btn" onclick="changeQty('${item.id}', -1)">−</button>
              <span class="qty-val">${qty}</span>
              <button type="button" class="qty-btn plus" onclick="changeQty('${item.id}', 1)">+</button>
            </div>
          </div>
        </div>
      `;
    })
    .join('');
}

window.toggleBalonOpt = function (key, checked) {
  balonOptions[key] = checked;
  renderStickySummary();
};

window.changeQty = function (id, delta) {
  const cur = cart[id] || 0;
  const next = Math.max(0, cur + delta);
  if (next === 0) delete cart[id];
  else cart[id] = next;
  renderItemList();
  renderStickySummary();
};

/* ==================== PHOTOBOOTH SIZE SHEET ==================== */
window.openPhotoboothSheet = function () {
  const pbItems = appState.pricelist.filter((p) => p.id.startsWith('dec_pb_'));
  document.getElementById('pb-size-list').innerHTML = pbItems
    .map((pb) => {
      const qty = cart[pb.id] || 0;
      const sizeLabel = pb.name.replace('Photobooth ', '');
      return `
        <div class="size-option-row">
          <div>
            <div style="font-weight:800; font-size:13.5px;">${sizeLabel}</div>
            <div style="font-size:12.5px; color:#ea580c; font-weight:700;">${formatRp(pb.price)}</div>
          </div>
          <div class="qty-stepper">
            <button type="button" class="qty-btn" onclick="changePbQty('${pb.id}', -1)">−</button>
            <span class="qty-val">${qty}</span>
            <button type="button" class="qty-btn plus" onclick="changePbQty('${pb.id}', 1)">+</button>
          </div>
        </div>
      `;
    })
    .join('');
  document.getElementById('photobooth-sheet').classList.remove('hidden');
};

window.changePbQty = function (id, delta) {
  const cur = cart[id] || 0;
  const next = Math.max(0, cur + delta);
  if (next === 0) delete cart[id];
  else cart[id] = next;
  openPhotoboothSheet();
  renderItemList();
  renderStickySummary();
};

document.getElementById('btn-close-pb-sheet').addEventListener('click', () => {
  document.getElementById('photobooth-sheet').classList.add('hidden');
});
document.getElementById('btn-done-pb-sheet').addEventListener('click', () => {
  document.getElementById('photobooth-sheet').classList.add('hidden');
});

/* ==================== CART SUMMARY & SUBMIT ==================== */
function getCartLines() {
  const lines = [];
  let totalHpp = 0;
  Object.entries(cart).forEach(([id, qty]) => {
    const item = appState.pricelist.find((p) => p.id === id);
    if (item && qty > 0) {
      lines.push({ id: item.id, name: item.name, qty, price: item.price });
      totalHpp += (item.hpp || 0) * qty;

      if (id === 'dec_balon_gate') {
        if (balonOptions.mmt) {
          lines.push({ id: 'balon_mmt', name: 'Add-on Balon Gate: MMT Branding (Atas & Kanan Kiri)', qty, price: 300000 });
          totalHpp += 150000 * qty;
        }
        if (balonOptions.crew) {
          lines.push({ id: 'balon_crew', name: 'Add-on Balon Gate: Crew Standby', qty, price: 150000 });
          totalHpp += 75000 * qty;
        }
      }
    }
  });
  return { lines, totalHpp };
}

function renderStickySummary() {
  const { lines } = getCartLines();
  const count = lines.reduce((s, l) => s + l.qty, 0);
  const total = lines.reduce((s, l) => s + l.qty * l.price, 0);
  document.getElementById('sticky-count').textContent = `${count} item dipilih`;
  document.getElementById('sticky-total').textContent = formatRp(total);
}

document.getElementById('btn-submit-booking').addEventListener('click', async () => {
  const name = document.getElementById('cust-name').value.trim();
  const phone = document.getElementById('cust-phone').value.trim();
  const address = document.getElementById('cust-address').value.trim();
  const venueType = document.getElementById('cust-venue').value;
  const loadInTime = document.getElementById('cust-time').value.trim() || 'TBA';
  const notes = document.getElementById('cust-notes').value.trim();
  const smokeOk = document.getElementById('cust-smoke').checked;
  const { lines, totalHpp } = getCartLines();

  if (!name || !phone) {
    toastMobile('Mohon isi Nama PIC dan No. WhatsApp.');
    return;
  }
  if (!address) {
    toastMobile('Mohon isi Alamat Venue acara.');
    return;
  }
  if (lines.length === 0) {
    toastMobile('Pilih minimal 1 alat atau paket sewa.');
    return;
  }

  const newId = `INV-2027-${String(appState.bookings.length + 1).padStart(3, '0')}`;
  const booking = {
    id: newId,
    date: selectedDateStr,
    clientName: name,
    phone,
    venueType,
    address,
    loadInTime,
    smokeDetectorReady: smokeOk,
    items: lines,
    discountType: 'nominal',
    discountVal: 0,
    transportFee: appState.defaultTransportFee || 250000,
    cleaningFee: false,
    securityDeposit: false,
    hpp: totalHpp + 250000,
    status: 'Draft',
    notes,
  };

  appState.bookings.unshift(booking);
  window.EvolineStore.saveLocalState(appState);

  const sbRes = await window.EvolineStore.upsertBookingToSupabase(booking, appState);
  toastMobile(sbRes.ok ? 'Pesanan tersimpan & tersinkron ke Supabase!' : 'Pesanan tersimpan!');

  lastCreatedBooking = booking;
  openConfirmSheet(booking);
  renderSoldOutSummary();
});

function openConfirmSheet(b) {
  const totalItems = b.items.reduce((s, i) => s + i.qty * i.price, 0);
  document.getElementById('sheet-inv-id').textContent = b.id;
  document.getElementById('sheet-summary').innerHTML = `
    <div style="margin-bottom:6px;"><strong>${b.clientName}</strong> (${b.phone})</div>
    <div style="margin-bottom:6px; color:#475569;">${formatDateIndo(b.date)} • ${b.venueType} — ${b.address}</div>
    <div style="border-top:1px dashed #cbd5e1; padding-top:6px; margin-top:6px;">
      ${b.items.map((i) => `<div style="display:flex; justify-content:space-between; gap:8px;"><span>${i.qty}x ${i.name}</span><strong>${formatRp(i.qty * i.price)}</strong></div>`).join('')}
    </div>
    <div style="border-top:1px solid #cbd5e1; padding-top:6px; margin-top:8px; display:flex; justify-content:space-between; font-size:14px;">
      <strong>Estimasi Harga</strong>
      <strong>${formatRp(totalItems)}</strong>
    </div>
  `;

  const dCompact = b.date.replace(/-/g, '');
  const nextD = new Date(b.date);
  nextD.setDate(nextD.getDate() + 1);
  const nextCompact = nextD.toISOString().split('T')[0].replace(/-/g, '');
  const itemsTxt = b.items.map((i) => `- ${i.qty}x ${i.name}`).join('\n');
  const gcalUrl = `https://calendar.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(`Evoline Rental - ${b.clientName}`)}&dates=${dCompact}/${nextCompact}&location=${encodeURIComponent(b.address)}&details=${encodeURIComponent(`Order: ${b.id}\nPIC: ${b.clientName} (${b.phone})\n${itemsTxt}`)}`;
  document.getElementById('btn-sheet-gcal').setAttribute('href', gcalUrl);

  document.getElementById('confirm-sheet').classList.remove('hidden');
}

document.getElementById('btn-close-sheet').addEventListener('click', () => {
  document.getElementById('confirm-sheet').classList.add('hidden');
});

document.getElementById('btn-sheet-wa').addEventListener('click', () => {
  if (!lastCreatedBooking) return;
  const b = lastCreatedBooking;
  const itemsTxt = b.items.map((i) => `- ${i.qty}x ${i.name} (${formatRp(i.qty * i.price)})`).join('\n');
  const total = b.items.reduce((s, i) => s + i.qty * i.price, 0);
  const msg = `*ORDER EVOLINE EVENT SUPPLIES*\nNo. Draft: ${b.id}\nTanggal: ${formatDateIndo(b.date)}\nPIC: ${b.clientName} (${b.phone})\nVenue: ${b.venueType} — ${b.address}\nJadwal: ${b.loadInTime}${b.notes ? `\nCatatan: ${b.notes}` : ''}\n\n*Item Sewa:*\n${itemsTxt}\n\n*Estimasi Harga:* ${formatRp(total)}\nMohon konfirmasi ketersediaan & invoice DP. Terima kasih!`;
  window.open(`https://wa.me/6285641402440?text=${encodeURIComponent(msg)}`, '_blank', 'noopener');
});

// Init
(async function initBooking() {
  document.getElementById('cust-search').addEventListener('input', (e) => {
    searchQuery = e.target.value;
    renderItemList();
  });

  renderCalendar();
  renderSoldOutSummary();
  renderCategoryPills();
  renderItemList();
  renderStickySummary();

  const sync = await window.EvolineStore.pullFromSupabase(appState);
  if (sync.synced) {
    renderCalendar();
    renderSoldOutSummary();
    renderItemList();
  }
})();
